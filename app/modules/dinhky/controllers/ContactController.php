<?php
class ContactController extends Controller
{
    public function index(): void
    {
        $user = current_user();
        $profile = null;
        if ($user) {
            $stmt = Database::get()->prepare('SELECT full_name, email, phone FROM users WHERE id = ?');
            $stmt->execute([(int) $user['id']]);
            $profile = $stmt->fetch() ?: null;
        }
        $this->view('dinhky/contact', [
            'title' => 'Liên hệ cửa hàng',
            'profile' => $profile,
        ]);
    }

    public function store(): void
    {
        $this->requireCsrf();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));
        if ($name === '' || mb_strlen($name) > 150
            || ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254))
            || ($phone !== '' && mb_strlen($phone) > 30)
            || $subject === '' || mb_strlen($subject) > 200
            || $message === '' || mb_strlen($message) > 10000) {
            set_old($_POST);
            flash('error', 'Vui lòng kiểm tra lại thông tin liên hệ.');
            $this->redirect('/lien-he');
        }

        $user = current_user();
        (new ContactModel())->create(
            $user ? (int) $user['id'] : null,
            $name,
            $email !== '' ? $email : null,
            $phone !== '' ? $phone : null,
            $subject,
            $message
        );
        flash('success', 'Đã gửi lời nhắn. PawHome sẽ liên hệ với bạn sớm.');
        $this->redirect('/lien-he');
    }

    public function adminIndex(): void
    {
        require_role('staff', 'admin');
        $this->view('dinhky/admin-contacts', [
            'title' => 'Tin nhắn liên hệ',
            'messages' => (new ContactModel())->all(),
        ], 'layout_admin');
    }

    public function update(string $id): void
    {
        require_role('staff', 'admin');
        $this->requireCsrf();
        try {
            (new ContactModel())->update(
                (int) $id,
                (string) ($_POST['status'] ?? ''),
                (string) ($_POST['staff_note'] ?? ''),
                (int) current_user()['id']
            );
            flash('success', 'Đã cập nhật tin nhắn.');
        } catch (DomainException $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/admin/lien-he');
    }
}
