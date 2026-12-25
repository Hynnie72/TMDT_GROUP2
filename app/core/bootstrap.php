<?php
define('ROOT', dirname(__DIR__, 2));
date_default_timezone_set('Asia/Ho_Chi_Minh');
if (function_exists('mb_internal_encoding')) {
    mb_internal_encoding('UTF-8');
}

require ROOT . '/app/core/helpers.php';
load_env(ROOT . '/.env');
$app_config = require ROOT . '/app/core/config.php';

// Session bảo mật: tự bật cookie_secure khi chạy HTTPS (vd Cloudflare Tunnel)
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
if (!is_cli() && session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure'   => $isHttps,
    ]);
}

// Xử lý lỗi toàn cục: ghi log đầy đủ, không lộ chi tiết kỹ thuật khi APP_DEBUG=false
set_exception_handler(function (Throwable $ex): void {
    error_log('[PawHome] ' . $ex::class . ': ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
    $debug = (bool) config('app.debug', false);

    if (is_cli()) {
        fwrite(STDERR, 'Lỗi: ' . ($debug ? $ex->getMessage() : 'Đã xảy ra lỗi hệ thống.') . PHP_EOL);
        exit(1);
    }

    http_response_code(500);
    if (is_ajax()) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'ok'      => false,
            'message' => $debug ? $ex->getMessage() : 'Hệ thống đang bận, vui lòng thử lại sau.',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return;
    }

    header('Content-Type: text/html; charset=utf-8');
    if ($debug) {
        echo '<div style="font-family:sans-serif;max-width:860px;margin:32px auto;padding:20px;border:1px solid #fecaca;background:#fef2f2;border-radius:12px;">';
        echo '<h2 style="color:#b91c1c;margin:0 0 8px">Lỗi hệ thống (APP_DEBUG=true)</h2>';
        echo '<p><strong>' . e($ex::class) . ':</strong> ' . e($ex->getMessage()) . '</p>';
        echo '<p style="color:#555;font-size:13px;">' . e($ex->getFile()) . ' (dòng ' . (int) $ex->getLine() . ')</p>';
        echo '<pre style="overflow:auto;background:#fff;padding:12px;border-radius:8px;font-size:12px;">' . e($ex->getTraceAsString()) . '</pre>';
        echo '</div>';
        return;
    }

    echo '<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Lỗi hệ thống</title></head>';
    echo '<body style="font-family:sans-serif;text-align:center;padding:60px 20px;">';
    echo '<h1>Có chút trục trặc nhỏ</h1><p>Hệ thống đang bận hoặc gặp sự cố tạm thời. Vui lòng thử lại sau.</p>';
    echo '<p><a href="' . e(url('/')) . '">Về trang chủ</a></p></body></html>';
});

require ROOT . '/app/core/Database.php';
require ROOT . '/app/core/Router.php';
require ROOT . '/app/core/Controller.php';

// Autoload classes from app/modules/*/{controllers,models}
spl_autoload_register(function (string $class): void {
    foreach (glob(ROOT . "/app/modules/*/{controllers,models}/$class.php", GLOB_BRACE) ?: [] as $file) {
        require $file;
        return;
    }
});

$router = new Router();
// Tách menu theo khu vực để menu nhân viên/admin không đổ lẫn ra thanh khách hàng
$menus = [
    'header' => [],
    'footer' => [],
    'staff'  => [],
    'admin'  => [],
    'all'    => [],
];
foreach (glob(ROOT . '/app/modules/*', GLOB_ONLYDIR) ?: [] as $dir) {
    if (is_file("$dir/functions.php")) require "$dir/functions.php";
    if (is_file("$dir/routes.php")) require "$dir/routes.php";
    if (is_file("$dir/menu.php")) {
        $items = require "$dir/menu.php";
        if (is_array($items)) {
            foreach ($items as $item) {
                if (!is_array($item)) continue;
                $group = $item['group'] ?? 'header';
                if (!isset($menus[$group])) {
                    $menus[$group] = [];
                }
                $menus[$group][] = $item;
                $menus['all'][] = $item;
            }
        }
    }
}
// Lower 'order' shows first (default 100)
foreach ($menus as &$list) {
    usort($list, fn($a, $b) => ($a['order'] ?? 100) <=> ($b['order'] ?? 100));
}
unset($list);
// Tương thích ngược: $menu chỉ chứa các mục 'header' (khách hàng)
$menu = $menus['header'];
