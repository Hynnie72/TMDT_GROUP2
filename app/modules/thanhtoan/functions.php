<?php
/**
 * Helper nội bộ: lấy kết nối PDO từ khung MVC của TV1.
 * TODO: Thay phần bên dưới bằng hàm kết nối DB thực tế của TV1 (vd: return db(); hoặc Database::connect();)
 */
function thanhtoan_db(): PDO
{
    if (function_exists('db')) {
        return db();
    }

    global $pdo;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    throw new RuntimeException('Chưa cấu hình kết nối PDO cho module thanhtoan.');
}

/**
 * Helper nội bộ: đảm bảo session đã bật và trả về user_id (nếu đã đăng nhập) + session_id.
 */
function thanhtoan_cart_owner(): array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $userId = $_SESSION['user']['id'] ?? $_SESSION['user_id'] ?? null;

    return [
        'user_id'    => $userId !== null ? (int) $userId : null,
        'session_id' => session_id(),
    ];
}

// Tạo đơn hàng mới, trả về id đơn hàng (0 = thất bại / chưa tạo)
function create_order(array $data): int
{
    $items = $data['items'] ?? [];
    if (empty($items)) {
        return 0;
    }

    $pdo = thanhtoan_db();
    $owner = thanhtoan_cart_owner();
    $userId = isset($data['user_id']) ? (int) $data['user_id'] : $owner['user_id'];

    try {
        $pdo->beginTransaction();

        // 1. Tính tạm tính từ danh sách sản phẩm
        $subtotal = 0;
        foreach ($items as $item) {
            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $price = max(0, (float) ($item['unit_price'] ?? 0));
            $subtotal += $qty * $price;
        }

        $shippingFee = max(0, (float) ($data['shipping_fee'] ?? 0));
        $couponId = null;
        $couponCode = null;
        $discountAmount = 0;

        // 2. Kiểm tra và áp dụng mã giảm giá (nếu có)
        if (!empty($data['coupon_code'])) {
            $stmtCoupon = $pdo->prepare(
                "SELECT * FROM coupons
                 WHERE code = :code
                   AND is_active = 1
                   AND NOW() BETWEEN start_at AND end_at
                   AND (usage_limit IS NULL OR used_count < usage_limit)
                 FOR UPDATE"
            );
            $stmtCoupon->execute([':code' => trim((string) $data['coupon_code'])]);
            $coupon = $stmtCoupon->fetch(PDO::FETCH_ASSOC);

            if ($coupon && $subtotal >= (float) $coupon['min_order_value']) {
                $couponId = (int) $coupon['id'];
                $couponCode = $coupon['code'];

                if ($coupon['discount_type'] === 'percent') {
                    $discountAmount = round($subtotal * ((float) $coupon['discount_value'] / 100));
                    if ($coupon['max_discount'] !== null) {
                        $discountAmount = min($discountAmount, (float) $coupon['max_discount']);
                    }
                } else {
                    $discountAmount = (float) $coupon['discount_value'];
                }

                $discountAmount = min($discountAmount, $subtotal);

                // Tăng lượt sử dụng mã
                $pdo->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = :id")
                    ->execute([':id' => $couponId]);
            }
        }

        $totalAmount = max(0, $subtotal + $shippingFee - $discountAmount);
        $orderCode = 'ORD' . date('YmdHis') . random_int(100, 999);
        $paymentMethod = in_array($data['payment_method'] ?? 'cod', ['cod', 'vnpay'], true)
            ? $data['payment_method']
            : 'cod';

        // 3. Lưu bảng orders
        $stmtOrder = $pdo->prepare(
            "INSERT INTO orders (
                order_code, user_id, recipient_name, recipient_phone, shipping_address, note,
                subtotal, shipping_fee, coupon_id, coupon_code, discount_amount, total_amount,
                payment_method, payment_status, order_status
            ) VALUES (
                :order_code, :user_id, :recipient_name, :recipient_phone, :shipping_address, :note,
                :subtotal, :shipping_fee, :coupon_id, :coupon_code, :discount_amount, :total_amount,
                :payment_method, 'unpaid', 'pending'
            )"
        );

        $stmtOrder->execute([
            ':order_code'       => $orderCode,
            ':user_id'          => $userId,
            ':recipient_name'   => trim((string) ($data['recipient_name'] ?? '')),
            ':recipient_phone'  => trim((string) ($data['recipient_phone'] ?? '')),
            ':shipping_address' => trim((string) ($data['shipping_address'] ?? '')),
            ':note'             => $data['note'] ?? null,
            ':subtotal'         => $subtotal,
            ':shipping_fee'     => $shippingFee,
            ':coupon_id'        => $couponId,
            ':coupon_code'      => $couponCode,
            ':discount_amount'  => $discountAmount,
            ':total_amount'     => $totalAmount,
            ':payment_method'   => $paymentMethod,
        ]);

        $orderId = (int) $pdo->lastInsertId();

        // 4. Lưu chi tiết đơn hàng vào order_items
        $stmtItem = $pdo->prepare(
            "INSERT INTO order_items (
                order_id, product_id, variant_id, product_name, variant_label, unit_price, quantity, line_total
            ) VALUES (
                :order_id, :product_id, :variant_id, :product_name, :variant_label, :unit_price, :quantity, :line_total
            )"
        );

        foreach ($items as $item) {
            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $unitPrice = max(0, (float) ($item['unit_price'] ?? 0));

            $stmtItem->execute([
                ':order_id'      => $orderId,
                ':product_id'    => isset($item['product_id']) ? (int) $item['product_id'] : null,
                ':variant_id'    => (int) $item['variant_id'],
                ':product_name'  => (string) ($item['product_name'] ?? 'Sản phẩm'),
                ':variant_label' => $item['variant_label'] ?? null,
                ':unit_price'    => $unitPrice,
                ':quantity'      => $qty,
                ':line_total'    => $unitPrice * $qty,
            ]);
        }

        // 5. Xóa giỏ hàng sau khi đặt thành công (nếu đặt từ giỏ hàng)
        if (!empty($data['clear_cart'])) {
            if ($userId !== null) {
                $pdo->prepare("DELETE FROM cart_items WHERE user_id = :uid")->execute([':uid' => $userId]);
            } else {
                $pdo->prepare("DELETE FROM cart_items WHERE session_id = :sid")->execute([':sid' => $owner['session_id']]);
            }
        }

        $pdo->commit();
        return $orderId;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return 0;
    }
}

