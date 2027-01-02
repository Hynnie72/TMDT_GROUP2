<section id="dau-trang" class="scroll-mt-28 bg-gradient-to-br from-orange-50 via-white to-teal-50 border-b border-orange-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 md:py-24 grid md:grid-cols-2 items-center gap-10">
    <div>
      <span class="text-sm font-bold text-paw-mint-dark uppercase tracking-widest">PawHome • Chăm bé đúng cỡ</span>
      <h1 class="font-display font-black text-4xl md:text-6xl leading-tight mt-4">Mọi điều bé cần,<br><span class="text-paw-orange">PawHome có!</span></h1>
      <p class="text-stone-600 mt-5 max-w-xl leading-7">Phụ kiện và đồ dùng chăm sóc cho chó mèo tại TP.HCM. Chọn đồ phù hợp với từng bé, mua sắm tiện lợi, giao hàng nội thành.</p>
      <div class="flex flex-wrap gap-3 mt-7">
        <a href="<?= e(url('/danh-muc')) ?>" class="px-7 py-3 rounded-full bg-paw-orange text-white font-bold hover:bg-paw-orange-dark">Khám phá sản phẩm</a>
        <a href="#nhom-hang" class="px-7 py-3 rounded-full bg-white border border-orange-200 font-bold hover:bg-orange-50">Xem nhóm hàng</a>
      </div>
    </div>
    <div class="rounded-[2rem] bg-white border border-orange-100 shadow-xl p-8 sm:p-12 text-center" aria-label="Giới thiệu PawHome">
      <div class="text-8xl sm:text-9xl mb-4">🐕 🐈</div>
      <h2 class="font-display font-extrabold text-2xl">Chọn đúng – Bé vui</h2>
      <p class="text-stone-500 mt-2">Sản phẩm dành riêng cho chó và mèo, có nhiều lựa chọn kích thước.</p>
    </div>
  </div>
</section>
<section id="nhom-hang" class="scroll-mt-28 max-w-7xl mx-auto px-4 sm:px-6 py-12">
  <div class="flex justify-between items-end gap-4 mb-6"><div><p class="font-semibold text-paw-mint-dark text-sm">DỄ TÌM · DỄ CHỌN</p><h2 class="font-display text-3xl font-extrabold">Khám phá nhóm hàng</h2></div><a class="text-paw-orange font-semibold hover:underline" href="<?= e(url('/danh-muc')) ?>">Xem tất cả</a></div>
  <?php if (empty($categories)): ?>
    <p class="rounded-xl bg-white border border-orange-100 p-6">Chưa có nhóm hàng. Hãy nhập dữ liệu mẫu <code>app/modules/sanpham/seed.sql</code>.</p>
  <?php else: ?>
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
    <?php foreach ($categories as $item): ?>
      <a href="<?= e(url('/danh-muc/' . $item['slug'])) ?>" class="rounded-2xl border border-orange-100 bg-white hover:border-orange-300 hover:shadow-md transition p-5 text-center">
        <div class="text-4xl mb-3">🐾</div><h3 class="font-bold"><?= e($item['name']) ?></h3><p class="text-sm text-stone-500 mt-1"><?= (int)$item['product_count'] ?> sản phẩm</p>
      </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
<section id="san-pham-moi" class="scroll-mt-28 bg-white/70 py-12"><div class="max-w-7xl mx-auto px-4 sm:px-6">
  <div class="flex justify-between items-end gap-4 mb-6"><div><p class="font-semibold text-paw-mint-dark text-sm">KHÁM PHÁ PAWHOME</p><h2 class="font-display text-3xl font-extrabold">Sản phẩm mới</h2></div><a href="<?= e(url('/danh-muc')) ?>" class="text-paw-orange font-semibold hover:underline">Xem tất cả</a></div>
  <?php if (empty($featured)): ?><p class="text-stone-600">Chưa có sản phẩm hiển thị.</p><?php else: ?>
  <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
    <?php foreach ($featured as $product) require __DIR__ . '/_product_card.php'; ?>
  </div>
  <?php endif; ?>
</div></section>
<section id="cam-ket" class="scroll-mt-28 max-w-7xl mx-auto px-4 sm:px-6 py-12 grid md:grid-cols-3 gap-4">
  <?php foreach ([['🚚','Giao hàng nội thành','Đơn từ 400.000₫ được miễn phí giao.'],['📏','Chọn cỡ phù hợp','Xem hướng dẫn đo và chọn cỡ cho bé.'],['💚','Chăm sóc tận tâm','Hỗ trợ đổi trả theo chính sách 7 ngày.']] as $benefit): ?>
    <div class="bg-white rounded-2xl border border-orange-100 p-6"><div class="text-3xl mb-3"><?= $benefit[0] ?></div><h3 class="font-bold text-lg"><?= e($benefit[1]) ?></h3><p class="text-sm text-stone-500 mt-2"><?= e($benefit[2]) ?></p></div>
  <?php endforeach; ?>
</section>
