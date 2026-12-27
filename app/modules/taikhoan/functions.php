<?php
require_once __DIR__ . '/helpers.php';

function current_user(): ?array
{
    static $checked = null;
    $s = $_SESSION['user'] ?? null;
    if ($s === null || $checked === session_id()) return $s;
    $u = tk_q('SELECT full_name, email, role, status, password_hash FROM users WHERE id = ?', [$s['id']])->fetch();
    if (!$u || $u['status'] !== 'active' || tk_stamp($u['password_hash']) !== ($s['stamp'] ?? '')) {
        unset($_SESSION['user']);
        return null;
    }
    $checked = session_id();
    return $_SESSION['user'] = ['name' => $u['full_name'], 'email' => $u['email'], 'role' => $u['role']] + $s;
}
function is_logged_in(): bool { return current_user() !== null; }
function current_role(): ?string { return current_user()['role'] ?? null; }

function require_role(string ...$roles): void
{
    if (!is_logged_in()) tk_redirect('/dang-nhap');
    if ($roles && !in_array(current_role(), $roles, true)) {
        http_response_code(403);
        exit('Bạn không có quyền.');
    }
}

// 2 tham số đầu giữ như khung chung: log_action('order_status', '12:shipping')
function log_action(string $action, string $detail = '', ?string $type = null, ?int $id = null): void
{
    tk_q('INSERT INTO audit_logs (user_id, action, target_type, target_id, detail, ip_address)
          VALUES (?, ?, ?, ?, ?, ?)',
        [current_user()['id'] ?? null, $action, $type, $id, $detail, $_SERVER['REMOTE_ADDR'] ?? null]);
}
