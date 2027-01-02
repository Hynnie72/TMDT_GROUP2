<?php
$appName = config('app.name', 'PawHome');
$storeName = config('store.name', 'PawHome – Phụ kiện chó mèo TP.HCM');
$storeAddress = config('store.address', '');
$storeHotline = config('store.hotline', '');
$storeEmail = config('store.email', '');
$storeHours = config('store.hours', '');
$messengerUrl = config('store.messenger_url', '#');
$freeshipThreshold = (int) config('store.freeship_threshold', 400000);
$shippingFee = (int) config('store.shipping_fee', 25000);

$currentUser = function_exists('current_user') ? current_user() : null;
$cartCount = function_exists('cart_count') ? (int) cart_count() : 0;
$categories = function_exists('get_product_categories') ? get_product_categories() : [];
$footerMenu = $menus['footer'] ?? [];
$hideBottomNav = !empty($hide_bottom_nav);
$searchQuery = $_GET['q'] ?? '';
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <title><?= e($title ?? $appName) ?></title>
  <meta name="description" content="<?= e($meta_description ?? config('store.tagline', '')) ?>">
  <meta property="og:title" content="<?= e($title ?? $appName) ?>">
  <meta property="og:description" content="<?= e($meta_description ?? config('store.tagline', '')) ?>">
  <meta property="og:type" content="website">
  <?php if (!empty($og_image)): ?>
  <meta property="og:image" content="<?= e($og_image) ?>">
  <?php endif ?>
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
<body
  class="min-h-screen flex flex-col bg-paw-cream text-paw-ink antialiased <?= $hideBottomNav ? '' : 'pb-16 md:pb-0' ?>"
  x-data="{ mobileMenu: false, showTop: false }"
  @scroll.window="showTop = window.scrollY > 520"
