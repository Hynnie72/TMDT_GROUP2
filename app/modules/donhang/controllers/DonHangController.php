<?php
class DonHangController extends Controller
{
    private function staff(): ?int { require_role('staff', 'admin'); return current_user()['id'] ?? null; }
    private function customer(): int {
        if (!is_logged_in()) { flash('error', 'Vui lòng đăng nhập.'); $this->redirect('/dang-nhap'); }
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

    public function manage(): void {
        $this->staff(); $s = (string) ($_GET['status'] ?? ''); $k = trim((string) ($_GET['q'] ?? ''));
        $where = '1'; $p = [];
        if ($s !== '') { $where .= ' AND o.order_status=?'; $p[] = $s; }
        if ($k !== '') { $esc = addcslashes($k, '\\%_'); $where .= " AND (o.order_code LIKE ? ESCAPE '\\\\' OR o.recipient_phone LIKE ? ESCAPE '\\\\' OR o.recipient_name LIKE ? ESCAPE '\\\\')"; array_push($p, "%$esc%", "%$esc%", "%$esc%"); }
        $this->orders('staff', (new DonHang())->list($where, $p), 'layout_admin');
    }
    public function status(): void { $this->staff(); $this->run(fn() => (new DonHang())->changeStatus((int) $_POST['id'], (string) $_POST['to'], (string) ($_POST['reason'] ?? '')), 'Đã cập nhật đơn.', '/quan-ly/don-hang'); }
    public function slip(): void {
        $this->staff();
        $o = (new DonHang())->list('o.id=?', [(int) ($_GET['id'] ?? 0)])[0] ?? null;
        if (!$o || in_array($o['order_status'], ['pending', 'cancelled'], true)) {
            flash('error', 'Chỉ in được phiếu cho đơn đã xác nhận.'); $this->redirect('/quan-ly/don-hang');
        }
        $this->view('donhang/slip', ['o' => $o], '');
    }
    public function history(): void { $this->orders('mine', (new DonHang())->list('o.user_id=?', [$this->customer()])); }
    public function lookup(): void {
        $found = [];
        if (is_post()) { $this->requireCsrf();
            // Giới hạn 5 lần tra cứu trong 10 phút cho mỗi IP
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            if (donhang_query('SELECT COUNT(*) FROM lookup_attempts WHERE ip=? AND created_at > NOW() - INTERVAL 10 MINUTE', [$ip])->fetchColumn() >= 5) {
                flash('error', 'Bạn tra cứu quá nhiều lần, hãy thử lại sau 10 phút.'); $this->redirect('/tra-cuu-don');
            }
            donhang_query('INSERT INTO lookup_attempts (ip) VALUES (?)', [$ip]);
            $found = (new DonHang())->list('o.order_code=? AND o.recipient_phone=?', [trim($_POST['code'] ?? ''), trim($_POST['phone'] ?? '')]); }
        $this->orders('lookup', $found);
    }
    public function reorder(): void {
        $uid = $this->customer();
        $this->run(function () use ($uid) {
            $m = new DonHang(); $o = $m->list('o.id=? AND o.user_id=?', [(int) $_POST['id'], $uid]);
            if (!$o) throw new DomainException('Không tìm thấy đơn.');
            $left = [];
            foreach ($m->variants() as $v) $left[$v['id']] = (int) $v['on_hand'] - (int) $v['held'];
            $added = 0; $short = false;
            foreach ($o[0]['items'] as $i) {
                $q = min((int) $i['quantity'], max(0, $left[$i['variant_id']] ?? 0));
                if ($q < (int) $i['quantity']) $short = true;
                if ($q > 0) { add_to_cart((int) $i['variant_id'], $q); $added++; }
            }
            if (!$added) throw new DomainException('Các sản phẩm trong đơn đã hết hàng.');
            if ($short) flash('error', 'Một số sản phẩm không còn đủ số lượng.');
        }, 'Đã thêm sản phẩm còn hàng vào giỏ.', '/gio-hang');
    }
    public function stock(): void { $this->staff(); $this->view('donhang/stock', ['mode' => 'stock', 'variants' => (new DonHang())->variants(), 'title' => 'Kho'], 'layout_admin'); }
    public function receive(): void { $by = $this->staff();
        $this->run(fn() => (new DonHang())->receive((int) $_POST['variant_id'], (int) $_POST['qty'], (int) ($_POST['cost'] ?? 0), (string) ($_POST['supplier'] ?? ''), $by, (string) ($_POST['type'] ?? 'receipt'), (string) ($_POST['note'] ?? '')), 'Đã nhập kho.', '/quan-ly/kho'); }
    public function createForm(): void { $this->staff(); $this->view('donhang/stock', ['mode' => 'create', 'variants' => (new DonHang())->variants(), 'title' => 'Tạo đơn hộ'], 'layout_admin'); }
    public function store(): void { $by = $this->staff(); $this->run(fn() => (new DonHang())->createForCustomer($_POST, $by), 'Đã tạo đơn.', '/quan-ly/don-hang'); }
}
