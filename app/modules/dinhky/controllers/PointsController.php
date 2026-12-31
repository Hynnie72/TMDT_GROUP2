<?php
class PointsController extends Controller
{
    private function userId(): int
    {
        if (!is_logged_in()) {
            flash('error', 'Vui lòng đăng nhập để xem điểm thưởng.');
            $this->redirect('/dang-nhap');
        }
        return (int) current_user()['id'];
    }

    public function index(): void
    {
        $userId = $this->userId();
        $model = new PointsModel();
        $this->view('dinhky/points', [
            'title' => 'Điểm thưởng của tôi',
            'balance' => $model->balance($userId),
            'transactions' => $model->history($userId),
            'admin' => false,
        ]);
    }

    public function admin(): void
    {
        require_role('admin');
        $this->view('dinhky/points', [
            'title' => 'Quản lý điểm thưởng',
            'balance' => null,
            'transactions' => [],
            'users' => (new PointsModel())->activeUsers(),
            'admin' => true,
            'adjustmentKey' => 'admin:' . bin2hex(random_bytes(16)),
        ], 'layout_admin');
    }

    public function adjust(): void
    {
        require_role('admin');
        $this->requireCsrf();
        try {
            (new PointsModel())->adjust(
                (int) ($_POST['user_id'] ?? 0),
                (int) ($_POST['points_delta'] ?? 0),
                (string) ($_POST['reason'] ?? ''),
                (int) current_user()['id'],
                (string) ($_POST['idempotency_key'] ?? '')
            );
            flash('success', 'Đã ghi nhận điều chỉnh điểm.');
        } catch (DomainException $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/admin/diem-thuong');
    }
}
