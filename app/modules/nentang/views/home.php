<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
  <div class="rounded-3xl bg-white border border-orange-100 shadow-sm p-6 sm:p-10 paw-pattern">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
      <div class="max-w-xl">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-paw-mint-soft text-paw-mint-dark text-xs font-bold mb-3">
          Khung MVC nền tảng (Tuần 1 – TV1)
        </span>
        <h1 class="font-display font-black text-3xl sm:text-4xl text-paw-ink leading-tight">
          Chào mừng đến với <span class="text-paw-orange">PawHome</span>
        </h1>
        <p class="text-sm sm:text-base text-paw-muted mt-3 leading-relaxed">
          Trang chủ tạm này dùng để kiểm tra kết nối cơ sở dữ liệu và giúp cả nhóm mở nhanh trang mẫu giao diện trước khi TV2 hoàn thiện trang chủ sản phẩm.
        </p>

        <div class="mt-5 inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold border <?= $isConnected ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : 'bg-amber-50 border-amber-200 text-amber-700' ?>">
          <span class="w-2.5 h-2.5 rounded-full <?= $isConnected ? 'bg-emerald-500' : 'bg-amber-500' ?>"></span>
          <span><?= e($status) ?></span>
        </div>

        <div class="mt-7 flex flex-wrap gap-3">
          <a href="<?= e(url('/mau-giao-dien')) ?>" class="px-6 py-2.5 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold shadow-sm transition">
            Xem mẫu giao diện (UI Kit)
          </a>
          <a href="<?= e(url('/mau-giao-dien/admin')) ?>" class="px-6 py-2.5 rounded-full bg-paw-mint-soft hover:bg-teal-100 text-paw-mint-dark text-sm font-semibold transition">
            Xem khung Quản trị
          </a>
          <a href="<?= e(url('database/install.php')) ?>" class="px-5 py-2.5 rounded-full bg-white border border-stone-200 hover:bg-paw-cream text-paw-ink text-sm font-medium transition">
            Nhập SQL (Dev)
          </a>
        </div>
      </div>

      <div class="shrink-0 mx-auto md:mx-0">
        <div class="w-36 h-36 sm:w-44 sm:h-44 rounded-[2.5rem] bg-paw-orange-soft border-2 border-orange-100 flex items-center justify-center shadow-inner">
          <img src="<?= e(asset('images/logo-icon.svg')) ?>" alt="PawHome Logo" class="w-24 h-24 sm:w-28 sm:h-28">
        </div>
      </div>
    </div>
  </div>
</section>
