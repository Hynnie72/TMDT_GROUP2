<?php
class SubscriptionModel
{
    private PDO $db;
    private const DISCOUNT_BY_INTERVAL = [2 => 5.00, 4 => 7.50, 6 => 10.00];

    public function __construct()
    {
        $this->db = Database::get();
    }

    public function eligibleVariants(): array
    {
        return $this->db->query(
            "SELECT v.id AS variant_id, v.product_id, p.name AS product_name,
                    v.variant_name, v.sku,
                    CASE
                        WHEN v.sale_price IS NOT NULL
                         AND (v.sale_start_at IS NULL OR v.sale_start_at <= NOW())
                         AND (v.sale_end_at IS NULL OR v.sale_end_at >= NOW())
                        THEN v.sale_price ELSE v.price
                    END AS current_price
             FROM products p
             JOIN product_variants v ON v.product_id = p.id
             WHERE p.is_active = 1 AND p.is_subscription_eligible = 1 AND v.is_active = 1
             ORDER BY p.name, v.sort_order, v.id"
        )->fetchAll();
    }

    public function addresses(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.id, a.receiver_name, a.phone, a.street_address, w.name AS ward
             FROM addresses a JOIN delivery_wards w ON w.id = a.ward_id
             WHERE a.user_id = ? ORDER BY a.is_default DESC, a.id'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT s.*, p.name AS product_name, v.variant_name,
                    a.street_address, w.name AS ward
             FROM subscriptions s
             JOIN product_variants v ON v.id = s.product_variant_id
             JOIN products p ON p.id = v.product_id
             LEFT JOIN addresses a ON a.id = s.address_id
             LEFT JOIN delivery_wards w ON w.id = a.ward_id
             WHERE s.user_id = ? ORDER BY s.created_at DESC, s.id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function create(
        int $userId,
        int $variantId,
        int $quantity,
        int $intervalWeeks,
        int $addressId,
        string $paymentMethod
    ): void {
        if ($userId <= 0 || $variantId <= 0 || $quantity < 1 || $quantity > 50
            || !isset(self::DISCOUNT_BY_INTERVAL[$intervalWeeks])
            || !in_array($paymentMethod, ['cod', 'vnpay'], true)) {
            throw new DomainException('Thông tin gói định kỳ chưa hợp lệ.');
        }

        $variant = $this->db->prepare(
            'SELECT v.id FROM product_variants v
             JOIN products p ON p.id = v.product_id
             WHERE v.id = ? AND v.is_active = 1
               AND p.is_active = 1 AND p.is_subscription_eligible = 1'
        );
        $variant->execute([$variantId]);
        if (!$variant->fetchColumn()) {
            throw new DomainException('Sản phẩm không hỗ trợ giao định kỳ hoặc hiện không bán.');
        }

        $address = $this->db->prepare('SELECT id FROM addresses WHERE id = ? AND user_id = ?');
        $address->execute([$addressId, $userId]);
        if (!$address->fetchColumn()) {
            throw new DomainException('Hãy chọn địa chỉ giao hàng thuộc tài khoản của bạn.');
        }

        $nextOrderAt = (new DateTimeImmutable('now'))
            ->modify('+' . $intervalWeeks . ' weeks')
            ->format('Y-m-d H:i:s');
        $stmt = $this->db->prepare(
            'INSERT INTO subscriptions
                (user_id, product_variant_id, quantity, interval_weeks, next_order_at,
                 payment_method, address_id, discount_percent)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $variantId,
            $quantity,
            $intervalWeeks,
            $nextOrderAt,
            $paymentMethod,
            $addressId,
            self::DISCOUNT_BY_INTERVAL[$intervalWeeks],
        ]);
    }

