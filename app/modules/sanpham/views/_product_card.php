<?php
// Partial dùng chung trên trang chủ và trang danh mục; biến $product là 1 row DB.
$photo = trim((string) ($product['primary_image'] ?? ''));
if ($photo === '') {
    $photoUrl = '';
} elseif (preg_match('#^https?://#i', $photo)) {
    $photoUrl = $photo;
} else {
    $cleanPhoto = ltrim($photo, '/');
    if (str_starts_with($cleanPhoto, 'uploads/')) {
        $photoUrl = url($cleanPhoto);
    } elseif (str_starts_with($cleanPhoto, 'assets/')) {
        $photoUrl = asset(substr($cleanPhoto, 7));
    } else {
        $photoUrl = asset($cleanPhoto);
    }
}
?>
<article class="group rounded-2xl overflow-hidden bg-white border border-orange-100 shadow-sm hover:shadow-md transition">
  <div class="relative aspect-square bg-orange-50 flex items-center justify-center overflow-hidden">
    <?php if ($photoUrl): ?>
      <img src="<?= e($photoUrl) ?>" alt="<?= e($product['name']) ?>" loading="lazy" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
    <?php else: ?>
      <div class="text-center text-orange-300"><span class="text-6xl">🐾</span><p class="text-xs font-medium mt-2">Ảnh đang cập nhật</p></div>
    <?php endif; ?>
    <span class="absolute top-3 left-3 rounded-full bg-white/95 px-2.5 py-1 text-xs font-semibold text-stone-700">
      <?= e(match ($product['species']) { 'dog' => 'Cho chó', 'cat' => 'Cho mèo', default => 'Chó & mèo' }) ?>
    </span>
  </div>
  <div class="p-4">
    <a href="<?= e(url('/danh-muc/' . $product['category_slug'])) ?>" class="text-xs text-paw-mint-dark hover:underline"><?= e($product['category_name']) ?></a>
    <h3 class="mt-1 font-bold leading-snug min-h-[3rem]"><a class="hover:text-paw-orange" href="<?= e(url('/san-pham/' . $product['slug'])) ?>"><?= e($product['name']) ?></a></h3>
    <p class="mt-2 text-paw-orange font-extrabold">Từ <?= e(format_money($product['min_price'] ?? 0)) ?></p>
    <p class="text-xs text-stone-500 mt-1">Xem chi tiết, chọn cỡ và thêm vào giỏ</p>
  </div>
</article>
