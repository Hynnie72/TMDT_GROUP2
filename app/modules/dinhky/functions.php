<?php
function add_points(
    int $userId,
    int $points,
    string $reason,
    ?string $idempotencyKey = null,
    ?int $orderId = null,
    ?int $createdBy = null
): void {
    $reason = trim($reason);
    $idempotencyKey = $idempotencyKey === null
        ? 'manual:' . bin2hex(random_bytes(16))
        : trim($idempotencyKey);
    if ($userId <= 0 || $points === 0 || $reason === '' || mb_strlen($reason) > 255
        || $idempotencyKey === '' || mb_strlen($idempotencyKey) > 120) {
        throw new InvalidArgumentException('Thông tin giao dịch điểm không hợp lệ.');
    }

    $stmt = Database::get()->prepare(
        'INSERT INTO points_transactions
            (user_id, points_delta, reason, order_id, created_by, idempotency_key)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$userId, $points, $reason, $orderId, $createdBy, $idempotencyKey]);
}

function dinhky_normalize_phone(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    if (str_starts_with($digits, '84') && strlen($digits) === 11) {
        return '0' . substr($digits, 2);
    }
    return $digits;
}

function dinhky_address_hash(string $street, string $ward): string
{
    $secret = trim(env('CRON_SECRET'));
    if (strlen($secret) < 32) {
        throw new DomainException('Cần cấu hình CRON_SECRET tối thiểu 32 ký tự để kiểm tra trùng địa chỉ giới thiệu.');
    }

    $canonical = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $street . '|' . $ward) ?? ''));
    return hash_hmac('sha256', $canonical, $secret);
}
