<?php
class ReferralModel
{
    private PDO $db;
    private const REWARD_POINTS = 300;

    public function __construct()
    {
        $this->db = Database::get();
    }

    public function dashboard(int $userId): array
    {
        $code = $this->getOrCreateCode($userId);
        $stmt = $this->db->prepare(
            'SELECT rr.status, rr.reward_points, rr.created_at, rr.rewarded_at,
                    u.full_name AS referred_name, o.order_code
             FROM referral_redemptions rr
             JOIN referral_codes rc ON rc.id = rr.referral_code_id
             JOIN users u ON u.id = rr.referred_user_id
             LEFT JOIN orders o ON o.id = rr.qualifying_order_id
             WHERE rc.user_id = ? ORDER BY rr.created_at DESC LIMIT 100'
        );
        $stmt->execute([$userId]);

        return [
            'code' => $code,
            'reward_points' => self::REWARD_POINTS,
            'redemptions' => $stmt->fetchAll(),
        ];
    }

    public function addresses(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT a.id, a.street_address, w.name AS ward
             FROM addresses a JOIN delivery_wards w ON w.id = a.ward_id
             WHERE a.user_id = ? ORDER BY a.is_default DESC, a.id'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    private function getOrCreateCode(int $userId): string
    {
        $find = $this->db->prepare('SELECT code FROM referral_codes WHERE user_id = ? LIMIT 1');
        $find->execute([$userId]);
        $existing = $find->fetchColumn();
        if ($existing !== false) {
            return (string) $existing;
        }

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $code = 'PAW' . strtoupper(bin2hex(random_bytes(4)));
            try {
                $this->db->prepare('INSERT INTO referral_codes (user_id, code) VALUES (?, ?)')
                    ->execute([$userId, $code]);
                return $code;
            } catch (PDOException $e) {
                $find->execute([$userId]);
                $existing = $find->fetchColumn();
                if ($existing !== false) {
                    return (string) $existing;
                }
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
            }
        }

        throw new RuntimeException('Không tạo được mã giới thiệu duy nhất sau nhiều lần thử.');
    }

