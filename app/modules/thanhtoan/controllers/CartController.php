<?php

/**
 * Lấy kết nối PDO dùng chung từ khung MVC của hệ thống.
 */
function thanhtoan_db(): PDO
{
    return Database::get();
}

/**
 * Xác định chủ giỏ hàng: user_id (đã đăng nhập) hoặc mã giỏ khách (chưa đăng nhập).
 *
 * - Khách chưa đăng nhập dùng mã ngẫu nhiên lưu trong session ($_SESSION['_cart_token'])
 *   thay vì session_id(): khi đăng nhập TV3 gọi session_regenerate_id() làm đổi session_id,
 *   nếu dùng session_id() khách sẽ mất giỏ hàng.
 * - Khi khách vừa đăng nhập, giỏ hàng tạm được gộp tự động vào giỏ của tài khoản.
 * - Khóa 'session_id' được giữ nguyên tên để tương thích với create_order().
 */
function thanhtoan_cart_owner(): array
{
    if (is_cli()) {
        return ['user_id' => null, 'session_id' => ''];
    }
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user = function_exists('current_user') ? current_user() : ($_SESSION['user'] ?? null);
    $userId = isset($user['id']) ? (int) $user['id'] : null;

    if ($userId !== null) {
        // Vừa đăng nhập mà còn giỏ hàng tạm → gộp vào giỏ tài khoản
        if (!empty($_SESSION['_cart_token'])) {
            thanhtoan_merge_guest_cart($userId, (string) $_SESSION['_cart_token']);
            unset($_SESSION['_cart_token']);
        }
        return ['user_id' => $userId, 'session_id' => ''];
    }

    if (empty($_SESSION['_cart_token']) || !is_string($_SESSION['_cart_token'])) {
        $_SESSION['_cart_token'] = bin2hex(random_bytes(16));
    }
    return ['user_id' => null, 'session_id' => $_SESSION['_cart_token']];
}

/**
 * Gộp giỏ hàng tạm của khách (theo mã giỏ) vào giỏ của tài khoản sau khi đăng nhập.
 * Trùng sản phẩm thì cộng dồn số lượng (tối đa 99 / dòng).
 */
