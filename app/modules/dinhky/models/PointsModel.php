<?php
class PointsModel
{
    private PDO $db;
    private const VND_PER_POINT = 10000;

    public function __construct()
    {
        $this->db = Database::get();
    }

    public function balance(int $userId): int
    {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(points_delta), 0) FROM points_transactions WHERE user_id = ?');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    public function history(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT points_delta, reason, order_id, created_at
             FROM points_transactions WHERE user_id = ?
             ORDER BY created_at DESC, id DESC LIMIT 100'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function activeUsers(): array
    {
        return $this->db->query(
            "SELECT id, full_name, email FROM users
             WHERE status = 'active' ORDER BY full_name, id LIMIT 200"
        )->fetchAll();
    }

    public function adjust(int $userId, int $delta, string $reason, int $adminId, string $idempotencyKey): void
    {
        $reason = trim($reason);
        $idempotencyKey = trim($idempotencyKey);
        if ($userId <= 0 || $delta === 0 || $reason === '' || mb_strlen($reason) > 255) {
            throw new DomainException('Thông tin điều chỉnh điểm không hợp lệ.');
        }
        if ($idempotencyKey === '' || mb_strlen($idempotencyKey) > 120) {
            throw new DomainException('Yêu cầu điều chỉnh điểm không hợp lệ. Tải lại trang và thử lại.');
        }

        $this->db->beginTransaction();
        try {
            $user = $this->db->prepare('SELECT id FROM users WHERE id = ? AND status = ? FOR UPDATE');
            $user->execute([$userId, 'active']);
            if (!$user->fetchColumn()) {
                throw new DomainException('Không tìm thấy tài khoản đang hoạt động.');
            }

            $existing = $this->db->prepare(
                'SELECT user_id, points_delta, reason, created_by
                 FROM points_transactions WHERE idempotency_key = ? FOR UPDATE'
            );
            $existing->execute([$idempotencyKey]);
            $record = $existing->fetch();
            if ($record) {
                if ((int) $record['user_id'] !== $userId || (int) $record['points_delta'] !== $delta
                    || $record['reason'] !== $reason || (int) $record['created_by'] !== $adminId) {
                    throw new DomainException('Khóa yêu cầu đã được dùng cho một điều chỉnh khác.');
                }
                $this->db->commit();
                return;
            }

            if ($this->balance($userId) + $delta < 0) {
                throw new DomainException('Không thể trừ điểm nhiều hơn số dư hiện tại.');
            }

            add_points(
                $userId,
                $delta,
                $reason,
                $idempotencyKey,
                null,
                $adminId
            );
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function awardCompletedOrders(): int
    {
        $ids = $this->db->query(
            "SELECT o.id FROM orders o
             WHERE o.order_status = 'completed' AND o.payment_status = 'paid'
               AND o.user_id IS NOT NULL AND o.total_amount > 0
               AND NOT EXISTS (
                   SELECT 1 FROM points_transactions pt
                   WHERE pt.idempotency_key = CONCAT('order:', o.id, ':completed-points')
               )
             ORDER BY o.completed_at, o.id LIMIT 100"
        )->fetchAll(PDO::FETCH_COLUMN);

        $awarded = 0;
        foreach ($ids as $orderId) {
            $didAward = false;
            try {
                $this->db->beginTransaction();
                $stmt = $this->db->prepare(
                    "SELECT id, user_id, total_amount FROM orders
                     WHERE id = ? AND order_status = 'completed' AND payment_status = 'paid'
                     FOR UPDATE"
                );
                $stmt->execute([(int) $orderId]);
                $order = $stmt->fetch();
                if (!$order || (int) $order['user_id'] <= 0) {
                    $this->db->commit();
                    continue;
                }

                $key = 'order:' . (int) $order['id'] . ':completed-points';
                $exists = $this->db->prepare('SELECT id FROM points_transactions WHERE idempotency_key = ?');
                $exists->execute([$key]);
                if (!$exists->fetchColumn()) {
                    $points = max(1, (int) floor((float) $order['total_amount'] / self::VND_PER_POINT));
                    if ($points > 0) {
                        add_points(
                            (int) $order['user_id'],
                            $points,
                            'Tích điểm đơn hàng hoàn tất',
                            $key,
                            (int) $order['id']
                        );
                        $didAward = true;
                    }
                }
                $this->db->commit();
                if ($didAward) {
                    $awarded++;
                }
            } catch (Throwable $e) {
                if ($this->db->inTransaction()) {
                    $this->db->rollBack();
                }
                error_log('[TV7 points] order ' . (int) $orderId . ': ' . $e->getMessage());
            }
        }

        return $awarded;
    }
}
