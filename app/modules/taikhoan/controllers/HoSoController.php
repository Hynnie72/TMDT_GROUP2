<?php
// Tài khoản của tôi: thông tin, mật khẩu, địa chỉ, thú cưng
class HoSoController extends Controller
{
    private function uid(): int
    {
        require_role();
        if (is_post()) $this->requireCsrf();
        return (int) current_user()['id'];
    }

    private function done(bool $ok, string $message): never
    {
        flash($ok ? 'success' : 'error', $message);
        $this->redirect('/tai-khoan');
    }

    public function index(): void
    {
        $id = $this->uid();
        $this->view('taikhoan/tai-khoan', [
            'title' => 'Tài khoản',
            'me' => tk_q('SELECT full_name, email, phone, password_hash FROM users WHERE id = ?', [$id])->fetch(),
            'wards' => tk_q('SELECT id, name FROM delivery_wards WHERE is_active = 1 ORDER BY name')->fetchAll(),
            'addresses' => tk_q('SELECT a.*, w.name AS ward FROM addresses a JOIN delivery_wards w ON w.id = a.ward_id
                                 WHERE a.user_id = ? ORDER BY a.is_default DESC, a.id', [$id])->fetchAll(),
            'pets' => tk_q('SELECT * FROM pets WHERE user_id = ? ORDER BY id', [$id])->fetchAll(),
        ]);
    }

    public function update(): void
    {
        $id = $this->uid();
        $name = trim(tk_post('full_name'));
        $phone = trim(tk_post('phone'));
        if ($name === '' || mb_strlen($name) > 100 || !preg_match('/^0\d{9}$/', $phone)) {
            $this->done(false, 'Hãy nhập họ tên và số điện thoại 10 số.');
        }
        tk_q('UPDATE users SET full_name = ?, phone = ? WHERE id = ?', [$name, $phone, $id]);
        $this->done(true, 'Đã lưu thông tin.');
    }

    public function password(): void
    {
        $id = $this->uid();
        $hash = (string) tk_q('SELECT password_hash FROM users WHERE id = ?', [$id])->fetchColumn();
        $new = tk_post('password');
        if ($hash !== '' && !password_verify(tk_post('old'), $hash)) $this->done(false, 'Mật khẩu cũ không đúng.');
        if (strlen($new) < 8 || strlen($new) > 72 || $new !== tk_post('confirm')) {
            $this->done(false, 'Mật khẩu mới cần 8 đến 72 ký tự và nhập lại giống nhau.');
        }
        $newHash = password_hash($new, PASSWORD_DEFAULT);
        tk_q('UPDATE users SET password_hash = ? WHERE id = ?', [$newHash, $id]);
        $_SESSION['user']['stamp'] = tk_stamp($newHash);
        log_action('change_password', '', 'user', $id);
        $this->done(true, 'Đã đổi mật khẩu.');
    }

    public function saveAddress(): void
    {
        $uid = $this->uid();
        $id = (int) tk_post('id');
        $name = trim(tk_post('receiver_name'));
        $phone = trim(tk_post('phone'));
        $street = trim(tk_post('street_address'));
        $ward = (int) tk_post('ward_id');
        if ($name === '' || mb_strlen($name) > 100 || $street === '' || mb_strlen($street) > 255
            || !preg_match('/^0\d{9}$/', $phone)
            || !tk_q('SELECT 1 FROM delivery_wards WHERE id = ? AND is_active = 1', [$ward])->fetch()) {
            $this->done(false, 'Địa chỉ chưa hợp lệ.');
        }
        $default = tk_post('is_default') === '1' ? 1 : 0;
        $db = tk_db();
        $db->beginTransaction();
        if ($default) tk_q('UPDATE addresses SET is_default = 0 WHERE user_id = ?', [$uid]);
        if ($id) {
            tk_q('UPDATE addresses SET receiver_name = ?, phone = ?, ward_id = ?, street_address = ?, is_default = ?
                  WHERE id = ? AND user_id = ?', [$name, $phone, $ward, $street, $default, $id, $uid]);
        } else {
            tk_q('INSERT INTO addresses (user_id, receiver_name, phone, ward_id, street_address, is_default)
                  VALUES (?, ?, ?, ?, ?, ?)', [$uid, $name, $phone, $ward, $street, $default]);
        }
        $db->commit();
        $this->done(true, 'Đã lưu địa chỉ.');
    }

    public function savePet(): void
    {
        $uid = $this->uid();
        $id = (int) tk_post('id');
        $name = trim(tk_post('name'));
        $species = tk_post('species');
        $weight = (float) tk_post('weight_kg');
        $birth = tk_post('birth_date') ?: null;
        $date = $birth ? DateTime::createFromFormat('!Y-m-d', $birth) : null;
        if ($name === '' || mb_strlen($name) > 50 || !in_array($species, ['dog', 'cat'], true)
            || $weight <= 0 || $weight > 150
            || ($birth && (!$date || $date->format('Y-m-d') !== $birth || $date > new DateTime()))) {
            $this->done(false, 'Thông tin thú cưng chưa hợp lệ.');
        }
        if ($id) {
            tk_q('UPDATE pets SET name = ?, species = ?, birth_date = ?, weight_kg = ? WHERE id = ? AND user_id = ?',
                [$name, $species, $birth, $weight, $id, $uid]);
        } else {
            $petCount = (int) tk_q('SELECT COUNT(*) FROM pets WHERE user_id = ?', [$uid])->fetchColumn();
            if ($petCount >= 5) {
                $this->done(false, 'Mỗi tài khoản chỉ lưu tối đa 5 hồ sơ thú cưng.');
            }
            tk_q('INSERT INTO pets (user_id, name, species, birth_date, weight_kg) VALUES (?, ?, ?, ?, ?)',
                [$uid, $name, $species, $birth, $weight]);
        }
        $this->done(true, 'Đã lưu thú cưng.');
    }

    public function deleteAddress(string $id): void
    {
        tk_q('DELETE FROM addresses WHERE id = ? AND user_id = ?', [(int) $id, $this->uid()]);
        $this->done(true, 'Đã xóa địa chỉ.');
    }

    public function deletePet(string $id): void
    {
        tk_q('DELETE FROM pets WHERE id = ? AND user_id = ?', [(int) $id, $this->uid()]);
        $this->done(true, 'Đã xóa thú cưng.');
    }
}
