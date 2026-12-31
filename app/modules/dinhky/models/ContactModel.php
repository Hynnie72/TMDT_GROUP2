<?php
class ContactModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::get();
    }

    public function create(?int $userId, string $name, ?string $email, ?string $phone, string $subject, string $message): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO contact_messages (user_id, name, email, phone, subject, message)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $name, $email, $phone, $subject, $message]);
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT cm.*, u.full_name AS account_name, h.full_name AS handler_name
             FROM contact_messages cm
             LEFT JOIN users u ON u.id = cm.user_id
             LEFT JOIN users h ON h.id = cm.handled_by_user_id
             ORDER BY FIELD(cm.status, \'new\', \'in_progress\', \'resolved\'), cm.created_at DESC
             LIMIT 200'
        )->fetchAll();
    }

    public function update(int $messageId, string $status, string $note, int $adminId): void
    {
        if ($messageId <= 0 || !in_array($status, ['new', 'in_progress', 'resolved'], true)
            || mb_strlen($note) > 5000) {
            throw new DomainException('Thông tin xử lý liên hệ không hợp lệ.');
        }

        $stmt = $this->db->prepare(
            'UPDATE contact_messages
             SET status = ?, staff_note = ?, handled_by_user_id = ?, handled_at = NOW()
             WHERE id = ?'
        );
        $stmt->execute([$status, trim($note) !== '' ? trim($note) : null, $adminId, $messageId]);
        if ($stmt->rowCount() === 0) {
            $exists = $this->db->prepare('SELECT id FROM contact_messages WHERE id = ?');
            $exists->execute([$messageId]);
            if (!$exists->fetchColumn()) {
                throw new DomainException('Không tìm thấy tin nhắn liên hệ.');
            }
        }
    }
}
