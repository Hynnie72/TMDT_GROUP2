<?php
require dirname(__DIR__) . '/app/core/bootstrap.php';
require __DIR__ . '/importer.php';

// Khóa an toàn: chỉ chạy trên localhost VÀ khi APP_DEBUG=true
$remoteAddr = $_SERVER['REMOTE_ADDR'] ?? '';
$isLocal = in_array($remoteAddr, ['127.0.0.1', '::1'], true);
if (!$isLocal || !config('app.debug', false)) {
    http_response_code(403);
    header('Content-Type: text/html; charset=utf-8');
    exit('<h1>403 – Bị chặn</h1><p>Trang cài đặt DB chỉ hoạt động trên localhost khi <code>APP_DEBUG=true</code>.</p>');
}

$result = null;
$errorMsg = '';

if (is_post()) {
    if (!verify_csrf()) {
        $errorMsg = 'Phiên làm việc đã hết hạn, vui lòng thử lại.';
    } else {
        $fresh = !empty($_POST['fresh']);
        $withSeed = !empty($_POST['with_seed']);
        $result = pawhome_run_sql_import($fresh, $withSeed);
    }
}

$modulesStatus = [];
foreach (PAWHOME_SQL_MODULE_ORDER as $mod) {
    $dbFile = ROOT . "/app/modules/{$mod}/database.sql";
    $seedFile = ROOT . "/app/modules/{$mod}/seed.sql";
    $modulesStatus[] = [
        'name'     => $mod,
        'has_db'   => is_file($dbFile) && trim((string) file_get_contents($dbFile)) !== '',
        'has_seed' => is_file($seedFile) && trim((string) file_get_contents($seedFile)) !== '',
    ];
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cài đặt CSDL – PawHome</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600&family=Nunito:wght@700;800&display=swap" rel="stylesheet">
  <style>body { font-family: 'Be Vietnam Pro', sans-serif; } h1, h2 { font-family: 'Nunito', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#FFFBF5] text-[#292524] py-10 px-4">
  <div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl shadow-sm border border-orange-100 p-6 sm:p-8">
      <div class="flex items-center justify-between gap-4 mb-6">
        <div>
          <span class="inline-block px-3 py-1 rounded-full bg-orange-50 text-orange-600 text-xs font-semibold mb-2">Chỉ dành cho môi trường phát triển (localhost)</span>
          <h1 class="text-2xl font-extrabold">Nhập Cơ Sở Dữ Liệu PawHome</h1>
          <p class="text-sm text-[#57534E] mt-1">Tự động chạy <code>database.sql</code> rồi <code>seed.sql</code> theo đúng thứ tự khóa ngoại.</p>
        </div>
      </div>

      <div class="mb-6">
        <h2 class="text-sm font-bold uppercase tracking-wide text-[#57534E] mb-3">Trạng thái file SQL của 7 mảng</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
          <?php foreach ($modulesStatus as $i => $m): ?>
            <div class="flex items-center justify-between rounded-xl border border-stone-200 px-3 py-2 text-sm">
              <span class="font-medium"><?= $i + 1 ?>. <?= e($m['name']) ?></span>
              <span class="flex gap-1.5 text-xs">
                <span class="px-2 py-0.5 rounded-full <?= $m['has_db'] ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-400' ?>">
                  <?= $m['has_db'] ? 'database.sql' : 'chưa có DB' ?>
                </span>
                <?php if ($m['has_seed']): ?>
                  <span class="px-2 py-0.5 rounded-full bg-teal-50 text-teal-700">seed</span>
                <?php endif ?>
              </span>
            </div>
          <?php endforeach ?>
        </div>
      </div>

      <?php if ($errorMsg): ?>
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm"><?= e($errorMsg) ?></div>
      <?php endif ?>

      <form method="post" class="space-y-4">
        <?= csrf_field() ?>
        <label class="flex items-start gap-3 p-3 rounded-xl bg-orange-50/60 border border-orange-100 cursor-pointer">
          <input type="checkbox" name="with_seed" value="1" checked class="mt-1 h-4 w-4 accent-orange-500">
          <span class="text-sm"><strong>Nạp kèm dữ liệu mẫu</strong> (<code>seed.sql</code> của từng mảng nếu có).</span>
        </label>
        <label class="flex items-start gap-3 p-3 rounded-xl bg-red-50/50 border border-red-100 cursor-pointer">
          <input type="checkbox" name="fresh" value="1" class="mt-1 h-4 w-4 accent-red-500">
          <span class="text-sm"><strong>Xóa sạch bảng cũ và tạo lại từ đầu</strong> (cẩn thận: mất toàn bộ dữ liệu hiện tại trong DB <code><?= e(env('DB_NAME', 'pawhome')) ?></code>).</span>
        </label>
        <div class="flex flex-wrap items-center gap-3 pt-2">
          <button type="submit" class="px-6 py-2.5 rounded-full bg-[#F97316] hover:bg-[#EA580C] text-white font-semibold text-sm transition cursor-pointer">
            Chạy nhập SQL ngay
          </button>
          <a href="<?= e(url('/')) ?>" class="px-5 py-2.5 rounded-full border border-stone-200 hover:bg-stone-50 text-sm font-medium transition">
            Về trang chủ
          </a>
        </div>
      </form>

      <?php if ($result !== null): ?>
        <div class="mt-6 pt-6 border-t border-stone-200">
          <h2 class="text-base font-bold mb-3 <?= $result['ok'] ? 'text-emerald-700' : 'text-red-700' ?>">
            <?= $result['ok'] ? 'Kết quả: Hoàn tất không lỗi' : 'Kết quả: Có ' . count($result['errors']) . ' lỗi' ?>
          </h2>
          <div class="space-y-1.5 font-mono text-xs bg-stone-900 text-stone-100 rounded-2xl p-4 max-h-72 overflow-y-auto">
            <?php foreach ($result['logs'] as $log):
              $color = match ($log['level']) {
                'ok'    => 'text-emerald-300',
                'warn'  => 'text-amber-300',
                'error' => 'text-red-400',
                'skip'  => 'text-stone-400',
                default => 'text-sky-300',
              };
            ?>
              <div class="<?= $color ?>">[<?= e(strtoupper($log['level'])) ?>] <?= e($log['text']) ?></div>
            <?php endforeach ?>
          </div>
        </div>
      <?php endif ?>
    </div>
  </div>
</body>
</html>
