<?php
class Controller
{
    // view('404') -> app/views/404.php
    // view('nentang/home') -> app/modules/nentang/views/home.php
    // Truyền $__layout = '' để render partial (không bọc layout, tiện cho Fetch API/PDF)
    public function view(string $__name, array $__data = [], string $__layout = 'layout'): void
    {
        global $menu, $menus;
        [$__module, $__view] = array_pad(explode('/', $__name, 2), 2, null);
        $__file = $__view
            ? ROOT . "/app/modules/$__module/views/$__view.php"
            : ROOT . "/app/views/$__module.php";

        if (!is_file($__file)) {
            throw new RuntimeException("Không tìm thấy view: $__name");
        }

        $title = $__data['title'] ?? config('app.name', 'PawHome');
        $meta_description = $__data['meta_description'] ?? config('store.tagline', '');
        $og_image = $__data['og_image'] ?? '';
        $breadcrumbs = $__data['breadcrumbs'] ?? [];
        $section_nav = $__data['section_nav'] ?? [];
        $head_extra = $__data['head_extra'] ?? '';
        $scripts_extra = $__data['scripts_extra'] ?? '';

        extract($__data, EXTR_SKIP);
        ob_start();
        require $__file;
        $content = ob_get_clean();

        if ($__layout === '') {
            echo $content;
            return;
        }

        $__layoutFile = ROOT . "/app/views/$__layout.php";
        if (!is_file($__layoutFile)) {
            throw new RuntimeException("Không tìm thấy layout: $__layout");
        }
        $flashes = get_flashes();
        require $__layoutFile;

        if (!is_post()) {
            clear_old();
        }
    }

    public function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function back(string $fallback = '/'): never
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $host = $_SERVER['HTTP_HOST'] ?? '';
        if ($referer !== '' && $host !== '' && parse_url($referer, PHP_URL_HOST) === explode(':', $host)[0]) {
            header('Location: ' . $referer);
            exit;
        }
        $this->redirect($fallback);
    }

    protected function requireCsrf(): void
    {
        if (verify_csrf()) return;
        if (is_ajax()) {
            $this->json(['ok' => false, 'message' => 'Phiên làm việc đã hết hạn, vui lòng tải lại trang.'], 419);
        }
        flash('error', 'Phiên làm việc đã hết hạn, vui lòng thử lại.');
        $this->back();
    }
}
