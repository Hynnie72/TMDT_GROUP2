<?php
class GoogleController extends Controller
{
    private function fail(string $message): never
    {
        flash('error', $message);
        $this->redirect('/dang-nhap');
    }

    public function start(): void
    {
        if (env('GOOGLE_CLIENT_ID') === '') $this->fail('Chưa cấu hình đăng nhập Google trong file .env.');
        $_SESSION['google_state'] = bin2hex(random_bytes(16));
        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id' => env('GOOGLE_CLIENT_ID'), 'redirect_uri' => env('GOOGLE_REDIRECT_URI'),
            'response_type' => 'code', 'scope' => 'openid email profile', 'state' => $_SESSION['google_state'],
        ]));
        exit;
    }

    public function callback(): void
    {
        $state = $_SESSION['google_state'] ?? '';
        unset($_SESSION['google_state']);
        $code = (string) ($_GET['code'] ?? '');
        if ($state === '' || $code === '' || !hash_equals($state, (string) ($_GET['state'] ?? ''))) {
            $this->fail('Đăng nhập Google không thành công, hãy thử lại.');
        }
        $t = tk_http('https://oauth2.googleapis.com/token', [
            'code' => $code, 'client_id' => env('GOOGLE_CLIENT_ID'), 'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'redirect_uri' => env('GOOGLE_REDIRECT_URI'), 'grant_type' => 'authorization_code',
        ]);
        $g = empty($t['access_token']) ? [] : tk_http('https://openidconnect.googleapis.com/v1/userinfo',
            null, ['Authorization: Bearer ' . $t['access_token']]);
        if (empty($g['sub']) || empty($g['email']) || empty($g['email_verified'])) {
            $this->fail('Không lấy được thông tin từ Google.');
        }
        $u = tk_q('SELECT * FROM users WHERE google_id = ?', [$g['sub']])->fetch();
        if (!$u) {
            $u = tk_q('SELECT * FROM users WHERE email = ?', [$g['email']])->fetch();
            if ($u) {
                // Tài khoản chưa xác minh có thể do người khác đăng ký trước bằng email này: bỏ mật khẩu cũ
                tk_q('UPDATE users SET google_id = ?, password_hash = IF(email_verified_at IS NULL, NULL, password_hash),
                      email_verified_at = COALESCE(email_verified_at, NOW()) WHERE id = ?', [$g['sub'], $u['id']]);
            } else {
                tk_q('INSERT INTO users (full_name, email, google_id, email_verified_at) VALUES (?, ?, ?, NOW())',
                    [mb_substr($g['name'] ?? $g['email'], 0, 100), $g['email'], $g['sub']]);
            }
            $u = tk_q('SELECT * FROM users WHERE google_id = ?', [$g['sub']])->fetch();
        }
        if ($u['status'] !== 'active') $this->fail('Tài khoản đang bị khóa.');
        tk_login($u);
        $this->redirect($u['role'] === 'customer' ? '/' : '/admin');
    }
}
