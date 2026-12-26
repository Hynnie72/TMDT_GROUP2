<?php
class DonHangController extends Controller
{
    private function staff(): ?int { require_role('staff', 'admin'); return current_user()['id'] ?? null; }
    private function customer(): int {
        if (!is_logged_in()) { flash('error', 'Vui lòng đăng nhập.'); $this->redirect('/'); }
        return (int) current_user()['id'];
    }
    private function run(callable $fn, string $ok, string $to): never {
        $this->requireCsrf();
        try { $fn(); flash('success', $ok); }
        catch (DomainException $e) { flash('error', $e->getMessage()); }
        $this->redirect($to);
    }
    private function orders(string $mode, array $orders, string $layout = 'layout'): void {
        $this->view('donhang/orders', compact('mode', 'orders') + ['title' => 'Đơn hàng'], $layout);
    }

    public function manage(): void { $this->staff(); $s = $_GET['status'] ?? '';
        $this->orders('staff', (new DonHang())->list(...($s ? ['o.order_status=?', [$s]] : [])), 'layout_admin'); }
    public function status(): void { $this->staff(); $this->run(fn() => (new DonHang())->changeStatus((int) $_POST['id'], (string) $_POST['to']), 'Đã cập nhật đơn.', '/quan-ly/don-hang'); }
    public function history(): void { $this->orders('mine', (new DonHang())->list('o.user_id=?', [$this->customer()])); }
    public function lookup(): void {
        $found = [];
        if (is_post()) { $this->requireCsrf();
            $found = (new DonHang())->list('o.order_code=? AND o.recipient_phone=?', [trim($_POST['code'] ?? ''), trim($_POST['phone'] ?? '')]); }
        $this->orders('lookup', $found);
    }
    public function reorder(): void {
        $uid = $this->customer();
        $this->run(function () use ($uid) {
            $m = new DonHang(); $o = $m->list('o.id=? AND o.user_id=?', [(int) $_POST['id'], $uid]);
            if (!$o) throw new DomainException('Không tìm thấy đơn.');
            foreach ($o[0]['items'] as $i) add_to_cart((int) $i['variant_id'], (int) $i['quantity']);
        }, 'Đã thêm vào giỏ.', '/gio-hang');
    }
    public function stock(): void { $this->staff(); $this->view('donhang/stock', ['mode' => 'stock', 'variants' => (new DonHang())->variants(), 'title' => 'Kho'], 'layout_admin'); }
    public function receive(): void { $by = $this->staff();
        $this->run(fn() => (new DonHang())->receive((int) $_POST['variant_id'], (int) $_POST['qty'], (int) $_POST['cost'], (string) $_POST['supplier'], $by), 'Đã nhập kho.', '/quan-ly/kho'); }
    public function createForm(): void { $this->staff(); $this->view('donhang/stock', ['mode' => 'create', 'variants' => (new DonHang())->variants(), 'title' => 'Tạo đơn hộ'], 'layout_admin'); }
    public function store(): void { $by = $this->staff(); $this->run(fn() => (new DonHang())->createForCustomer($_POST, $by), 'Đã tạo đơn.', '/quan-ly/don-hang'); }
}