// Số lượng sản phẩm hiện có trong giỏ hàng (dùng cho badge header)
function cart_count(): int
{
    try {
        $pdo = thanhtoan_db();
        $owner = thanhtoan_cart_owner();

        if ($owner['user_id'] !== null) {
            $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE user_id = :uid");
            $stmt->execute([':uid' => $owner['user_id']]);
        } else {
            $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE session_id = :sid AND user_id IS NULL");
            $stmt->execute([':sid' => $owner['session_id']]);
        }

        return (int) $stmt->fetchColumn();
    } catch (Throwable $e) {
        return 0;
    }
}

// Thêm biến thể sản phẩm vào giỏ (TV2 gọi ở trang chi tiết sản phẩm)
function add_to_cart(int $variantId, int $qty = 1): bool
{
    if ($variantId <= 0 || $qty <= 0) {
        return false;
    }

    try {
        $pdo = thanhtoan_db();
        $owner = thanhtoan_cart_owner();

        if ($owner['user_id'] !== null) {
            $stmt = $pdo->prepare(
                "INSERT INTO cart_items (user_id, session_id, variant_id, quantity)
                 VALUES (:uid, NULL, :vid, :qty)
                 ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)"
            );
            return $stmt->execute([
                ':uid' => $owner['user_id'],
                ':vid' => $variantId,
                ':qty' => $qty,
            ]);
        }

        $stmt = $pdo->prepare(
            "INSERT INTO cart_items (user_id, session_id, variant_id, quantity)
             VALUES (NULL, :sid, :vid, :qty)
             ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)"
        );
        return $stmt->execute([
            ':sid' => $owner['session_id'],
            ':vid' => $variantId,
            ':qty' => $qty,
        ]);
    } catch (Throwable $e) {
        return false;
    }
}