function thanhtoan_merge_guest_cart(int $userId, string $guestToken): void
{
    if ($userId <= 0 || $guestToken === '') {
        return;
    }

    $pdo = null;
    $startedTx = false;
    try {
        $pdo = thanhtoan_db();
        $stmt = $pdo->prepare("SELECT variant_id, quantity FROM cart_items WHERE session_id = :sid AND user_id IS NULL");
        $stmt->execute([':sid' => $guestToken]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) {
            return;
        }

        $startedTx = !$pdo->inTransaction();
        if ($startedTx) {
            $pdo->beginTransaction();
        }

        $upsert = $pdo->prepare(
            "INSERT INTO cart_items (user_id, session_id, variant_id, quantity)
             VALUES (:uid, NULL, :vid, :qty)
             ON DUPLICATE KEY UPDATE quantity = LEAST(quantity + VALUES(quantity), 99)"
        );
        foreach ($rows as $row) {
            $upsert->execute([
                ':uid' => $userId,
                ':vid' => (int) $row['variant_id'],
                ':qty' => min(99, max(1, (int) $row['quantity'])),
            ]);
        }

        $pdo->prepare("DELETE FROM cart_items WHERE session_id = :sid AND user_id IS NULL")
            ->execute([':sid' => $guestToken]);

        if ($startedTx) {
            $pdo->commit();
        }
    } catch (Throwable $e) {
        if ($startedTx && $pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('[PawHome TV4] merge cart: ' . $e->getMessage());
    }
}

/**
 * Phí giao hàng nội thành theo tạm tính của giỏ.
 *  - Giỏ trống: 0₫
 *  - Tạm tính >= FREESHIP_THRESHOLD (mặc định 400.000₫): miễn phí
 *  - Còn lại: SHIPPING_FEE (mặc định 25.000₫)
 * Dùng chung cho trang giỏ hàng và trang thanh toán để số liệu luôn khớp.
 */
function cart_shipping_fee(int|float $subtotal): int
{
    if ($subtotal <= 0) {
        return 0;
    }
    $threshold = (int) config('store.freeship_threshold', 400000);
    $fee = max(0, (int) config('store.shipping_fee', 25000));

    return ($threshold > 0 && $subtotal >= $threshold) ? 0 : $fee;
}

// Tạo đơn hàng mới, trả về id đơn hàng (0 = thất bại / chưa tạo)
function create_order(array $data): int
{
    $items = $data['items'] ?? [];
    if (empty($items)) {
        return 0;
    }

    $pdo = null;
    $startedTx = false;

    try {
        $pdo = thanhtoan_db();
        $owner = thanhtoan_cart_owner();
        $userId = isset($data['user_id']) ? (int) $data['user_id'] : $owner['user_id'];
        $idempotencyKey = !empty($data['idempotency_key']) ? trim((string) $data['idempotency_key']) : null;

        // 0. Nếu có idempotency_key đã tồn tại thì trả về id đơn cũ để tránh tạo trùng
        if ($idempotencyKey !== null) {
            $stmtExist = $pdo->prepare("SELECT id FROM orders WHERE idempotency_key = :key LIMIT 1");
            $stmtExist->execute([':key' => $idempotencyKey]);
            $existingId = $stmtExist->fetchColumn();
            if ($existingId !== false) {
                return (int) $existingId;
            }
        }

        // Chỉ mở transaction mới nếu bên gọi chưa mở sẵn
        $startedTx = !$pdo->inTransaction();
        if ($startedTx) {
            $pdo->beginTransaction();
        }

        // 1. Tính tạm tính từ danh sách sản phẩm
        $subtotal = 0;
        foreach ($items as $item) {
            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $price = max(0, (float) ($item['unit_price'] ?? 0));
            $subtotal += $qty * $price;
        }

        $shippingFee = max(0, (float) ($data['shipping_fee'] ?? 0));
        $pointsUsed = max(0, (int) ($data['points_used'] ?? 0));
        $pointsDiscount = max(0, (float) ($data['points_discount'] ?? 0));
        $referralCode = !empty($data['referral_code']) ? trim((string) $data['referral_code']) : null;
        $referralDiscount = max(0, (float) ($data['referral_discount'] ?? 0));

        $couponId = null;
        $couponCode = null;
        $discountAmount = 0;

        // 2. Kiểm tra và áp dụng mã giảm giá (nếu có)
        // TODO (Tuần 2): Chặn không cho dùng chung coupon_code với referral_code (chỉ chọn 1 trong 2)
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
                $canUseCoupon = true;

                // Kiểm tra điều kiện đơn đầu tiên (is_welcome)
                if ((int) $coupon['is_welcome'] === 1) {
                    if ($userId === null) {
                        $canUseCoupon = false;
                    } else {
                        $stmtFirst = $pdo->prepare(
                            "SELECT COUNT(*) FROM orders
                             WHERE user_id = :uid AND order_status != 'cancelled'"
                        );
                        $stmtFirst->execute([':uid' => $userId]);
                        if ((int) $stmtFirst->fetchColumn() > 0) {
                            $canUseCoupon = false;
                        }
                    }
                }

                // Kiểm tra giới hạn lượt dùng mỗi user (per_user_limit)
                if ($canUseCoupon && $coupon['per_user_limit'] !== null && $userId !== null) {
                    $stmtUsage = $pdo->prepare(
                        "SELECT COUNT(*) FROM coupon_usages
                         WHERE coupon_id = :cid AND user_id = :uid"
                    );
                    $stmtUsage->execute([
                        ':cid' => (int) $coupon['id'],
                        ':uid' => $userId,
                    ]);
                    if ((int) $stmtUsage->fetchColumn() >= (int) $coupon['per_user_limit']) {
                        $canUseCoupon = false;
                    }
                }

                if ($canUseCoupon) {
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

                    $pdo->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = :id")
                        ->execute([':id' => $couponId]);
                }
            }
        }

        $totalDiscount = $discountAmount + $pointsDiscount + $referralDiscount;
        $totalAmount = max(0, $subtotal + $shippingFee - $totalDiscount);

        $orderCode = 'ORD' . date('YmdHis') . random_int(100, 999);
        $paymentMethod = in_array($data['payment_method'] ?? 'cod', ['cod', 'vnpay'], true)
            ? $data['payment_method']
            : 'cod';
        $paymentExpiresAt = $data['payment_expires_at']
            ?? ($paymentMethod === 'vnpay' ? date('Y-m-d H:i:s', strtotime('+30 minutes')) : null);

        // 3. Lưu bảng orders (order_source thống nhất với TV5: web / staff / subscription)
        $stmtOrder = $pdo->prepare(
            "INSERT INTO orders (
                order_code, idempotency_key, user_id,
                recipient_name, recipient_phone, district, shipping_address, note,
                subtotal, shipping_fee,
                coupon_id, coupon_code, discount_amount,
                points_used, points_discount, referral_code, referral_discount,
                total_amount,
                subscription_id, order_source, created_by,
                payment_method, payment_status, payment_expires_at, order_status
            ) VALUES (
                :order_code, :idempotency_key, :user_id,
                :recipient_name, :recipient_phone, :district, :shipping_address, :note,
                :subtotal, :shipping_fee,
                :coupon_id, :coupon_code, :discount_amount,
                :points_used, :points_discount, :referral_code, :referral_discount,
                :total_amount,
                :subscription_id, :order_source, :created_by,
                :payment_method, 'unpaid', :payment_expires_at, 'pending'
            )"
        );

        $stmtOrder->execute([
            ':order_code'         => $orderCode,
            ':idempotency_key'    => $idempotencyKey,
            ':user_id'            => $userId,
            ':recipient_name'     => trim((string) ($data['recipient_name'] ?? '')),
            ':recipient_phone'    => trim((string) ($data['recipient_phone'] ?? '')),
            ':district'           => !empty($data['district']) ? trim((string) $data['district']) : null,
            ':shipping_address'   => trim((string) ($data['shipping_address'] ?? '')),
            ':note'               => $data['note'] ?? null,
            ':subtotal'           => $subtotal,
            ':shipping_fee'       => $shippingFee,
            ':coupon_id'          => $couponId,
            ':coupon_code'        => $couponCode,
            ':discount_amount'    => $discountAmount,
            ':points_used'        => $pointsUsed,
            ':points_discount'    => $pointsDiscount,
            ':referral_code'      => $referralCode,
            ':referral_discount'  => $referralDiscount,
            ':total_amount'       => $totalAmount,
            ':subscription_id'    => isset($data['subscription_id']) ? (int) $data['subscription_id'] : null,
            ':order_source'       => trim((string) ($data['order_source'] ?? 'web')),
            ':created_by'         => isset($data['created_by']) ? (int) $data['created_by'] : $userId,
            ':payment_method'     => $paymentMethod,
            ':payment_expires_at' => $paymentExpiresAt,
        ]);

        $orderId = (int) $pdo->lastInsertId();

        // 4. Ghi nhận lịch sử dùng mã vào coupon_usages (nếu có áp mã)
        if ($couponId !== null) {
            $pdo->prepare(
                "INSERT INTO coupon_usages (coupon_id, user_id, order_id, discount_amount)
                 VALUES (:cid, :uid, :oid, :discount)"
            )->execute([
                ':cid'      => $couponId,
                ':uid'      => $userId,
                ':oid'      => $orderId,
                ':discount' => $discountAmount,
            ]);
        }

        // 5. Lưu chi tiết đơn hàng vào order_items (kèm cost_price)
        $stmtItem = $pdo->prepare(
            "INSERT INTO order_items (
                order_id, product_id, variant_id, product_name, variant_label,
                unit_price, cost_price, quantity, line_total
            ) VALUES (
                :order_id, :product_id, :variant_id, :product_name, :variant_label,
                :unit_price, :cost_price, :quantity, :line_total
            )"
        );

        foreach ($items as $item) {
            $qty = max(1, (int) ($item['quantity'] ?? 1));
            $unitPrice = max(0, (float) ($item['unit_price'] ?? 0));
            $costPrice = max(0, (float) ($item['cost_price'] ?? 0));

            $stmtItem->execute([
                ':order_id'      => $orderId,
                ':product_id'    => isset($item['product_id']) ? (int) $item['product_id'] : null,
                ':variant_id'    => (int) $item['variant_id'],
                ':product_name'  => (string) ($item['product_name'] ?? 'Sản phẩm'),
                ':variant_label' => $item['variant_label'] ?? null,
                ':unit_price'    => $unitPrice,
                ':cost_price'    => $costPrice,
                ':quantity'      => $qty,
                ':line_total'    => $unitPrice * $qty,
            ]);
        }

        // 6. Xóa giỏ hàng sau khi đặt thành công (nếu đặt từ giỏ hàng)
        if (!empty($data['clear_cart'])) {
            if ($userId !== null) {
                $pdo->prepare("DELETE FROM cart_items WHERE user_id = :uid")
                    ->execute([':uid' => $userId]);
            } elseif ($owner['session_id'] !== '') {
                $pdo->prepare("DELETE FROM cart_items WHERE session_id = :sid AND user_id IS NULL")
                    ->execute([':sid' => $owner['session_id']]);
            }
        }

        if ($startedTx && $pdo->inTransaction()) {
            $pdo->commit();
        }

        return $orderId;
    } catch (Throwable $e) {
        if ($startedTx && $pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log($e->getMessage());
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
        } elseif ($owner['session_id'] !== '') {
            $stmt = $pdo->prepare("SELECT COALESCE(SUM(quantity), 0) FROM cart_items WHERE session_id = :sid AND user_id IS NULL");
            $stmt->execute([':sid' => $owner['session_id']]);
        } else {
            return 0;
        }

        return (int) $stmt->fetchColumn();
    } catch (Throwable $e) {
        error_log($e->getMessage());
        return 0;
    }
}

/**
 * Thêm biến thể sản phẩm vào giỏ (TV2 có thể gọi ở trang chi tiết sản phẩm).
 * Có kiểm tra biến thể còn bán, tồn kho (TV5) và giới hạn 99 / dòng.
 * Cần thông báo chi tiết thì dùng trực tiếp (new CartService())->add(...).
 */
function add_to_cart(int $variantId, int $qty = 1): bool
{
    if ($variantId <= 0 || $qty <= 0) {
        return false;
    }

    try {
        return (new CartService())->add($variantId, $qty)['ok'];
    } catch (Throwable $e) {
        error_log('[PawHome TV4] add_to_cart: ' . $e->getMessage());
        return false;
    }
}