    public function redeem(int $userId, string $code, int $addressId): void
    {
        $code = strtoupper(trim($code));
        if ($userId <= 0 || $code === '' || $addressId <= 0) {
            throw new DomainException('Hãy nhập mã giới thiệu và chọn địa chỉ giao hàng.');
        }

        $this->db->beginTransaction();
        try {
            $userStmt = $this->db->prepare('SELECT id FROM users WHERE id = ? FOR UPDATE');
            $userStmt->execute([$userId]);
            if (!$userStmt->fetchColumn()) {
                throw new DomainException('Không tìm thấy tài khoản.');
            }

            $addressStmt = $this->db->prepare(
                'SELECT a.phone, a.street_address, w.name AS ward
                 FROM addresses a JOIN delivery_wards w ON w.id = a.ward_id
                 WHERE a.id = ? AND a.user_id = ?'
            );
            $addressStmt->execute([$addressId, $userId]);
            $address = $addressStmt->fetch();
            if (!$address) {
                throw new DomainException('Địa chỉ không thuộc tài khoản của bạn.');
            }
            $phoneNorm = dinhky_normalize_phone((string) $address['phone']);
            if (strlen($phoneNorm) < 10 || strlen($phoneNorm) > 20) {
                throw new DomainException('Địa chỉ giao hàng cần có số điện thoại hợp lệ.');
            }
            $addressHash = dinhky_address_hash((string) $address['street_address'], (string) $address['ward']);

            $codeStmt = $this->db->prepare(
                'SELECT id, user_id FROM referral_codes WHERE code = ? AND is_active = 1 FOR UPDATE'
            );
            $codeStmt->execute([$code]);
            $referral = $codeStmt->fetch();
            if (!$referral) {
                throw new DomainException('Mã giới thiệu không tồn tại hoặc đã ngừng hoạt động.');
            }
            if ((int) $referral['user_id'] === $userId) {
                throw new DomainException('Bạn không thể sử dụng mã giới thiệu của chính mình.');
            }

            $existingUser = $this->db->prepare(
                'SELECT id FROM referral_redemptions WHERE referred_user_id = ? LIMIT 1'
            );
            $existingUser->execute([$userId]);
            if ($existingUser->fetchColumn()) {
                throw new DomainException('Tài khoản này đã gửi yêu cầu giới thiệu trước đó.');
            }

            $duplicate = $this->db->prepare(
                "SELECT id FROM referral_redemptions
                 WHERE status IN ('pending', 'qualified', 'rewarded')
                   AND (phone_norm = ? OR address_hash = ?) LIMIT 1
                 FOR UPDATE"
            );
            $duplicate->execute([$phoneNorm, $addressHash]);
            if ($duplicate->fetchColumn()) {
                throw new DomainException('Số điện thoại hoặc địa chỉ này đã được dùng cho ưu đãi giới thiệu.');
            }

            $this->db->prepare(
                "INSERT INTO referral_redemptions
                    (referral_code_id, referred_user_id, phone_norm, address_hash, reward_points)
                 VALUES (?, ?, ?, ?, ?)"
            )->execute([
                (int) $referral['id'],
                $userId,
                $phoneNorm,
                $addressHash,
                self::REWARD_POINTS,
            ]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function rewardQualifiedReferrals(): int
    {
        $ids = $this->db->query(
            "SELECT rr.id FROM referral_redemptions rr
             WHERE rr.status = 'pending' AND rr.reward_points > 0
               AND EXISTS (
                   SELECT 1 FROM orders o
                   WHERE o.user_id = rr.referred_user_id
                     AND o.order_status = 'completed' AND o.payment_status = 'paid'
                     AND o.created_at >= rr.created_at
               )
             ORDER BY rr.created_at, rr.id LIMIT 100"
        )->fetchAll(PDO::FETCH_COLUMN);

        $rewarded = 0;
        foreach ($ids as $redemptionId) {
            try {
                $this->db->beginTransaction();
                $stmt = $this->db->prepare(
                    "SELECT rr.id, rr.referred_user_id, rr.reward_points, rr.created_at AS redemption_created_at,
                            rc.user_id AS referrer_id
                     FROM referral_redemptions rr
                     JOIN referral_codes rc ON rc.id = rr.referral_code_id
                     WHERE rr.id = ? AND rr.status = 'pending' FOR UPDATE"
                );
                $stmt->execute([(int) $redemptionId]);
                $redemption = $stmt->fetch();
                if (!$redemption) {
                    $this->db->commit();
                    continue;
                }

                $orderStmt = $this->db->prepare(
                    "SELECT id FROM orders
                     WHERE user_id = ? AND order_status = 'completed' AND payment_status = 'paid'
                       AND created_at >= ?
                     ORDER BY completed_at, id LIMIT 1"
                );
                $orderStmt->execute([
                    (int) $redemption['referred_user_id'],
                    $redemption['redemption_created_at'],
                ]);
                $orderId = $orderStmt->fetchColumn();
                if ($orderId === false) {
                    $this->db->commit();
                    continue;
                }

                $key = 'referral:' . (int) $redemption['id'] . ':reward';
                $exists = $this->db->prepare('SELECT id FROM points_transactions WHERE idempotency_key = ?');
                $exists->execute([$key]);
                if ((int) $redemption['reward_points'] > 0 && !$exists->fetchColumn()) {
                    add_points(
                        (int) $redemption['referrer_id'],
                        (int) $redemption['reward_points'],
                        'Thưởng giới thiệu thành viên mới',
                        $key,
                        (int) $orderId
                    );
                }

                $this->db->prepare(
                    "UPDATE referral_redemptions
                     SET status = 'rewarded', qualifying_order_id = ?, rewarded_at = NOW()
                     WHERE id = ? AND status = 'pending'"
                )->execute([(int) $orderId, (int) $redemption['id']]);
                $this->db->commit();
                if ((int) $redemption['reward_points'] > 0) {
                    $rewarded++;
                }
            } catch (Throwable $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                error_log('[TV7 referrals] redemption ' . (int) $redemptionId . ': ' . $e->getMessage());
            }
        }

        return $rewarded;
    }
}
