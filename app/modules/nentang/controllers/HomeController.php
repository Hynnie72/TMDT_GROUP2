<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $status = (new HealthModel())->status();
        $isConnected = str_starts_with($status, 'Đã kết nối');
        $this->view('nentang/home', [
            'title'       => 'PawHome – Phụ kiện chó mèo nội thành TP.HCM',
            'status'      => $status,
            'isConnected' => $isConnected,
        ]);
    }

    public function uiKit(): void
    {
        $this->view('nentang/ui_kit', [
            'title'       => 'Mẫu giao diện (UI Kit) – PawHome',
            'breadcrumbs' => [
                ['label' => 'Trang chủ', 'url' => '/'],
                ['label' => 'Mẫu giao diện'],
            ],
        ]);
    }

    public function adminHome(): void
    {
        if (!is_logged_in()) {
            $this->redirect('/dang-nhap');
        }
        $role = current_role();
        if ($role === 'admin') {
            $this->redirect('/admin/nguoi-dung');
        }
        if ($role === 'staff') {
            $this->redirect('/quan-ly/don-hang');
        }
        $this->redirect('/');
    }

    public function uiKitAdmin(): void
    {
        $this->view('nentang/ui_kit_admin', [
            'title' => 'Mẫu giao diện Quản trị – PawHome',
        ], 'layout_admin');
    }
}
