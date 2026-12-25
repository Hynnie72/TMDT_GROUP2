<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('File này chỉ chạy bằng dòng lệnh (CLI). Dùng database/install.php để chạy trên trình duyệt.');
}

require dirname(__DIR__) . '/app/core/bootstrap.php';
require __DIR__ . '/importer.php';

$args = array_slice($argv ?? [], 1);
$fresh = in_array('--fresh', $args, true);
$withSeed = !in_array('--no-seed', $args, true);

echo "=== PawHome – Nhập cơ sở dữ liệu ===\n";
if ($fresh) {
    echo "Chế độ: FRESH (xóa toàn bộ bảng cũ trước khi tạo lại)\n";
}
echo $withSeed ? "Nạp dữ liệu mẫu (seed.sql): CÓ\n\n" : "Nạp dữ liệu mẫu (seed.sql): KHÔNG\n\n";

$result = pawhome_run_sql_import($fresh, $withSeed);

foreach ($result['logs'] as $log) {
    $prefix = match ($log['level']) {
        'ok'    => '[OK]   ',
        'skip'  => '[SKIP] ',
        'warn'  => '[WARN] ',
        'error' => '[ERR]  ',
        default => '[INFO] ',
    };
    echo $prefix . $log['text'] . PHP_EOL;
}

echo PHP_EOL;
if ($result['ok']) {
    echo "Hoàn tất không có lỗi!\n";
    exit(0);
}
echo "Có " . count($result['errors']) . " lỗi xảy ra. Vui lòng kiểm tra thông báo phía trên.\n";
exit(1);
