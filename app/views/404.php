<section class="max-w-xl mx-auto px-4 py-16 sm:py-24 text-center">
  <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-paw-orange-soft border border-orange-100 mb-6 shadow-sm">
    <svg class="w-12 h-12 text-paw-orange" viewBox="0 0 64 64" fill="currentColor">
      <circle cx="20" cy="24" r="5"/>
      <circle cx="32" cy="18" r="5"/>
      <circle cx="44" cy="24" r="5"/>
      <path d="M18 42c0-7.5 6.3-13 14-13s14 5.5 14 13c0 5-4.3 8-8.8 8-2.3 0-3.7-1.1-5.2-1.1s-2.9 1.1-5.2 1.1C22.3 50 18 47 18 42z"/>
    </svg>
  </div>

  <p class="font-display font-black text-6xl text-paw-orange tracking-tight">404</p>
  <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-paw-ink mt-2">
    Ối! Trang này chạy lạc mất rồi
  </h1>
  <p class="text-sm sm:text-base text-paw-muted mt-3 leading-relaxed">
    Đường dẫn bạn vừa mở không tồn tại hoặc đã được chuyển đi nơi khác. Bạn thử tìm lại món đồ cần mua hoặc quay về trang chủ nhé!
  </p>

  <form action="<?= e(url('/tim-kiem')) ?>" method="get" class="mt-7 max-w-md mx-auto relative">
    <input
      type="search"
      name="q"
      placeholder="Tìm cát vệ sinh, ổ nằm, vòng cổ..."
      class="w-full h-12 pl-5 pr-14 rounded-full bg-white border border-orange-200 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-paw-orange/40 focus:border-paw-orange"
    >
    <button
      type="submit"
      class="absolute right-1.5 top-1.5 h-9 px-4 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-xs font-semibold transition"
    >
      Tìm
    </button>
  </form>

  <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
    <a href="<?= e(url('/')) ?>" class="px-6 py-2.5 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold shadow-sm transition">
      Về trang chủ
    </a>
    <a href="<?= e(url('/san-pham')) ?>" class="px-6 py-2.5 rounded-full bg-white border border-orange-200 hover:bg-paw-orange-soft text-paw-ink text-sm font-semibold transition">
      Xem danh mục sản phẩm
    </a>
  </div>
</section>
