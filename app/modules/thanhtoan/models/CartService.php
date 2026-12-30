<?php
/**
 * TV4 – Thanh toán: nghiệp vụ giỏ hàng.
 *
 *  - Thêm / sửa số lượng / xóa / xóa hết sản phẩm trong giỏ.
 *  - Giá lấy trực tiếp từ product_variants (TV2), có tính giá khuyến mãi theo thời gian.
 *  - Tồn kho lấy từ inventory (TV5): còn bán = on_hand - held.
 *    Biến thể chưa có dòng tồn kho được coi là "chưa quản lý kho" → cho mua tối đa 99.
 *  - Tổng tiền chỉ tính các dòng hợp lệ; phí giao theo cart_shipping_fee().
 */
class CartService
{
    public const MAX_QTY_PER_ITEM = 99;

    private PDO $db;
    private array $owner;
    private static ?bool $hasInventory = null;

    public function __construct()
    {
        $this->db = Database::get();
        $this->owner = thanhtoan_cart_owner();
    }

    // ------------------------------------------------------------------
    // ĐỌC GIỎ HÀNG
    // ------------------------------------------------------------------

    /**
     * Toàn bộ trạng thái giỏ: danh sách dòng + tổng tiền + cảnh báo.
     * Dùng cho trang /gio-hang và phản hồi JSON sau mỗi thao tác.
     */
    public function snapshot(): array
    {
        $notices = [];
        $items = $this->items($notices);

        return [
            'items'   => $items,
            'summary' => $this->summary($items),
            'notices' => $notices,
        ];
    }

    /**
     * Danh sách dòng trong giỏ kèm giá, tồn kho, trạng thái.
     * Dòng vượt tồn kho sẽ được tự giảm về mức tối đa còn bán (ghi vào $notices).
     */
    public function items(array &$notices = []): array
    {
        [$ownerSql, $params] = $this->ownerCondition('ci');
        $invSelect = $this->hasInventory() ? 'inv.on_hand, inv.held' : 'NULL AS on_hand, NULL AS held';
        $invJoin = $this->hasInventory() ? 'LEFT JOIN inventory inv ON inv.variant_id = ci.variant_id' : '';

        $sql = "SELECT ci.id AS cart_item_id, ci.variant_id, ci.quantity,
                       v.id AS v_id, v.product_id, v.sku, v.variant_name, v.size_label,
                       v.price AS list_price, v.image AS variant_image, v.is_active AS variant_active,
                       {$this->unitPriceSql('v')} AS unit_price,
                       p.name AS product_name, p.slug AS product_slug, p.primary_image,
                       p.is_active AS product_active,
                       {$invSelect}
                FROM cart_items ci
                LEFT JOIN product_variants v ON v.id = ci.variant_id
                LEFT JOIN products p ON p.id = v.product_id
                {$invJoin}
                WHERE {$ownerSql}
                ORDER BY ci.created_at DESC, ci.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $items = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $item = $this->normalizeRow($row);

            // Số lượng trong giỏ vượt tồn kho hiện tại → tự giảm về mức còn bán
            if ($item['status'] === 'ok' && $item['quantity'] > $item['max_qty']) {
                $this->setQuantity((int) $item['variant_id'], $item['max_qty']);
                $notices[] = sprintf(
                    '"%s" chỉ còn %d sản phẩm, giỏ hàng đã được cập nhật lại số lượng.',
                    $item['product_name'],
                    $item['max_qty']
                );
                $item['quantity'] = $item['max_qty'];
                $item['line_total'] = $item['unit_price'] * $item['quantity'];
            }

            $items[] = $item;
        }

