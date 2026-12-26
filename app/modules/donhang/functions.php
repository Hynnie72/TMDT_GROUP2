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
