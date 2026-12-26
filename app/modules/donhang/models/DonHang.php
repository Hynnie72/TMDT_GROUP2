<?php
class DonHang
{
    const LABEL = ['pending'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','packing'=>'Đang đóng gói','shipping'=>'Đang giao',
        'delivered'=>'Đã giao','completed'=>'Hoàn tất','delivery_failed'=>'Giao thất bại','cancelled'=>'Đã hủy'];
    const NEXT = ['pending'=>['confirmed','cancelled'], 'confirmed'=>['packing','cancelled'], 'packing'=>['shipping','cancelled'],
        'shipping'=>['delivered','delivery_failed'], 'delivery_failed'=>['shipping','cancelled'], 'delivered'=>['completed']];
    const SELECT = 'SELECT o.*, f.tracking_code FROM orders o LEFT JOIN order_fulfillment f ON f.order_id=o.id ';

    public function list(string $where = '1', array $p = []): array {
        $rows = donhang_query(self::SELECT . "WHERE $where ORDER BY o.id DESC LIMIT 100", $p)->fetchAll();
        foreach ($rows as &$o) $o['items'] = $this->items((int) $o['id']);
        return $rows;
    }
    public function items(int $id): array { return donhang_query('SELECT * FROM order_items WHERE order_id=?', [$id])->fetchAll(); }

    private function tx(callable $fn): mixed {
        $db = Database::get(); $db->beginTransaction();
        try { $r = $fn(); $db->commit(); return $r; }
        catch (Throwable $e) { $db->rollBack(); throw $e; }
    }

    public function changeStatus(int $id, string $to): void {
        $this->tx(function () use ($id, $to) {
            $o = donhang_query('SELECT * FROM orders WHERE id=? FOR UPDATE', [$id])->fetch();
            if (!$o || !in_array($to, self::NEXT[$o['order_status']] ?? [], true)) throw new DomainException('Không thể chuyển sang trạng thái này.');
            if ($to === 'confirmed' && $o['payment_method'] === 'vnpay' && $o['payment_status'] !== 'paid') throw new DomainException('Đơn VNPay chưa thanh toán.');
            donhang_query('INSERT IGNORE INTO order_fulfillment (order_id) VALUES (?)', [$id]);
            $state = donhang_query('SELECT stock_state FROM order_fulfillment WHERE order_id=?', [$id])->fetchColumn();
            $new = $state;
            foreach ($this->items($id) as $i) {
                $v = (int) $i['variant_id']; $q = (int) $i['quantity']; $ok = true;
                if ($to === 'confirmed' && $state === 'none') { $ok = hold_stock($v, $q); $new = 'held'; }
                elseif ($to === 'shipping' && $state === 'held') { $ok = deduct_stock($v, $q); $new = 'deducted'; }
                elseif ($to === 'cancelled' && $state === 'held') { $ok = release_stock($v, $q); $new = 'none'; }
                elseif ($to === 'cancelled' && $state === 'deducted') { donhang_query('UPDATE inventory SET on_hand=on_hand+? WHERE variant_id=?', [$q, $v]); $new = 'none'; }
                if (!$ok) throw new DomainException('Không đủ tồn kho: ' . $i['product_name']);
            }
            // Giao hàng giả lập: sinh mã vận đơn
            donhang_query('UPDATE order_fulfillment SET stock_state=?, tracking_code=COALESCE(tracking_code, ?) WHERE order_id=?',
                [$new, $to === 'shipping' ? 'FAKE-' . $o['order_code'] : null, $id]);
            $extra = ['delivered' => ", delivered_at=NOW(), payment_status=IF(payment_method='cod','paid',payment_status)",
                'completed' => ', completed_at=NOW()', 'cancelled' => ', cancelled_at=NOW()'][$to] ?? '';
            donhang_query("UPDATE orders SET order_status=?$extra WHERE id=?", [$to, $id]);
        });
        notify_order_status($id, $to);
        log_action('order_status', "$id:$to");
    }

    public function autoComplete(): int {
        $ids = donhang_query("SELECT id FROM orders WHERE order_status='delivered' AND delivered_at < NOW() - INTERVAL 7 DAY")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($ids as $id) $this->changeStatus((int) $id, 'completed');
        return count($ids);
    }

    public function variants(): array {
        return donhang_query('SELECT v.id, v.price, v.sale_price, v.sale_start_at, v.sale_end_at, v.cost_price, v.product_id, v.variant_name, p.name,
            COALESCE(i.on_hand,0) on_hand, COALESCE(i.held,0) held FROM product_variants v JOIN products p ON p.id=v.product_id
            LEFT JOIN inventory i ON i.variant_id=v.id WHERE v.is_active=1 ORDER BY p.name, v.sort_order')->fetchAll();
    }

    public function receive(int $variantId, int $qty, int $cost, string $supplier, ?int $by): void {
        if ($variantId <= 0 || $qty <= 0 || trim($supplier) === '') throw new DomainException('Phiếu nhập thiếu thông tin.');
        $this->tx(function () use ($variantId, $qty, $cost, $supplier, $by) {
            donhang_query('INSERT INTO stock_receipts (variant_id, quantity, unit_cost, supplier, created_by) VALUES (?,?,?,?,?)', [$variantId, $qty, max(0, $cost), trim($supplier), $by]);
            donhang_query('INSERT INTO inventory (variant_id, on_hand) VALUES (?,?) ON DUPLICATE KEY UPDATE on_hand=on_hand+?', [$variantId, $qty, $qty]);
        });
    }

    // Tạo đơn hộ khách: dùng create_order() của TV4
    public function createForCustomer(array $in, ?int $staffId): void {
        $items = [];
        $now = date('Y-m-d H:i:s');
        foreach ($this->variants() as $v) {
            $q = (int) ($in['qty'][$v['id']] ?? 0);
            if ($q <= 0) continue;
            $sale = $v['sale_price'] !== null && (!$v['sale_start_at'] || $v['sale_start_at'] <= $now) && (!$v['sale_end_at'] || $v['sale_end_at'] >= $now);
            $items[] = ['variant_id' => $v['id'], 'product_id' => $v['product_id'], 'product_name' => $v['name'], 'variant_label' => $v['variant_name'],
                'unit_price' => $sale ? $v['sale_price'] : $v['price'], 'cost_price' => $v['cost_price'], 'quantity' => $q];
        }
        if (!$items || !trim($in['name'] ?? '') || !trim($in['address'] ?? '') || !preg_match('/^0\d{9}$/', $in['phone'] ?? '')) throw new DomainException('Thiếu thông tin, sai số điện thoại hoặc chưa chọn hàng.');
        $id = create_order(['items' => $items, 'recipient_name' => $in['name'], 'recipient_phone' => $in['phone'], 'shipping_address' => $in['address'], 'order_source' => 'staff', 'created_by' => $staffId]);
        if (!$id) throw new DomainException('Không tạo được đơn.');
        // create_order() tự lấy id người đang đăng nhập, nên bỏ để đơn không thuộc về nhân viên
        donhang_query('UPDATE orders SET user_id=NULL WHERE id=?', [$id]);
    }
}