>
  <!-- Thanh thông báo nhỏ đầu trang -->
  <div class="bg-paw-orange text-white text-xs sm:text-[13px] py-1.5 px-4">
    <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
      <p class="truncate font-medium">
        Miễn phí giao nội thành TP.HCM cho đơn từ <strong><?= e(format_money($freeshipThreshold)) ?></strong> · Đổi trả trong 7 ngày
      </p>
      <a href="<?= e(url('/tra-cuu-don')) ?>" class="hidden sm:inline-flex items-center gap-1 whitespace-nowrap hover:underline font-medium">
        Tra cứu đơn hàng
      </a>
    </div>
  </div>

  <!-- Thanh đầu trang (Sticky Header) -->
  <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-orange-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
      <div class="flex items-center justify-between gap-3 h-16">
        <!-- Nút menu mobile + Logo -->
        <div class="flex items-center gap-2">
          <button
            type="button"
            @click="mobileMenu = true"
            class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-full text-paw-ink hover:bg-paw-orange-soft transition"
            aria-label="Mở menu"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>

          <a href="<?= e(url('/')) ?>" class="inline-flex items-center gap-2.5 shrink-0">
            <img src="<?= e(asset('images/logo-icon.svg')) ?>" alt="PawHome" class="w-9 h-9 rounded-xl shadow-sm">
            <span class="font-display font-black text-xl sm:text-2xl tracking-tight leading-none">
              <span class="text-paw-ink">Paw</span><span class="text-paw-orange">Home</span>
            </span>
          </a>
        </div>

        <!-- Ô tìm kiếm (Desktop/Tablet) -->
        <form action="<?= e(url('/tim-kiem')) ?>" method="get" class="hidden md:flex flex-1 max-w-xl mx-4 relative">
          <input
            type="search"
            name="q"
            value="<?= e($searchQuery) ?>"
            placeholder="Tìm cát vệ sinh, ổ nằm, vòng cổ cho bé..."
            class="w-full h-11 pl-4 pr-12 rounded-full bg-paw-cream border border-orange-200/80 text-sm placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-paw-orange/40 focus:border-paw-orange transition"
          >
          <button
            type="submit"
            aria-label="Tìm kiếm"
            class="absolute right-1.5 top-1.5 w-8 h-8 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white inline-flex items-center justify-center transition"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
            </svg>
          </button>
        </form>

        <!-- Cụm nút Giỏ hàng & Tài khoản -->
        <div class="flex items-center gap-1.5 sm:gap-2">
          <a
            href="<?= e(url('/gio-hang')) ?>"
            class="relative inline-flex items-center gap-1.5 h-10 px-3 rounded-full hover:bg-paw-orange-soft text-paw-ink transition"
            aria-label="Giỏ hàng"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.3 5.2a1 1 0 001 1.3h11.6M9 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>
            </svg>
            <span class="hidden lg:inline text-sm font-medium">Giỏ hàng</span>
            <span
              data-cart-badge
              class="min-w-[20px] h-5 px-1.5 rounded-full bg-paw-orange text-white text-[11px] font-bold inline-flex items-center justify-center <?= $cartCount > 0 ? '' : 'hidden' ?>"
            ><?= $cartCount ?></span>
          </a>

          <?php if ($currentUser): ?>
            <a
              href="<?= e(url('/tai-khoan')) ?>"
              class="inline-flex items-center gap-2 h-10 pl-2 pr-3 rounded-full bg-paw-orange-soft hover:bg-orange-100 text-paw-ink text-sm font-medium transition"
            >
              <span class="w-7 h-7 rounded-full bg-paw-orange text-white text-xs font-bold inline-flex items-center justify-center">
                <?= e(mb_strtoupper(mb_substr($currentUser['name'] ?? 'P', 0, 1))) ?>
              </span>
              <span class="hidden sm:inline max-w-[110px] truncate"><?= e($currentUser['name'] ?? 'Tài khoản') ?></span>
            </a>
          <?php else: ?>
            <a
              href="<?= e(url('/dang-nhap')) ?>"
              class="inline-flex items-center gap-1.5 h-10 px-3 sm:px-4 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold shadow-sm transition"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.1a7.5 7.5 0 0115 0"/>
              </svg>
              <span class="hidden sm:inline">Đăng nhập</span>
            </a>
          <?php endif ?>
        </div>
      </div>

      <!-- Ô tìm kiếm trên điện thoại -->
      <form action="<?= e(url('/tim-kiem')) ?>" method="get" class="md:hidden pb-3 relative">
        <input
          type="search"
          name="q"
          value="<?= e($searchQuery) ?>"
          placeholder="Tìm cát vệ sinh, đồ dùng cho bé..."
          class="w-full h-10 pl-4 pr-11 rounded-full bg-paw-cream border border-orange-200 text-sm focus:outline-none focus:ring-2 focus:ring-paw-orange/40 focus:border-paw-orange"
        >
        <button
          type="submit"
          aria-label="Tìm kiếm"
          class="absolute right-1.5 top-1 w-8 h-8 rounded-full bg-paw-orange text-white inline-flex items-center justify-center"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
          </svg>
        </button>
      </form>

      <!-- Thanh menu điều hướng Desktop (tự nạp từ menu.php nhóm 'header') -->
      <nav class="hidden md:flex items-center gap-1 h-11 border-t border-orange-50 overflow-x-auto no-scrollbar">
        <?php foreach ($menu as $item): ?>
          <?php $active = is_active($item['url'], $item['url'] === '/'); ?>
          <a
            href="<?= e(url($item['url'])) ?>"
            class="px-3.5 py-1.5 rounded-full text-sm font-medium whitespace-nowrap transition <?= $active ? 'bg-paw-orange-soft text-paw-orange font-semibold' : 'text-paw-muted hover:text-paw-orange hover:bg-paw-orange-soft/60' ?>"
          >
            <?= e($item['label']) ?>
          </a>
        <?php endforeach ?>

        <?php foreach ($categories as $cat): ?>
          <a
            href="<?= e(url('/danh-muc/' . ($cat['slug'] ?? $cat['id'] ?? ''))) ?>"
            class="px-3 py-1.5 rounded-full text-sm font-medium text-paw-muted hover:text-paw-orange hover:bg-paw-orange-soft/60 whitespace-nowrap transition"
          >
            <?= e($cat['name'] ?? '') ?>
          </a>
        <?php endforeach ?>

        <a
          href="<?= e(url('/mau-giao-dien')) ?>"
          class="ml-auto px-3 py-1 rounded-full text-xs font-semibold border border-dashed border-paw-mint/60 text-paw-mint-dark hover:bg-paw-mint-soft whitespace-nowrap transition"
        >
          Mẫu giao diện
        </a>
      </nav>
    </div>
  </header>

  <!-- Ngăn menu Mobile (Alpine.js) -->
  <div
    x-show="mobileMenu"
    x-cloak
    class="fixed inset-0 z-50 md:hidden"
    role="dialog"
    aria-modal="true"
  >
    <div class="absolute inset-0 bg-stone-900/40 backdrop-blur-[1px]" @click="mobileMenu = false"></div>
    <div class="relative w-80 max-w-[85vw] h-full bg-white shadow-xl flex flex-col">
      <div class="flex items-center justify-between px-5 h-16 border-b border-orange-100">
        <span class="font-display font-black text-xl">
          <span class="text-paw-ink">Paw</span><span class="text-paw-orange">Home</span>
        </span>
        <button @click="mobileMenu = false" class="w-9 h-9 rounded-full hover:bg-stone-100 inline-flex items-center justify-center" aria-label="Đóng menu">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
      <div class="flex-1 overflow-y-auto p-4 space-y-1">
        <?php foreach ($menu as $item): ?>
          <a
            href="<?= e(url($item['url'])) ?>"
            class="flex items-center px-4 py-3 rounded-2xl text-sm font-medium <?= is_active($item['url'], $item['url'] === '/') ? 'bg-paw-orange-soft text-paw-orange font-semibold' : 'text-paw-ink hover:bg-paw-cream' ?>"
          >
            <?= e($item['label']) ?>
          </a>
        <?php endforeach ?>

        <?php if (!empty($categories)): ?>
          <div class="pt-3 pb-1 px-4 text-xs font-bold uppercase tracking-wide text-stone-400">Nhóm hàng</div>
          <?php foreach ($categories as $cat): ?>
            <a href="<?= e(url('/danh-muc/' . ($cat['slug'] ?? $cat['id'] ?? ''))) ?>" class="block px-4 py-2.5 rounded-2xl text-sm text-paw-muted hover:bg-paw-cream">
              <?= e($cat['name'] ?? '') ?>
            </a>
          <?php endforeach ?>
        <?php endif ?>

        <div class="pt-3 pb-1 px-4 text-xs font-bold uppercase tracking-wide text-stone-400">Tiện ích</div>
        <a href="<?= e(url('/tra-cuu-don')) ?>" class="block px-4 py-2.5 rounded-2xl text-sm text-paw-muted hover:bg-paw-cream">Tra cứu đơn hàng</a>
        <a href="<?= e(url('/goi-dinh-ky')) ?>" class="block px-4 py-2.5 rounded-2xl text-sm text-paw-muted hover:bg-paw-cream">Gói giao định kỳ</a>
        <a href="<?= e(url('/cam-nang')) ?>" class="block px-4 py-2.5 rounded-2xl text-sm text-paw-muted hover:bg-paw-cream">Cẩm nang chăm sóc</a>
        <a href="<?= e(url('/hoi-dap')) ?>" class="block px-4 py-2.5 rounded-2xl text-sm text-paw-muted hover:bg-paw-cream">Hỏi đáp (FAQ)</a>
        <a href="<?= e(url('/lien-he')) ?>" class="block px-4 py-2.5 rounded-2xl text-sm text-paw-muted hover:bg-paw-cream">Liên hệ cửa hàng</a>
        <a href="<?= e(url('/mau-giao-dien')) ?>" class="block px-4 py-2.5 rounded-2xl text-sm text-paw-mint-dark font-medium hover:bg-paw-mint-soft">Mẫu giao diện (UI Kit)</a>
      </div>
      <div class="p-4 border-t border-orange-100 bg-paw-cream text-xs text-paw-muted">
        <p class="font-semibold text-paw-ink">Hotline: <?= e($storeHotline) ?></p>
        <p class="mt-0.5"><?= e($storeHours) ?></p>
      </div>
    </div>
  </div>

  <!-- Breadcrumb (tự hiện nếu controller truyền $breadcrumbs) -->
  <?php if (!empty($breadcrumbs) && is_array($breadcrumbs)): ?>
    <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 pt-4">
      <nav aria-label="Breadcrumb" class="flex items-center flex-wrap gap-1.5 text-xs sm:text-sm text-paw-muted">
        <?php foreach ($breadcrumbs as $idx => $bc): ?>
          <?php if ($idx > 0): ?>
            <span class="text-stone-300">›</span>
          <?php endif ?>
          <?php if (!empty($bc['url']) && $idx < count($breadcrumbs) - 1): ?>
            <a href="<?= e(url($bc['url'])) ?>" class="hover:text-paw-orange transition"><?= e($bc['label']) ?></a>
          <?php else: ?>
            <span class="font-medium text-paw-ink"><?= e($bc['label']) ?></span>
          <?php endif ?>
        <?php endforeach ?>
      </nav>
    </div>
  <?php endif ?>

  <!-- Nội dung chính -->
  <main class="flex-1 w-full">
    <?= $content ?>
  </main>

  <!-- Chân trang (Footer) -->
  <footer id="chan-trang" class="scroll-mt-28 mt-16 bg-white border-t border-orange-100 paw-pattern">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
      <!-- Dải cam kết tin cậy -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-10">
        <div class="flex items-center gap-3 rounded-2xl bg-paw-orange-soft/80 border border-orange-100 p-3.5">
          <div class="w-10 h-10 rounded-full bg-white text-paw-orange flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3"/>
            </svg>
          </div>
          <div class="text-xs sm:text-sm">
            <p class="font-bold text-paw-ink">Giao nội thành TP.HCM</p>
            <p class="text-paw-muted text-xs">1–3 ngày, phí <?= e(format_money($shippingFee)) ?></p>
          </div>
        </div>

        <div class="flex items-center gap-3 rounded-2xl bg-paw-mint-soft/80 border border-teal-100 p-3.5">
          <div class="w-10 h-10 rounded-full bg-white text-paw-mint-dark flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="text-xs sm:text-sm">
            <p class="font-bold text-paw-ink">Đổi trả trong 7 ngày</p>
            <p class="text-paw-muted text-xs">Nguyên tem, hỗ trợ nhanh</p>
          </div>
        </div>

        <div class="flex items-center gap-3 rounded-2xl bg-paw-orange-soft/80 border border-orange-100 p-3.5">
          <div class="w-10 h-10 rounded-full bg-white text-paw-orange flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div class="text-xs sm:text-sm">
            <p class="font-bold text-paw-ink">Gói giao định kỳ</p>
            <p class="text-paw-muted text-xs">Tiết kiệm 5–10% mỗi kỳ</p>
          </div>
        </div>

        <div class="flex items-center gap-3 rounded-2xl bg-paw-mint-soft/80 border border-teal-100 p-3.5">
          <div class="w-10 h-10 rounded-full bg-white text-paw-mint-dark flex items-center justify-center shrink-0 shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636a9 9 0 010 12.728M5.636 5.636a9 9 0 000 12.728M12 12h.01"/>
            </svg>
          </div>
          <div class="text-xs sm:text-sm">
            <p class="font-bold text-paw-ink">Hỗ trợ tận tâm</p>
            <p class="text-paw-muted text-xs"><?= e($storeHotline) ?></p>
          </div>
        </div>
      </div>

      <!-- 4 cột thông tin chân trang -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
        <div>
          <a href="<?= e(url('/')) ?>" class="inline-flex items-center gap-2.5 mb-3">
            <img src="<?= e(asset('images/logo-icon.svg')) ?>" alt="PawHome" class="w-9 h-9 rounded-xl">
            <span class="font-display font-black text-2xl">
              <span class="text-paw-ink">Paw</span><span class="text-paw-orange">Home</span>
            </span>
          </a>
          <p class="text-paw-muted leading-relaxed mb-3"><?= e($storeName) ?> – Phụ kiện, cát vệ sinh, đồ chơi và vật dụng an toàn cho chó mèo.</p>
          <ul class="space-y-1.5 text-xs text-paw-muted">
            <li><strong class="text-paw-ink">Địa chỉ:</strong> <?= e($storeAddress) ?></li>
            <li><strong class="text-paw-ink">Hotline:</strong> <a href="tel:<?= e(preg_replace('/\s+/', '', $storeHotline)) ?>" class="text-paw-orange font-semibold hover:underline"><?= e($storeHotline) ?></a></li>
            <li><strong class="text-paw-ink">Email:</strong> <?= e($storeEmail) ?></li>
            <li><strong class="text-paw-ink">Giờ mở cửa:</strong> <?= e($storeHours) ?></li>
          </ul>
        </div>

        <div>
          <h3 class="font-display font-extrabold text-base text-paw-ink mb-3">Chính sách</h3>
          <ul class="space-y-2 text-paw-muted">
            <li><a href="<?= e(url('/chinh-sach/doi-tra')) ?>" class="hover:text-paw-orange transition">Chính sách đổi trả & hoàn tiền</a></li>
            <li><a href="<?= e(url('/chinh-sach/giao-hang')) ?>" class="hover:text-paw-orange transition">Chính sách giao hàng</a></li>
            <li><a href="<?= e(url('/chinh-sach/thanh-toan')) ?>" class="hover:text-paw-orange transition">Chính sách thanh toán</a></li>
            <li><a href="<?= e(url('/chinh-sach/bao-mat')) ?>" class="hover:text-paw-orange transition">Chính sách bảo mật dữ liệu</a></li>
            <li><a href="<?= e(url('/chinh-sach/dieu-khoan')) ?>" class="hover:text-paw-orange transition">Điều khoản sử dụng</a></li>
          </ul>
        </div>

        <div>
          <h3 class="font-display font-extrabold text-base text-paw-ink mb-3">Hỗ trợ khách hàng</h3>
          <ul class="space-y-2 text-paw-muted">
            <li><a href="<?= e(url('/gioi-thieu')) ?>" class="hover:text-paw-orange transition">Giới thiệu PawHome</a></li>
            <li><a href="<?= e(url('/lien-he')) ?>" class="hover:text-paw-orange transition">Liên hệ cửa hàng</a></li>
            <li><a href="<?= e(url('/hoi-dap')) ?>" class="hover:text-paw-orange transition">Câu hỏi thường gặp (FAQ)</a></li>
            <li><a href="<?= e(url('/cam-nang')) ?>" class="hover:text-paw-orange transition">Cẩm nang chăm sóc thú cưng</a></li>
            <?php
            $footerShownUrls = ['/gioi-thieu', '/lien-he', '/hoi-dap', '/cam-nang'];
            $hasLookupInMenu = false;
            foreach ($footerMenu as $fItem):
              if (in_array($fItem['url'], $footerShownUrls, true)) continue;
              if ($fItem['url'] === '/tra-cuu-don') $hasLookupInMenu = true;
            ?>
              <li><a href="<?= e(url($fItem['url'])) ?>" class="hover:text-paw-orange transition"><?= e($fItem['label']) ?></a></li>
            <?php endforeach ?>
            <?php if (!$hasLookupInMenu): ?>
              <li><a href="<?= e(url('/tra-cuu-don')) ?>" class="hover:text-paw-orange transition">Tra cứu đơn hàng</a></li>
            <?php endif ?>
          </ul>
        </div>

        <div>
          <h3 class="font-display font-extrabold text-base text-paw-ink mb-3">Thanh toán & Chứng nhận</h3>
          <div class="flex flex-wrap gap-2 mb-4">
            <span class="px-3 py-1.5 rounded-xl bg-paw-cream border border-stone-200 text-xs font-semibold text-paw-ink">COD khi nhận hàng</span>
            <span class="px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200 text-xs font-bold text-blue-700">VNPay QR</span>
            <span class="px-3 py-1.5 rounded-xl bg-paw-mint-soft border border-teal-200 text-xs font-semibold text-paw-mint-dark">Chuyển khoản</span>
          </div>
          <!-- Biểu tượng mô phỏng đã thông báo Bộ Công Thương -->
          <div class="inline-flex items-center gap-2 rounded-2xl border border-blue-200 bg-blue-50/70 px-3.5 py-2 mb-4">
            <span class="w-7 h-7 rounded-full bg-blue-600 text-white inline-flex items-center justify-center text-xs font-bold">✓</span>
            <div class="leading-tight">
              <p class="text-[11px] font-bold uppercase text-blue-800">Đã thông báo</p>
              <p class="text-[10px] text-blue-700">Bộ Công Thương (mẫu đồ án)</p>
            </div>
          </div>
          <p class="text-xs text-stone-400">PawHome chỉ bán phụ kiện & đồ dùng cho chó mèo — không bán thức ăn và thuốc thú y.</p>
        </div>
      </div>

      <div class="mt-10 pt-6 border-t border-orange-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-paw-muted">
        <p>© <?= date('Y') ?> PawHome. Tất cả quyền được bảo lưu.</p>
        <p>Thiết kế cho đồ án nhóm · PHP MVC &amp; Tailwind CSS</p>
      </div>
    </div>
  </footer>

  <!-- Thanh điều hướng nổi "ĐI TỚI MỤC" (chỉ hiện khi trang truyền $section_nav; ẩn trên điện thoại để không che nút mua) -->
  <?php if (!empty($section_nav) && is_array($section_nav)): ?>
    <?php
    $navItemsJson = json_encode(array_values($section_nav), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    ?>
    <aside
      x-data='pawSectionNav(<?= $navItemsJson ?>)'
      @mouseenter="hoverOpen = true"
      @mouseleave="hoverOpen = false"
      @click.outside="pinnedOpen = false"
      @keydown.escape.window="close()"
      aria-label="Đi tới mục trên trang"
      class="hidden md:flex fixed right-0 top-1/2 -translate-y-1/2 z-40 items-center"
    >
      <!-- Bảng menu trượt sang trái khi hover (máy tính) hoặc bấm (tablet) -->
      <nav
        x-show="isOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-x-3 scale-95"
        x-transition:enter-end="opacity-100 translate-x-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-x-0 scale-100"
        x-transition:leave-end="opacity-0 translate-x-3 scale-95"
        class="mr-2 w-56 rounded-2xl bg-white/95 backdrop-blur border border-orange-100 shadow-xl p-2.5"
      >
        <div class="px-2.5 pt-1 pb-2 mb-1 border-b border-orange-50 flex items-center justify-between">
          <span class="text-[11px] font-bold uppercase tracking-wider text-paw-muted">Đi tới mục</span>
          <button
            type="button"
            x-show="pinnedOpen"
            @click="close()"
            aria-label="Thu gọn"
            class="text-stone-400 hover:text-paw-orange text-sm leading-none px-1"
          >×</button>
        </div>
        <ul class="space-y-0.5 max-h-[65vh] overflow-y-auto no-scrollbar">
          <?php foreach ($section_nav as $navItem): ?>
            <?php $navId = (string) ($navItem['id'] ?? ''); $navLabel = (string) ($navItem['label'] ?? ''); ?>
            <?php if ($navId === '' || $navLabel === '') continue; ?>
            <li>
              <a
                href="#<?= e($navId) ?>"
                @click.prevent="jumpTo('<?= e($navId) ?>')"
                :class="activeId === '<?= e($navId) ?>'
                  ? 'bg-paw-orange-soft text-paw-orange font-semibold'
                  : 'text-paw-muted hover:bg-paw-cream hover:text-paw-ink'"
                class="flex items-center gap-2 px-2.5 py-2 rounded-xl text-[13px] leading-snug transition"
              >
                <span
                  :class="activeId === '<?= e($navId) ?>' ? 'bg-paw-orange scale-110' : 'bg-stone-300'"
                  class="w-1.5 h-1.5 rounded-full shrink-0 transition"
                ></span>
                <span class="truncate"><?= e($navLabel) ?></span>
              </a>
            </li>
          <?php endforeach ?>
        </ul>
      </nav>

      <!-- Dải tab dọc mảnh màu cam bám sát mép phải (trạng thái thu gọn mặc định) -->
      <button
        type="button"
        @click="togglePin()"
        :aria-expanded="isOpen ? 'true' : 'false'"
        aria-label="Mở menu đi tới mục"
        title="Đi tới mục"
        class="group w-3 hover:w-4 focus:w-4 h-28 rounded-l-full bg-paw-orange hover:bg-paw-orange-dark text-white shadow-md flex items-center justify-center transition-all duration-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-paw-orange/40"
      >
        <span class="w-0.5 h-10 rounded-full bg-white/75 group-hover:bg-white transition"></span>
      </button>
    </aside>
  <?php endif ?>

  <!-- Nút nổi Messenger & Lên đầu trang (tự né thanh menu đáy trên mobile) -->
  <div class="fixed right-4 z-30 flex flex-col items-end gap-2.5 <?= $hideBottomNav ? 'bottom-24 md:bottom-6' : 'bottom-20 md:bottom-6' ?>">
    <button
      type="button"
      x-show="showTop"
      x-cloak
      x-transition.opacity
      @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
      aria-label="Lên đầu trang"
      class="w-11 h-11 rounded-full bg-white border border-orange-200 text-paw-orange shadow-md hover:bg-paw-orange-soft inline-flex items-center justify-center transition"
    >
      <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
      </svg>
    </button>

    <a
      href="<?= e($messengerUrl) ?>"
      target="_blank"
      rel="noopener noreferrer"
      aria-label="Chat Messenger với PawHome"
      title="Nhắn tin qua Messenger"
      class="w-12 h-12 rounded-full bg-[#0084FF] hover:bg-[#0073E6] text-white shadow-lg inline-flex items-center justify-center transition hover:scale-105"
    >
      <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
        <path d="M12 2C6.477 2 2 6.145 2 11.243c0 2.912 1.447 5.51 3.71 7.21V22l3.41-1.872c.91.253 1.878.389 2.88.389 5.523 0 10-4.145 10-9.274C22 6.145 17.523 2 12 2zm1.07 12.467l-2.55-2.72-4.97 2.72 5.47-5.805 2.61 2.72 4.91-2.72-5.47 5.805z"/>
      </svg>
    </a>
  </div>

  <!-- Thanh menu đáy 5 mục trên điện thoại (có thể ẩn qua $hide_bottom_nav = true) -->
  <?php if (!$hideBottomNav): ?>
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 h-16 bg-white/95 backdrop-blur border-t border-orange-100 grid grid-cols-5">
      <?php
      $bottomItems = [
        ['label' => 'Trang chủ', 'url' => '/', 'exact' => true, 'icon' => 'M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6.5h-5V21H4a1 1 0 01-1-1v-9.5z'],
        ['label' => 'Danh mục',  'url' => '/danh-muc', 'exact' => false, 'icon' => 'M4 6h6v6H4V6zm10 0h6v6h-6V6zM4 16h6v4H4v-4zm10 0h6v4h-6v-4z'],
        ['label' => 'Giỏ hàng',  'url' => '/gio-hang', 'exact' => false, 'badge' => $cartCount, 'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.3 5.2a1 1 0 001 1.3h11.6M9 21a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z'],
        ['label' => 'Đơn hàng',  'url' => '/don-hang', 'exact' => false, 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ['label' => 'Tài khoản', 'url' => $currentUser ? '/tai-khoan' : '/dang-nhap', 'exact' => false, 'icon' => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.1a7.5 7.5 0 0115 0'],
      ];
      foreach ($bottomItems as $bi):
        $bActive = is_active($bi['url'], $bi['exact']);
      ?>
        <a
          href="<?= e(url($bi['url'])) ?>"
          class="relative flex flex-col items-center justify-center gap-0.5 text-[11px] font-medium <?= $bActive ? 'text-paw-orange font-semibold' : 'text-stone-500' ?>"
        >
          <span class="relative">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="<?= $bi['icon'] ?>"/>
            </svg>
            <?php if (array_key_exists('badge', $bi)): $bCount = (int) $bi['badge']; ?>
              <span data-cart-badge class="absolute -top-1.5 -right-2 min-w-[16px] h-4 px-1 rounded-full bg-paw-orange text-white text-[10px] font-bold inline-flex items-center justify-center <?= $bCount > 0 ? '' : 'hidden' ?>"><?= $bCount ?></span>
            <?php endif ?>
          </span>
          <span><?= e($bi['label']) ?></span>
        </a>
      <?php endforeach ?>
    </nav>
  <?php endif ?>

  <script src="<?= e(asset('js/app.js')) ?>"></script>
  <script defer src="<?= e(asset('js/tv2-search.js')) ?>" data-suggest-url="<?= e(url('/goi-y-tim-kiem')) ?>"></script>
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