    public function updateSettings(
        int $userId,
        int $subscriptionId,
        string $status,
        int $addressId,
        string $paymentMethod,
        int $intervalWeeks
    ): void {
        if (!in_array($status, ['active', 'paused', 'cancelled'], true)
            || !in_array($paymentMethod, ['cod', 'vnpay'], true)
            || !isset(self::DISCOUNT_BY_INTERVAL[$intervalWeeks])) {
            throw new DomainException('Trạng thái, chu kỳ hoặc phương thức thanh toán không hợp lệ.');
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'SELECT status, address_id FROM subscriptions WHERE id = ? AND user_id = ? FOR UPDATE'
            );
            $stmt->execute([$subscriptionId, $userId]);
            $current = $stmt->fetch();
            if (!$current) {
                throw new DomainException('Không tìm thấy gói định kỳ.');
            }
            if ($current['status'] === 'cancelled' && $status !== 'cancelled') {
                throw new DomainException('Gói đã hủy không thể kích hoạt lại.');
            }

            if ($addressId > 0) {
                $address = $this->db->prepare('SELECT id FROM addresses WHERE id = ? AND user_id = ?');
                $address->execute([$addressId, $userId]);
                if (!$address->fetchColumn()) {
                    throw new DomainException('Hãy chọn địa chỉ giao hàng thuộc tài khoản của bạn.');
                }
            } elseif ($status === 'active' && empty($current['address_id'])) {
                throw new DomainException('Hãy thêm địa chỉ giao hàng trước khi kích hoạt lại gói.');
            }
            $resolvedAddressId = $addressId > 0 ? $addressId : $current['address_id'];

            $update = $this->db->prepare(
                'UPDATE subscriptions
                 SET status = ?,
                     address_id = ?,
                     payment_method = ?,
                     interval_weeks = ?,
                     discount_percent = ?,
                     paused_at = IF(? = ?, COALESCE(paused_at, NOW()), NULL),
                     cancelled_at = IF(? = ?, COALESCE(cancelled_at, NOW()), NULL)
                 WHERE id = ? AND user_id = ?'
            );
            $update->execute([
                $status,
                $resolvedAddressId,
                $paymentMethod,
                $intervalWeeks,
                self::DISCOUNT_BY_INTERVAL[$intervalWeeks],
                $status,
                'paused',
                $status,
                'cancelled',
                $subscriptionId,
                $userId,
            ]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function skipNextCycle(int $userId, int $subscriptionId, string $expectedNextOrderAt): void
    {
        if ($userId <= 0 || $subscriptionId <= 0 || $expectedNextOrderAt === '') {
            throw new DomainException('Không xác định được kỳ giao cần bỏ.');
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'SELECT status, interval_weeks, next_order_at,
                        next_order_at <= NOW() AS is_due
                 FROM subscriptions
                 WHERE id = ? AND user_id = ?
                 FOR UPDATE'
            );
            $stmt->execute([$subscriptionId, $userId]);
            $subscription = $stmt->fetch();
            if (!$subscription) {
                throw new DomainException('Không tìm thấy gói định kỳ.');
            }
            if ($subscription['status'] !== 'active') {
                throw new DomainException('Chỉ có thể bỏ kỳ của gói đang hoạt động.');
            }
            if ((string) $subscription['next_order_at'] !== $expectedNextOrderAt) {
                throw new DomainException('Lịch gói đã thay đổi. Tải lại trang rồi thử lại.');
            }
            if ((int) $subscription['is_due'] === 1) {
                throw new DomainException('Kỳ giao đã đến hạn và không thể bỏ.');
            }

            $cycleDate = (new DateTimeImmutable($subscription['next_order_at']))->format('Y-m-d');
            $cycleStmt = $this->db->prepare(
                'SELECT id, status, order_id FROM subscription_cycles
                 WHERE subscription_id = ? AND cycle_date = ?
                 FOR UPDATE'
            );
            $cycleStmt->execute([$subscriptionId, $cycleDate]);
            $cycle = $cycleStmt->fetch();
            if ($cycle && ($cycle['order_id'] !== null
                || in_array($cycle['status'], ['order_created', 'paid'], true))) {
                throw new DomainException('Kỳ giao này đã được xử lý nên không thể bỏ.');
            }
            if ($cycle && $cycle['status'] === 'skipped') {
                throw new DomainException('Kỳ giao này đã được bỏ.');
            }

            if ($cycle) {
                $this->db->prepare(
                    "UPDATE subscription_cycles
                     SET status = 'skipped', closed_at = NOW()
                     WHERE id = ?"
                )->execute([(int) $cycle['id']]);
            } else {
                $this->db->prepare(
                    "INSERT INTO subscription_cycles
                        (subscription_id, cycle_date, status, closed_at)
                     VALUES (?, ?, 'skipped', NOW())"
                )->execute([$subscriptionId, $cycleDate]);
            }

            $nextOrderAt = (new DateTimeImmutable($subscription['next_order_at']))
                ->modify('+' . (int) $subscription['interval_weeks'] . ' weeks')
                ->format('Y-m-d H:i:s');
            $this->db->prepare(
                'UPDATE subscriptions SET next_order_at = ? WHERE id = ? AND user_id = ?'
            )->execute([$nextOrderAt, $subscriptionId, $userId]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function processDue(int $limit = 50): int
    {
        $limit = min(max($limit, 1), 200);
        $vnpayCount = (int) $this->db->query(
            "SELECT COUNT(*) FROM subscriptions
             WHERE status = 'active' AND payment_method = 'vnpay' AND next_order_at <= NOW()"
        )->fetchColumn();
        if ($vnpayCount > 0) {
            error_log('[TV7 subscriptions] ' . $vnpayCount . ' due VNPay subscription(s) skipped until TV4 exposes payment URL generation.');
        }

        $stmt = $this->db->query(
            "SELECT id FROM subscriptions
             WHERE status = 'active' AND payment_method = 'cod' AND next_order_at <= NOW()
             ORDER BY next_order_at, id LIMIT {$limit}"
        );

        $processed = 0;
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $subscriptionId) {
            if ($this->processOneDue((int) $subscriptionId)) {
                $processed++;
            }
        }
        return $processed;
    }

    private function processOneDue(int $subscriptionId): bool
    {
        $cycleDate = null;
        try {
            $this->db->beginTransaction();
            $stmt = $this->db->prepare(
                'SELECT s.*, p.id AS product_id, p.name AS product_name, p.is_active AS product_active,
                        p.is_subscription_eligible, v.variant_name, v.price, v.sale_price,
                        v.sale_start_at, v.sale_end_at, v.cost_price, v.is_active AS variant_active
                 FROM subscriptions s
                 JOIN product_variants v ON v.id = s.product_variant_id
                 JOIN products p ON p.id = v.product_id
                 WHERE s.id = ? FOR UPDATE'
            );
            $stmt->execute([$subscriptionId]);
            $subscription = $stmt->fetch();
            if (!$subscription || $subscription['status'] !== 'active'
                || strtotime($subscription['next_order_at']) > time()) {
                $this->db->commit();
                return false;
            }

            if ($subscription['payment_method'] === 'vnpay') {
                $this->db->commit();
                error_log('[TV7 subscriptions] Skipped VNPay subscription ' . $subscriptionId . ': TV4 payment URL flow is not available.');
                return false;
            }
            if ((int) $subscription['product_active'] !== 1
                || (int) $subscription['is_subscription_eligible'] !== 1
                || (int) $subscription['variant_active'] !== 1) {
                throw new DomainException('Sản phẩm trong gói không còn đủ điều kiện giao định kỳ.');
            }

            $cycleDate = (new DateTimeImmutable($subscription['next_order_at']))->format('Y-m-d');
            $cycle = $this->db->prepare(
                "INSERT INTO subscription_cycles (subscription_id, cycle_date, status)
                 VALUES (?, ?, 'scheduled')
                 ON DUPLICATE KEY UPDATE
                    closed_at = IF(status = 'failed', NULL, closed_at),
                    status = IF(status = 'failed', 'scheduled', status)"
            );
            $cycle->execute([$subscriptionId, $cycleDate]);

            $cycleLookup = $this->db->prepare(
                'SELECT status, order_id FROM subscription_cycles
                 WHERE subscription_id = ? AND cycle_date = ? FOR UPDATE'
            );
            $cycleLookup->execute([$subscriptionId, $cycleDate]);
            $existingCycle = $cycleLookup->fetch();
            if ($existingCycle && $existingCycle['status'] === 'skipped') {
                $next = (new DateTimeImmutable($subscription['next_order_at']))
                    ->modify('+' . (int) $subscription['interval_weeks'] . ' weeks')
                    ->format('Y-m-d H:i:s');
                $this->db->prepare('UPDATE subscriptions SET next_order_at = ? WHERE id = ?')
                    ->execute([$next, $subscriptionId]);
                $this->db->commit();
                return false;
            }
            if ($existingCycle && $existingCycle['order_id'] !== null) {
                $next = (new DateTimeImmutable('now'))
                    ->modify('+' . (int) $subscription['interval_weeks'] . ' weeks')
                    ->format('Y-m-d H:i:s');
                $this->db->prepare('UPDATE subscriptions SET next_order_at = ? WHERE id = ?')
                    ->execute([$next, $subscriptionId]);
                $this->db->commit();
                return false;
            }

            $addressStmt = $this->db->prepare(
                'SELECT a.receiver_name, a.phone, a.street_address, w.name AS ward
                 FROM addresses a JOIN delivery_wards w ON w.id = a.ward_id
                 WHERE a.id = ? AND a.user_id = ?'
            );
            $addressStmt->execute([(int) $subscription['address_id'], (int) $subscription['user_id']]);
            $address = $addressStmt->fetch();
            if (!$address) {
                throw new DomainException('Gói không có địa chỉ giao hàng hợp lệ.');
            }

            $basePrice = (float) $subscription['price'];
            if ($subscription['sale_price'] !== null
                && ($subscription['sale_start_at'] === null || $subscription['sale_start_at'] <= date('Y-m-d H:i:s'))
                && ($subscription['sale_end_at'] === null || $subscription['sale_end_at'] >= date('Y-m-d H:i:s'))) {
                $basePrice = (float) $subscription['sale_price'];
            }
            $discount = min(10.0, max(5.0, (float) $subscription['discount_percent']));
            $unitPrice = (int) round($basePrice * (100 - $discount) / 100);
            $orderId = create_order([
                'user_id' => (int) $subscription['user_id'],
                'items' => [[
                    'variant_id' => (int) $subscription['product_variant_id'],
                    'product_id' => (int) $subscription['product_id'],
                    'product_name' => (string) $subscription['product_name'],
                    'variant_label' => (string) $subscription['variant_name'],
                    'unit_price' => $unitPrice,
                    'cost_price' => (float) $subscription['cost_price'],
                    'quantity' => (int) $subscription['quantity'],
                ]],
                'recipient_name' => (string) $address['receiver_name'],
                'recipient_phone' => (string) $address['phone'],
                'district' => (string) $address['ward'],
                'shipping_address' => trim($address['street_address'] . ', ' . $address['ward'] . ', TP.HCM'),
                'shipping_fee' => (int) config('store.shipping_fee', 25000),
                'payment_method' => 'cod',
                'subscription_id' => $subscriptionId,
                'order_source' => 'subscription',
                'created_by' => (int) $subscription['user_id'],
                'idempotency_key' => 'sub:' . $subscriptionId . ':' . str_replace('-', '', $cycleDate),
            ]);
            if ($orderId <= 0) {
                throw new RuntimeException('Không tạo được đơn hàng định kỳ.');
            }
            if (!hold_order_stock($orderId)) {
                throw new DomainException('Không đủ tồn kho để tạo đơn hàng định kỳ.');
            }

            $this->db->prepare(
                "UPDATE subscription_cycles
                 SET status = 'order_created', order_id = ?, closed_at = NOW()
                 WHERE subscription_id = ? AND cycle_date = ?"
            )->execute([$orderId, $subscriptionId, $cycleDate]);
            $next = (new DateTimeImmutable('now'))
                ->modify('+' . (int) $subscription['interval_weeks'] . ' weeks')
                ->format('Y-m-d H:i:s');
            $this->db->prepare('UPDATE subscriptions SET next_order_at = ? WHERE id = ?')
                ->execute([$next, $subscriptionId]);
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            error_log('[TV7 subscriptions] ' . $subscriptionId . ': ' . $e->getMessage());
            if ($cycleDate !== null) {
                try {
                    $failed = $this->db->prepare(
                        "INSERT INTO subscription_cycles (subscription_id, cycle_date, status, closed_at)
                         VALUES (?, ?, 'failed', NOW())
                         ON DUPLICATE KEY UPDATE status = 'failed', closed_at = NOW()"
                    );
                    $failed->execute([$subscriptionId, $cycleDate]);
                } catch (Throwable $recordError) {
                    error_log('[TV7 subscriptions] Could not record failed cycle ' . $subscriptionId . ': ' . $recordError->getMessage());
                }
            }
            return false;
        }
    }
}
