<?php
function tk_db(): PDO { return Database::get(); }
function tk_q(string $sql, array $args = []): PDOStatement {
    $s = tk_db()->prepare($sql);
    $s->execute($args);
    return $s;
}
function tk_url(string $path): string { return url($path); }
function tk_redirect(string $path): never { header('Location: ' . tk_url($path)); exit; }
function tk_post(string $key): string { return is_string($_POST[$key] ?? null) ? $_POST[$key] : ''; }
function tk_is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

// Tạo token, gửi qua send_mail() của TV6; trả về link test nếu đang debug trên localhost
function tk_token(int $userId, string $type, int $minutes, string $path): string {
    $token = bin2hex(random_bytes(32));
    tk_q('INSERT INTO user_tokens (user_id, type, token_hash, expires_at)
          VALUES (?, ?, ?, NOW() + INTERVAL ' . $minutes . ' MINUTE)', [$userId, $type, hash('sha256', $token)]);
    // Link trong email lấy từ APP_URL, không lấy theo header Host do người gửi request tự đặt
    $link = rtrim((string) config('app.url'), '/') . $path . '?token=' . $token;
    $to = tk_q('SELECT email FROM users WHERE id = ?', [$userId])->fetchColumn();
    send_mail((string) $to, $type === 'verify_email' ? 'Xác minh email PawHome' : 'Đặt lại mật khẩu PawHome',
        '<p><a href="' . e($link) . '">Bấm vào đây để tiếp tục</a></p>');
    $host = parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
    // Kiểm tra cả IP thật của người gửi, vì header Host có thể bị giả mạo
    $local = config('app.debug')
        && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)
        && in_array($host, ['localhost', '127.0.0.1'], true);
    return $local ? tk_url($path . '?token=' . $token) : '';
}
function tk_find_token(string $type): array|false {
    $token = $_GET['token'] ?? $_POST['token'] ?? '';
    return tk_q('SELECT id, user_id FROM user_tokens WHERE token_hash = ? AND type = ?
                 AND used_at IS NULL AND expires_at > NOW()', [hash('sha256', (string) $token), $type])->fetch();
}

function tk_stamp(?string $hash): string { return substr(hash('sha256', (string) $hash), 0, 16); }
function tk_login(array $u): void {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int) $u['id'], 'name' => $u['full_name'], 'email' => $u['email'],
                         'role' => $u['role'], 'stamp' => tk_stamp($u['password_hash'])];
    log_action('login', '', 'user', (int) $u['id']);
}

// Captcha: dùng reCAPTCHA v2 nếu .env có khóa, không thì hỏi phép cộng
function tk_captcha(): string {
    if (env('CAPTCHA_SITE_KEY') !== '') {
        return '<script src="https://www.google.com/recaptcha/api.js" async defer></script>'
            . '<div class="g-recaptcha" data-sitekey="' . e(env('CAPTCHA_SITE_KEY')) . '"></div>';
    }
    [$a, $b] = [random_int(1, 9), random_int(1, 9)];
    $_SESSION['captcha'] = (string) ($a + $b);
    return '<label class="block">' . "$a + $b" . ' = ? <input name="captcha" inputmode="numeric" required class="mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2.5"></label>';
}
function tk_captcha_ok(): bool {
    if (env('CAPTCHA_SITE_KEY') !== '') {
        $r = tk_http('https://www.google.com/recaptcha/api/siteverify',
            ['secret' => env('CAPTCHA_SECRET_KEY'), 'response' => tk_post('g-recaptcha-response')]);
        return !empty($r['success']);
    }
    $answer = $_SESSION['captcha'] ?? null;
    unset($_SESSION['captcha']);
    return $answer !== null && trim(tk_post('captcha')) === $answer;
}
function tk_http(string $url, ?array $post = null, array $headers = []): array {
    $c = curl_init($url);
    curl_setopt_array($c, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 10, CURLOPT_HTTPHEADER => $headers]);
    if ($post !== null) curl_setopt($c, CURLOPT_POSTFIELDS, http_build_query($post));
    $body = curl_exec($c);
    return json_decode((string) $body, true) ?: [];
}