        return $items;
    }

    /**
     * Tính tổng tiền giỏ hàng (chỉ cộng các dòng còn bán được).
     */
    public function summary(array $items): array
    {
        $subtotal = 0;
        $itemCount = 0;
        $invalidCount = 0;
        $originalTotal = 0;

        foreach ($items as $item) {
            if ($item['status'] !== 'ok') {
                $invalidCount++;
                continue;
            }
            $subtotal += $item['line_total'];
            $originalTotal += $item['list_price'] * $item['quantity'];
            $itemCount += $item['quantity'];
        }

        $threshold = (int) config('store.freeship_threshold', 400000);
        $shippingFee = cart_shipping_fee($subtotal);
        $remaining = ($subtotal > 0 && $threshold > 0) ? max(0, $threshold - $subtotal) : 0;
        $progress = $threshold > 0 ? min(100, (int) floor($subtotal * 100 / $threshold)) : 100;

        return [
            'line_count'         => count($items),
            'item_count'         => $itemCount,
            'invalid_count'      => $invalidCount,
            'subtotal'           => $subtotal,
            'saving'             => max(0, $originalTotal - $subtotal),
            'shipping_fee'       => $shippingFee,
            'is_freeship'        => $subtotal > 0 && $shippingFee === 0,
            'freeship_threshold' => $threshold,
            'freeship_remaining' => $remaining,
            'freeship_progress'  => $progress,
            'total'              => $subtotal + $shippingFee,
            'can_checkout'       => $itemCount > 0 && $invalidCount === 0,
        ];
    }

    /**
     * Gợi ý vài sản phẩm còn hàng chưa có trong giỏ (thêm nhanh 1 chạm).
     */
    public function suggestions(int $limit = 8): array
    {
        [$ownerSql, $params] = $this->ownerCondition('c2');
        $invSelect = $this->hasInventory() ? 'inv.on_hand, inv.held' : 'NULL AS on_hand, NULL AS held';
        $invJoin = $this->hasInventory() ? 'LEFT JOIN inventory inv ON inv.variant_id = v.id' : '';
        $invWhere = $this->hasInventory() ? 'AND (inv.variant_id IS NULL OR inv.on_hand - inv.held > 0)' : '';
        $invOrder = $this->hasInventory() ? '(inv.variant_id IS NULL) ASC,' : '';
        $limit = max(1, min(24, $limit));

        $sql = "SELECT v.id AS variant_id, v.variant_name, v.size_label, v.image AS variant_image,
                       v.price AS list_price, {$this->unitPriceSql('v')} AS unit_price,
                       p.name AS product_name, p.primary_image, {$invSelect}
                FROM product_variants v
                JOIN products p ON p.id = v.product_id AND p.is_active = 1
                {$invJoin}
                WHERE v.is_active = 1
                  {$invWhere}
                  AND v.id NOT IN (SELECT c2.variant_id FROM cart_items c2 WHERE {$ownerSql})
                ORDER BY {$invOrder} p.id ASC, v.sort_order ASC, v.id ASC
                LIMIT {$limit}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return array_map(fn(array $r): array => [
            'variant_id'    => (int) $r['variant_id'],
            'product_name'  => (string) $r['product_name'],
            'variant_label' => $this->variantLabel($r['variant_name'] ?? '', $r['size_label'] ?? ''),
            'unit_price'    => (int) $r['unit_price'],
            'list_price'    => (int) $r['list_price'],
            'on_sale'       => (int) $r['unit_price'] < (int) $r['list_price'],
            'available'     => $this->available($r['on_hand'], $r['held']),
            'image'         => self::imageUrl($r['variant_image'] ?: $r['primary_image']),
        ], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    // ------------------------------------------------------------------
    // GHI GIỎ HÀNG
    // ------------------------------------------------------------------

    /**
     * Thêm sản phẩm vào giỏ (cộng dồn nếu đã có).
     * @return array{ok: bool, level: string, message: string, quantity?: int}
     */
    public function add(int $variantId, int $qty = 1): array
    {
        if (!$this->hasOwner()) {
            return $this->fail('Không xác định được phiên làm việc, vui lòng tải lại trang.');
        }
        if ($variantId <= 0) {
            return $this->fail('Vui lòng chọn phân loại sản phẩm.');
        }
        if ($qty < 1 || $qty > self::MAX_QTY_PER_ITEM) {
            return $this->fail('Số lượng phải từ 1 đến ' . self::MAX_QTY_PER_ITEM . '.');
        }

        $variant = $this->findVariant($variantId);
        if ($variant === null) {
            return $this->fail('Sản phẩm không tồn tại hoặc đã ngừng bán.');
        }
        if ($variant['max_qty'] <= 0) {
            return $this->fail('"' . $variant['product_name'] . '" hiện đã hết hàng.');
        }

        $current = $this->currentQuantity($variantId);
        $limit = $variant['max_qty'];
        if ($current >= $limit) {
            return $this->fail(sprintf('Giỏ hàng đã có tối đa %d sản phẩm "%s".', $limit, $variant['product_name']));
        }

        $newQty = $current + $qty;
        $level = 'success';
        $message = 'Đã thêm "' . $variant['product_name'] . '" vào giỏ hàng.';
        if ($newQty > $limit) {
            $newQty = $limit;
            $level = 'warning';
            $message = sprintf('Chỉ còn %d sản phẩm "%s", giỏ hàng đã được thêm tối đa.', $limit, $variant['product_name']);
        }

        $this->setQuantity($variantId, $newQty);

        return ['ok' => true, 'level' => $level, 'message' => $message, 'quantity' => $newQty];
    }

    /**
     * Đặt lại số lượng của 1 dòng. Số lượng <= 0 → xóa dòng.
     */
    public function update(int $variantId, int $qty): array
    {
        if ($qty <= 0) {
            return $this->remove($variantId);
        }
        if ($this->currentQuantity($variantId) === 0) {
            return $this->fail('Sản phẩm không còn trong giỏ hàng.');
        }

        $variant = $this->findVariant($variantId);
        if ($variant === null) {
            return $this->fail('Sản phẩm đã ngừng bán, vui lòng xóa khỏi giỏ hàng.');
        }
        if ($variant['max_qty'] <= 0) {
            return $this->fail('"' . $variant['product_name'] . '" hiện đã hết hàng, vui lòng xóa khỏi giỏ hàng.');
        }

        $level = 'success';
        $message = 'Đã cập nhật số lượng.';
        if ($qty > $variant['max_qty']) {
            $qty = $variant['max_qty'];
            $level = 'warning';
            $message = $variant['max_qty'] >= self::MAX_QTY_PER_ITEM
                ? 'Mỗi sản phẩm chỉ đặt tối đa ' . self::MAX_QTY_PER_ITEM . ' cái.'
                : sprintf('Chỉ còn %d sản phẩm "%s" trong kho.', $variant['max_qty'], $variant['product_name']);
        }

        $this->setQuantity($variantId, $qty);

        return ['ok' => true, 'level' => $level, 'message' => $message, 'quantity' => $qty];
    }

    /**
     * Xóa 1 dòng khỏi giỏ.
     */
    public function remove(int $variantId): array
    {
        [$ownerSql, $params] = $this->ownerCondition();
        $stmt = $this->db->prepare("DELETE FROM cart_items WHERE variant_id = :vid AND {$ownerSql}");
        $stmt->execute([':vid' => $variantId] + $params);

        return $stmt->rowCount() > 0
            ? ['ok' => true, 'level' => 'success', 'message' => 'Đã xóa sản phẩm khỏi giỏ hàng.']
            : $this->fail('Sản phẩm không còn trong giỏ hàng.');
    }

    /**
     * Xóa toàn bộ giỏ hàng.
     */
    public function clear(): array
    {
        [$ownerSql, $params] = $this->ownerCondition();
        $this->db->prepare("DELETE FROM cart_items WHERE {$ownerSql}")->execute($params);

        return ['ok' => true, 'level' => 'success', 'message' => 'Đã xóa toàn bộ giỏ hàng.'];
    }

    // ------------------------------------------------------------------
    // HỖ TRỢ NỘI BỘ
    // ------------------------------------------------------------------

    /** Ghi số lượng tuyệt đối cho 1 biến thể (tạo dòng nếu chưa có). */
    private function setQuantity(int $variantId, int $qty): void
    {
        $qty = max(1, min(self::MAX_QTY_PER_ITEM, $qty));

        if ($this->owner['user_id'] !== null) {
            $stmt = $this->db->prepare(
                "INSERT INTO cart_items (user_id, session_id, variant_id, quantity)
                 VALUES (:uid, NULL, :vid, :qty)
                 ON DUPLICATE KEY UPDATE quantity = :qty_upd"
            );
            $stmt->execute([':uid' => $this->owner['user_id'], ':vid' => $variantId, ':qty' => $qty, ':qty_upd' => $qty]);
            return;
        }

        $stmt = $this->db->prepare(
            "INSERT INTO cart_items (user_id, session_id, variant_id, quantity)
             VALUES (NULL, :sid, :vid, :qty)
             ON DUPLICATE KEY UPDATE quantity = :qty_upd"
        );
        $stmt->execute([':sid' => $this->owner['session_id'], ':vid' => $variantId, ':qty' => $qty, ':qty_upd' => $qty]);
    }

    private function currentQuantity(int $variantId): int
    {
        [$ownerSql, $params] = $this->ownerCondition();
        $stmt = $this->db->prepare("SELECT quantity FROM cart_items WHERE variant_id = :vid AND {$ownerSql} LIMIT 1");
        $stmt->execute([':vid' => $variantId] + $params);

        return (int) ($stmt->fetchColumn() ?: 0);
    }

    /** Biến thể còn bán (biến thể + sản phẩm đang bật) kèm số lượng tối đa được mua. */
    private function findVariant(int $variantId): ?array
    {
        $invSelect = $this->hasInventory() ? 'inv.on_hand, inv.held' : 'NULL AS on_hand, NULL AS held';
        $invJoin = $this->hasInventory() ? 'LEFT JOIN inventory inv ON inv.variant_id = v.id' : '';

        $stmt = $this->db->prepare(
            "SELECT v.id, v.variant_name, p.name AS product_name, {$invSelect}
             FROM product_variants v
             JOIN products p ON p.id = v.product_id
             {$invJoin}
             WHERE v.id = :vid AND v.is_active = 1 AND p.is_active = 1
             LIMIT 1"
        );
        $stmt->execute([':vid' => $variantId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        $available = $this->available($row['on_hand'], $row['held']);
        $row['available'] = $available;
        $row['max_qty'] = $available === null ? self::MAX_QTY_PER_ITEM : min(self::MAX_QTY_PER_ITEM, $available);

        return $row;
    }

    /** Chuẩn hóa 1 dòng giỏ hàng để trả ra view / JSON. */
    private function normalizeRow(array $row): array
    {
        $quantity = max(1, (int) $row['quantity']);
        $exists = $row['v_id'] !== null && $row['product_name'] !== null;
        $active = $exists && (int) $row['variant_active'] === 1 && (int) $row['product_active'] === 1;
        $available = $this->available($row['on_hand'], $row['held']);
        $maxQty = $available === null ? self::MAX_QTY_PER_ITEM : min(self::MAX_QTY_PER_ITEM, $available);

        if (!$active) {
            $status = 'unavailable';
            $statusText = 'Sản phẩm đã ngừng bán';
        } elseif ($maxQty <= 0) {
            $status = 'out_of_stock';
            $statusText = 'Tạm hết hàng';
        } else {
            $status = 'ok';
            $statusText = '';
        }

        $unitPrice = $exists ? (int) $row['unit_price'] : 0;
        $listPrice = $exists ? (int) $row['list_price'] : 0;

        return [
            'cart_item_id'  => (int) $row['cart_item_id'],
            'variant_id'    => (int) $row['variant_id'],
            'product_id'    => $exists ? (int) $row['product_id'] : null,
            'product_name'  => $exists ? (string) $row['product_name'] : 'Sản phẩm không còn tồn tại',
            'product_slug'  => (string) ($row['product_slug'] ?? ''),
            'sku'           => (string) ($row['sku'] ?? ''),
            'variant_label' => $this->variantLabel($row['variant_name'] ?? '', $row['size_label'] ?? ''),
            'image'         => self::imageUrl(($row['variant_image'] ?? '') ?: ($row['primary_image'] ?? '')),
            'unit_price'    => $unitPrice,
            'list_price'    => $listPrice,
            'on_sale'       => $exists && $unitPrice < $listPrice,
            'quantity'      => $quantity,
            'line_total'    => $unitPrice * $quantity,
            'available'     => $available,
            'max_qty'       => max(0, $maxQty),
            'low_stock'     => $available !== null && $available > 0 && $available <= 5,
            'status'        => $status,
            'status_text'   => $statusText,
        ];
    }

    private function available(mixed $onHand, mixed $held): ?int
    {
        if ($onHand === null) {
            return null; // chưa có dữ liệu kho
        }
        return max(0, (int) $onHand - (int) $held);
    }

    private function variantLabel(?string $name, ?string $size): string
    {
        $name = trim((string) $name);
        $size = trim((string) $size);
        if ($size !== '' && mb_stripos($name, $size) === false) {
            return $name !== '' ? $name . ' · Cỡ ' . $size : 'Cỡ ' . $size;
        }
        return $name;
    }

    /** Giá bán hiện hành: dùng sale_price nếu đang trong thời gian khuyến mãi (giống TV2). */
    private function unitPriceSql(string $alias): string
    {
        return "(CASE WHEN {$alias}.sale_price IS NOT NULL
                       AND ({$alias}.sale_start_at IS NULL OR {$alias}.sale_start_at <= NOW())
                       AND ({$alias}.sale_end_at IS NULL OR {$alias}.sale_end_at >= NOW())
                      THEN {$alias}.sale_price ELSE {$alias}.price END)";
    }

    /** Điều kiện WHERE theo chủ giỏ hàng (user hoặc khách). */
    private function ownerCondition(string $alias = ''): array
    {
        $p = $alias !== '' ? $alias . '.' : '';
        if ($this->owner['user_id'] !== null) {
            return ["{$p}user_id = :owner_uid", [':owner_uid' => $this->owner['user_id']]];
        }
        if ($this->owner['session_id'] !== '') {
            return ["{$p}session_id = :owner_sid AND {$p}user_id IS NULL", [':owner_sid' => $this->owner['session_id']]];
        }
        return ['1 = 0', []];
    }

    private function hasOwner(): bool
    {
        return $this->owner['user_id'] !== null || $this->owner['session_id'] !== '';
    }

    /** Bảng inventory thuộc TV5; nếu chưa import thì giỏ hàng vẫn chạy (không giới hạn kho). */
    private function hasInventory(): bool
    {
        if (self::$hasInventory === null) {
            try {
                self::$hasInventory = $this->db->query("SHOW TABLES LIKE 'inventory'")->fetchColumn() !== false;
            } catch (Throwable) {
                self::$hasInventory = false;
            }
        }
        return self::$hasInventory;
    }

    private function fail(string $message): array
    {
        return ['ok' => false, 'level' => 'error', 'message' => $message];
    }

    /** Chuyển đường dẫn ảnh trong DB thành URL (cùng quy tắc với thẻ sản phẩm của TV2). */
    public static function imageUrl(?string $path): string
    {
        $photo = trim((string) $path);
        if ($photo === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $photo)) {
            return $photo;
        }
        $clean = ltrim($photo, '/');
        if (str_starts_with($clean, 'uploads/')) {
            return url($clean);
        }
        if (str_starts_with($clean, 'assets/')) {
            return asset(substr($clean, 7));
        }
        return asset($clean);
    }
}
