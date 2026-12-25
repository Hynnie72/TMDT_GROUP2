<?php
$appName = config('app.name', 'PawHome');
$currentUser = function_exists('current_user') ? current_user() : null;
$role = function_exists('current_role') ? current_role() : null;
$staffMenu = $menus['staff'] ?? [];
$adminMenu = $menus['admin'] ?? [];
$roleLabel = match ($role) {
    'admin' => 'Quản trị viên',
    'staff' => 'Nhân viên',
    default => 'Khu vực quản trị',
};
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($title ?? 'Quản trị – ' . $appName) ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= e(asset('images/logo-icon.svg')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            paw: {
              orange: '#F97316',
              'orange-dark': '#EA580C',
              'orange-soft': '#FFF7ED',
              mint: '#14B8A6',
              'mint-dark': '#0D9488',
              'mint-soft': '#F0FDFA',
              cream: '#FFFBF5',
              ink: '#292524',
              muted: '#57534E',
            }
          },
          fontFamily: {
            display: ['Nunito', 'Be Vietnam Pro', 'sans-serif'],
            sans: ['Be Vietnam Pro', 'system-ui', 'sans-serif'],
          }
        }
      }
    };
  </script>
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <?= $head_extra ?? '' ?>
</head>
<body class="min-h-screen bg-[#F8F5F0] text-paw-ink antialiased" x-data="{ sidebarOpen: false }">
  <div class="min-h-screen flex">
    <!-- Overlay mobile -->
    <div
      x-show="sidebarOpen"
      x-cloak
      @click="sidebarOpen = false"
      class="fixed inset-0 z-40 bg-stone-900/40 lg:hidden"
    ></div>

    <!-- Sidebar quản trị (tự nạp $menus['staff'] & $menus['admin']) -->
    <aside
      :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
      class="fixed lg:sticky top-0 left-0 z-50 w-64 h-screen bg-white border-r border-orange-100 flex flex-col transition-transform duration-200 ease-out shrink-0"
    >
      <div class="h-16 px-5 border-b border-orange-100 flex items-center justify-between">
        <a href="<?= e(url('/admin')) ?>" class="inline-flex items-center gap-2.5">
          <img src="<?= e(asset('images/logo-icon.svg')) ?>" alt="PawHome" class="w-8 h-8 rounded-xl">
          <div class="leading-tight">
            <span class="font-display font-black text-lg block">
              <span class="text-paw-ink">Paw</span><span class="text-paw-orange">Home</span>
            </span>
            <span class="text-[10px] font-semibold uppercase tracking-wider text-paw-mint-dark">Quản trị</span>
          </div>
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden w-8 h-8 rounded-full hover:bg-stone-100 inline-flex items-center justify-center" aria-label="Đóng thanh bên">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>

      <nav class="flex-1 overflow-y-auto p-3 space-y-5">
        <div>
          <a
            href="<?= e(url('/admin')) ?>"
            class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition <?= is_active('/admin', true) ? 'bg-paw-orange text-white font-semibold shadow-sm' : 'text-paw-ink hover:bg-paw-orange-soft' ?>"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm10 8h8v-6h-8v6zm0-18v10h8V3h-8zM3 21h8v-6H3v6z"/>
            </svg>
            <span>Tổng quan</span>
          </a>
        </div>

        <div>
          <p class="px-3.5 mb-2 text-[11px] font-bold uppercase tracking-wider text-stone-400">Vận hành (Nhân viên)</p>
          <div class="space-y-1">
            <?php if (empty($staffMenu)): ?>
              <p class="px-3.5 py-2 text-xs text-stone-400 italic">Các module sẽ tự thêm mục vào đây qua <code>group: 'staff'</code>.</p>
            <?php else: ?>
              <?php foreach ($staffMenu as $item): ?>
                <a
                  href="<?= e(url($item['url'])) ?>"
                  class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition <?= is_active($item['url']) ? 'bg-paw-orange-soft text-paw-orange font-semibold' : 'text-paw-muted hover:bg-paw-cream hover:text-paw-ink' ?>"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-current opacity-60"></span>
                  <span><?= e($item['label']) ?></span>
                </a>
              <?php endforeach ?>
            <?php endif ?>
          </div>
        </div>

        <div>
          <p class="px-3.5 mb-2 text-[11px] font-bold uppercase tracking-wider text-stone-400">Quản lý (Admin)</p>
          <div class="space-y-1">
            <?php if (empty($adminMenu)): ?>
              <p class="px-3.5 py-2 text-xs text-stone-400 italic">Các module sẽ tự thêm mục vào đây qua <code>group: 'admin'</code>.</p>
            <?php else: ?>
              <?php foreach ($adminMenu as $item): ?>
                <a
                  href="<?= e(url($item['url'])) ?>"
                  class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-2xl text-sm font-medium transition <?= is_active($item['url']) ? 'bg-paw-orange-soft text-paw-orange font-semibold' : 'text-paw-muted hover:bg-paw-cream hover:text-paw-ink' ?>"
                >
                  <span class="w-1.5 h-1.5 rounded-full bg-current opacity-60"></span>
                  <span><?= e($item['label']) ?></span>
                </a>
              <?php endforeach ?>
            <?php endif ?>
          </div>
        </div>
      </nav>

      <div class="p-3 border-t border-orange-100 space-y-1.5">
        <a href="<?= e(url('/')) ?>" class="flex items-center gap-2 px-3.5 py-2 rounded-2xl text-xs font-semibold text-paw-mint-dark hover:bg-paw-mint-soft transition">
          <span>← Xem trang khách hàng</span>
        </a>
        <?php if ($currentUser): ?>
          <a href="<?= e(url('/dang-xuat')) ?>" class="flex items-center gap-2 px-3.5 py-2 rounded-2xl text-xs font-semibold text-red-600 hover:bg-red-50 transition">
            <span>Đăng xuất</span>
          </a>
        <?php endif ?>
      </div>
    </aside>

    <!-- Khu vực nội dung chính -->
    <div class="flex-1 min-w-0 flex flex-col">
      <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-orange-100 px-4 sm:px-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
          <button
            type="button"
            @click="sidebarOpen = true"
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full hover:bg-paw-orange-soft"
            aria-label="Mở thanh menu"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
          <h1 class="font-display font-extrabold text-lg sm:text-xl truncate"><?= e($title ?? 'Quản trị') ?></h1>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
          <span class="hidden sm:inline-flex px-3 py-1 rounded-full bg-paw-mint-soft text-paw-mint-dark text-xs font-bold">
            <?= e($roleLabel) ?>
          </span>
          <div class="inline-flex items-center gap-2 pl-2 pr-3 py-1 rounded-full bg-paw-cream border border-orange-100">
            <span class="w-7 h-7 rounded-full bg-paw-orange text-white text-xs font-bold inline-flex items-center justify-center">
              <?= e(mb_strtoupper(mb_substr($currentUser['name'] ?? 'A', 0, 1))) ?>
            </span>
            <span class="text-xs sm:text-sm font-medium max-w-[120px] truncate"><?= e($currentUser['name'] ?? 'Tài khoản mẫu') ?></span>
          </div>
        </div>
      </header>

      <main class="flex-1 p-4 sm:p-6">
        <?= $content ?>
      </main>
    </div>
  </div>

  <script src="<?= e(asset('js/app.js')) ?>"></script>
  <?php if (!empty($flashes)): ?>
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        <?php foreach ($flashes as $fl): ?>
          window.pawToast(<?= json_encode($fl['type'], JSON_UNESCAPED_UNICODE) ?>, <?= json_encode($fl['message'], JSON_UNESCAPED_UNICODE) ?>);
        <?php endforeach ?>
      });
    </script>
  <?php endif ?>
  <?= $scripts_extra ?? '' ?>
</body>
</html>
