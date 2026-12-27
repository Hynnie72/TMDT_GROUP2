<?php
// TV5: các hàm kho dùng chung. Trả về false nếu không đủ hàng.
function donhang_query(string $sql, array $p = []): PDOStatement { $s = Database::get()->prepare($sql); $s->execute($p); return $s; }
function hold_stock(int $variantId, int $qty): bool {
    return $qty > 0 && donhang_query('UPDATE inventory SET held=held+? WHERE variant_id=? AND on_hand-held>=?', [$qty, $variantId, $qty])->rowCount() > 0;
}
function release_stock(int $variantId, int $qty): bool {
    return $qty > 0 && donhang_query('UPDATE inventory SET held=held-? WHERE variant_id=? AND held>=?', [$qty, $variantId, $qty])->rowCount() > 0;
}
function deduct_stock(int $variantId, int $qty): bool {
    return $qty > 0 && donhang_query('UPDATE inventory SET on_hand=on_hand-?, held=held-? WHERE variant_id=? AND held>=? AND on_hand>=?', [$qty, $qty, $variantId, $qty, $qty])->rowCount() > 0;
}

// Giữ kho cả đơn, ghi stock_state để không giữ 2 lần. TV4 gọi ngay sau create_order().
function hold_order_stock(int $orderId): bool { return donhang_order_stock($orderId, 'held'); }
// TV4 gọi khi hủy đơn (kể cả tự hủy đơn quá hạn)
function release_order_stock(int $orderId): bool { return donhang_order_stock($orderId, 'none'); }

function donhang_order_stock(int $orderId, string $to): bool {
    $db = Database::get();
    $own = !$db->inTransaction();
    if ($own) $db->beginTransaction();
    donhang_query('INSERT IGNORE INTO order_fulfillment (order_id) VALUES (?)', [$orderId]);
    $from = donhang_query('SELECT stock_state FROM order_fulfillment WHERE order_id=? FOR UPDATE', [$orderId])->fetchColumn();
    $ok = true;
    if ($from !== $to && !($from === 'deducted' && $to === 'held')) {
        foreach (donhang_query('SELECT variant_id, quantity FROM order_items WHERE order_id=?', [$orderId])->fetchAll() as $i) {
            $v = (int) $i['variant_id']; $q = (int) $i['quantity'];
            if ($to === 'held') $ok = hold_stock($v, $q);
            elseif ($to === 'deducted') $ok = deduct_stock($v, $q);
            elseif ($from === 'held') $ok = release_stock($v, $q);
            else donhang_query('UPDATE inventory SET on_hand=on_hand+? WHERE variant_id=?', [$q, $v]);
            if (!$ok) break;
        }
        if ($ok) donhang_query('UPDATE order_fulfillment SET stock_state=? WHERE order_id=?', [$to, $orderId]);
    }
    if ($own) $ok ? $db->commit() : $db->rollBack();
    return $ok;
}
