<?php
class ReferralController extends Controller
{
    public function index(): void
    {
        if (!is_logged_in()) {
            flash('error', 'Vui lòng đăng nhập để sử dụng ưu đãi giới thiệu.');
            $this->redirect('/dang-nhap');
        }

        $userId = (int) current_user()['id'];
        $model = new ReferralModel();
        $this->view('dinhky/referrals', [
            'title' => 'Giới thiệu bạn bè',
            'dashboard' => $model->dashboard($userId),
            'addresses' => $model->addresses($userId),
        ]);
    }

    public function redeem(): void
    {
        if (!is_logged_in()) {
            flash('error', 'Vui lòng đăng nhập để sử dụng ưu đãi giới thiệu.');
            $this->redirect('/dang-nhap');
        }
        $this->requireCsrf();
        try {
            (new ReferralModel())->redeem(
                (int) current_user()['id'],
                (string) ($_POST['code'] ?? ''),
                (int) ($_POST['address_id'] ?? 0)
            );
            flash('success', 'Đã ghi nhận mã giới thiệu. Điểm thưởng được cộng sau khi đơn đầu tiên hoàn tất.');
        } catch (DomainException $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/gioi-thieu');
    }
}
