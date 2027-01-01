<?php
class SubscriptionController extends Controller
{
    private function userId(): int
    {
        if (!is_logged_in()) {
            flash('error', 'Vui lòng đăng nhập để sử dụng chức năng này.');
            $this->redirect('/dang-nhap');
        }
        return (int) current_user()['id'];
    }

    public function index(): void
    {
        $userId = is_logged_in() ? (int) current_user()['id'] : null;
        $model = new SubscriptionModel();
        $this->view('dinhky/subscriptions', [
            'title' => 'Gói giao định kỳ',
            'variants' => $model->eligibleVariants(),
            'addresses' => $userId ? $model->addresses($userId) : [],
            'subscriptions' => $userId ? $model->forUser($userId) : [],
            'userId' => $userId,
        ]);
    }

    public function store(): void
    {
        $userId = $this->userId();
        $this->requireCsrf();
        try {
            (new SubscriptionModel())->create(
                $userId,
                (int) ($_POST['variant_id'] ?? 0),
                (int) ($_POST['quantity'] ?? 0),
                (int) ($_POST['interval_weeks'] ?? 0),
                (int) ($_POST['address_id'] ?? 0),
                (string) ($_POST['payment_method'] ?? '')
            );
            flash('success', 'Đã đăng ký gói giao định kỳ.');
        } catch (DomainException $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/goi-dinh-ky');
    }

    public function update(string $id): void
    {
        $userId = $this->userId();
        $this->requireCsrf();
        try {
            (new SubscriptionModel())->updateSettings(
                $userId,
                (int) $id,
                (string) ($_POST['status'] ?? ''),
                (int) ($_POST['address_id'] ?? 0),
                (string) ($_POST['payment_method'] ?? ''),
                (int) ($_POST['interval_weeks'] ?? 0)
            );
            flash('success', 'Đã cập nhật gói định kỳ.');
        } catch (DomainException $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/goi-dinh-ky');
    }

    public function skipNextCycle(string $id): void
    {
        $userId = $this->userId();
        $this->requireCsrf();
        try {
            (new SubscriptionModel())->skipNextCycle(
                $userId,
                (int) $id,
                (string) ($_POST['expected_next_order_at'] ?? '')
            );
            flash('success', 'Đã bỏ kỳ giao kế tiếp.');
        } catch (DomainException $e) {
            flash('error', $e->getMessage());
        }
        $this->redirect('/goi-dinh-ky');
    }
}
