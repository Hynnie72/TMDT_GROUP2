<?php
class TaiKhoanController extends Controller
{
    private function show(string $view, array $data = []): void
    {
        $data += ['error' => '', 'success' => '', 'link' => ''];
        $data += ['title' => ['dang-nhap' => 'Đăng nhập', 'dang-ky' => 'Đăng ký', 'quen-mat-khau' => 'Quên mật khẩu',
            'dat-lai-mat-khau' => 'Đặt lại mật khẩu', 'tai-khoan' => 'Tài khoản'][$view]];
        $this->view('taikhoan/' . $view, $data);
    }

    private function csrfOk(): bool { $this->requireCsrf(); return true; }

    public function dangNhap(): void
    {
        $error = '';
        $email = trim(tk_post('email'));
        if (tk_is_post() && $this->csrfOk() && ($_SESSION['fails'] ?? 0) >= 3 && !tk_captcha_ok()) {
            $error = 'Captcha chưa đúng.';
        } elseif (tk_is_post() && $this->csrfOk()) {
            $u = tk_q('SELECT *, locked_until > NOW() AS is_locked FROM users WHERE email = ?', [$email])->fetch();
            $ok = $u && password_verify(tk_post('password'), (string) $u['password_hash']);
            if ($u && $u['is_locked']) {
                $error = 'Bạn đã nhập sai 5 lần. Hãy thử lại sau 15 phút.';
            } elseif (!$ok || $u['status'] !== 'active') {
                if ($u) tk_q('UPDATE users SET
                    locked_until = IF(failed_logins >= 4, NOW() + INTERVAL 15 MINUTE, NULL),
                    failed_logins = IF(failed_logins >= 4, 0, failed_logins + 1) WHERE id = ?', [$u['id']]);
                $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
                $error = 'Email hoặc mật khẩu không đúng.';
            } elseif (!$u['email_verified_at']) {
                $error = 'Bạn chưa xác minh email.';
            } else {
                tk_q('UPDATE users SET failed_logins = 0, locked_until = NULL WHERE id = ?', [$u['id']]);
                unset($_SESSION['fails']);
                tk_login($u);
                tk_redirect($u['role'] === 'customer' ? '/' : '/admin');
            }
        }
        $this->show('dang-nhap', compact('error', 'email'));
    }

    public function dangKy(): void
    {
        $error = $success = $link = '';
        $name = trim(tk_post('full_name'));
        $email = trim(tk_post('email'));
        $phone = trim(tk_post('phone'));
        $pass = tk_post('password');
        if (tk_is_post() && $this->csrfOk()) {
            if (!tk_captcha_ok()) $error = 'Captcha chưa đúng.';
            elseif ($name === '' || mb_strlen($name) > 100) $error = 'Hãy nhập họ tên.';
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $error = 'Email không hợp lệ.';
            elseif (!preg_match('/^0\d{9}$/', $phone)) $error = 'Số điện thoại gồm 10 số, bắt đầu bằng 0.';
            elseif (strlen($pass) < 8 || strlen($pass) > 72) $error = 'Mật khẩu từ 8 đến 72 ký tự.';
            elseif ($pass !== tk_post('confirm')) $error = 'Hai mật khẩu không giống nhau.';
            elseif (tk_post('terms') === '') $error = 'Bạn cần đồng ý với điều khoản.';
            elseif (tk_q('SELECT 1 FROM users WHERE email = ?', [$email])->fetch()) $error = 'Email này đã được đăng ký.';
            else {
                tk_q('INSERT INTO users (full_name, email, phone, password_hash, terms_accepted_at)
                      VALUES (?, ?, ?, ?, NOW())', [$name, $email, $phone, password_hash($pass, PASSWORD_DEFAULT)]);
                $link = tk_token((int) tk_db()->lastInsertId(), 'verify_email', 1440, '/xac-minh-email');
                $success = 'Đăng ký thành công. Hãy xác minh email.';
            }
        }
        $this->show('dang-ky', compact('error', 'success', 'link', 'name', 'email', 'phone'));
    }

    public function xacMinhEmail(): void
    {
        if ($t = tk_find_token('verify_email')) {
            tk_q('UPDATE users SET email_verified_at = NOW() WHERE id = ?', [$t['user_id']]);
            tk_q('UPDATE user_tokens SET used_at = NOW() WHERE id = ?', [$t['id']]);
            $this->show('dang-nhap', ['success' => 'Email đã được xác minh.', 'email' => '']);
        } else {
            $this->show('dang-nhap', ['error' => 'Link xác minh không đúng hoặc đã hết hạn.', 'email' => '']);
        }
    }

    public function quenMatKhau(): void
    {
        $success = $link = '';
        $error = '';
        if (tk_is_post() && $this->csrfOk() && !tk_captcha_ok()) {
            $error = 'Captcha chưa đúng.';
        } elseif (tk_is_post() && $this->csrfOk()) {
            $u = tk_q("SELECT id FROM users WHERE email = ? AND status = 'active'", [trim(tk_post('email'))])->fetch();
            if ($u) $link = tk_token((int) $u['id'], 'reset_password', 30, '/dat-lai-mat-khau');
            $success = 'Nếu email tồn tại, link đặt lại mật khẩu đã được tạo.';
        }
        $this->show('quen-mat-khau', compact('error', 'success', 'link'));
    }

    public function datLaiMatKhau(): void
    {
        $error = $success = '';
        $t = tk_find_token('reset_password');
        $token = (string) ($_GET['token'] ?? tk_post('token'));
        if (!$t) $error = 'Link không đúng, đã dùng hoặc đã hết hạn.';
        elseif (tk_is_post() && $this->csrfOk()) {
            $pass = tk_post('password');
            if (strlen($pass) < 8 || strlen($pass) > 72) $error = 'Mật khẩu từ 8 đến 72 ký tự.';
            elseif ($pass !== tk_post('confirm')) $error = 'Hai mật khẩu không giống nhau.';
            else {
                tk_q('UPDATE users SET password_hash = ?, failed_logins = 0, locked_until = NULL WHERE id = ?',
                     [password_hash($pass, PASSWORD_DEFAULT), $t['user_id']]);
                tk_q("UPDATE user_tokens SET used_at = NOW()
                      WHERE user_id = ? AND type = 'reset_password' AND used_at IS NULL", [$t['user_id']]);
                $success = 'Đã đổi mật khẩu. Bạn có thể đăng nhập.';
            }
        }
        $valid = (bool) $t;
        $this->show('dat-lai-mat-khau', compact('error', 'success', 'token', 'valid'));
    }

    public function dangXuat(): void
    {
        $_SESSION = [];
        session_destroy();
        tk_redirect('/dang-nhap');
    }
}
