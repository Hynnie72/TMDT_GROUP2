<?php
class QuanTriNguoiDungController extends Controller
{
    public function users(): void
    {
        require_role('admin');
        $q = trim((string) (is_string($_GET['q'] ?? null) ? $_GET['q'] : ''));
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $this->view('taikhoan/admin-nguoi-dung', ['title' => 'Người dùng', 'q' => $q, 'page' => $page,
            'users' => tk_q('SELECT id, full_name, email, phone, role, status FROM users
                WHERE full_name LIKE ? OR email LIKE ? OR phone LIKE ? ORDER BY id DESC LIMIT 20 OFFSET ' . (($page - 1) * 20),
                [$like, $like, $like])->fetchAll(),
        ], 'layout_admin');
    }

    public function save(string $id): void
    {
        require_role('admin');
        $this->requireCsrf();
        $id = (int) $id;
        $role = tk_post('role');
        $status = tk_post('status');
        if ($id === (int) current_user()['id']) {
            flash('error', 'Không thể tự đổi quyền hoặc khóa chính mình.');
        } elseif (in_array($role, ['customer', 'staff', 'admin'], true) && in_array($status, ['active', 'locked'], true)) {
            $changed = tk_q("UPDATE users SET role = ?, status = ? WHERE id = ? AND status <> 'deleted'", [$role, $status, $id])->rowCount();
            if ($changed) log_action('update_user', "role=$role, status=$status", 'user', $id);
            flash('success', 'Đã lưu.');
        }
        $this->redirect('/admin/nguoi-dung');
    }

    public function logs(): void
    {
        require_role('admin');
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $this->view('taikhoan/admin-nhat-ky', ['title' => 'Nhật ký', 'page' => $page,
            'logs' => tk_q('SELECT l.*, u.email FROM audit_logs l LEFT JOIN users u ON u.id = l.user_id
                ORDER BY l.id DESC LIMIT 50 OFFSET ' . (($page - 1) * 50))->fetchAll(),
        ], 'layout_admin');
    }
}
