<?php
/** TV2 – Chi tiết sản phẩm (02/01), tương thích giỏ TV4. */
$toPhotoUrl = static function (?string $path): string {
    $path = trim((string)$path);
    if ($path === '') return '';
    if (preg_match('#^https?://#i', $path)) return $path;
    $path = ltrim($path, '/');
    if (str_starts_with($path, 'uploads/')) return url($path);
    if (str_starts_with($path, 'assets/')) return asset(substr($path, 7));
    return asset($path);
};
$photoPaths = array_values(array_filter(array_merge([$product['primary_image'] ?? ''], $images), fn($p) => trim((string)$p) !== ''));
$photoPaths = array_values(array_unique($photoPaths));
$first = $variants[0] ?? null;
$selectedVariant = $first;
foreach ($variants as $candidate) {
    if ($candidate['available'] !== 0) {
        $selectedVariant = $candidate;
        break;
    }
}
$stockLabel = static fn($v) => $v['available'] === null ? 'Chưa cập nhật kho' : ($v['available'] > 0 ? 'Còn ' . $v['available'] . ' sản phẩm' : 'Hết hàng');
?>
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
    <div>
      <div class="aspect-square rounded-3xl bg-orange-50 border border-orange-100 overflow-hidden flex items-center justify-center">
        <?php if ($photoPaths): ?>
          <img id="tv2-main-photo" src="<?= e($toPhotoUrl($photoPaths[0])) ?>" alt="<?= e($product['name']) ?>" class="w-full h-full object-contain">
        <?php else: ?>
          <div class="text-center text-orange-300"><div class="text-7xl">🐾</div><p class="mt-3">Ảnh đang cập nhật</p></div>
        <?php endif; ?>
      </div>
      <?php if (count($photoPaths) > 1): ?>
        <div class="flex flex-wrap gap-2 mt-3">
          <?php foreach ($photoPaths as $photo): ?>
            <button type="button" class="border rounded-lg overflow-hidden w-16 h-16" onclick="document.getElementById('tv2-main-photo').src=this.dataset.photo" data-photo="<?= e($toPhotoUrl($photo)) ?>" aria-label="Xem ảnh sản phẩm">
              <img src="<?= e($toPhotoUrl($photo)) ?>" alt="Ảnh nhỏ" class="w-full h-full object-cover">
            </button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <div>
      <a class="text-sm text-teal-700 hover:underline" href="<?= e(url('/danh-muc/' . $product['category_slug'])) ?>"><?= e($product['category_name']) ?></a>
      <h1 class="text-3xl font-extrabold mt-2 text-stone-900"><?= e($product['name']) ?></h1>
      <p class="mt-3 text-stone-600"><?= e($product['short_description'] ?: 'Phụ kiện chăm sóc thú cưng tại PawHome.') ?></p>
      <?php if (!$first): ?>
        <p class="mt-6 rounded-xl bg-orange-50 p-4">Sản phẩm chưa có biến thể đang bán.</p>
      <?php else: ?>
        <div class="mt-6 rounded-2xl bg-orange-50 border border-orange-100 p-4">
          <div class="text-sm text-stone-600">Giá bán theo cỡ</div>
          <div id="tv2-price" class="text-3xl font-extrabold text-orange-600 mt-1"><?= e(format_money($selectedVariant['selling_price'])) ?></div>
          <div id="tv2-stock" class="text-sm mt-2 font-medium text-stone-700"><?= e($stockLabel($selectedVariant)) ?></div>
        </div>
        <form method="post" action="<?= e(url('/gio-hang/them')) ?>" class="mt-5 space-y-4">
          <?= csrf_field() ?>
          <div>
            <label for="tv2-variant" class="block font-semibold mb-2">Chọn cỡ / trọng lượng</label>
            <select id="tv2-variant" name="variant_id" required class="w-full border border-orange-200 bg-white rounded-xl p-3">
              <?php foreach ($variants as $v): ?>
                <option value="<?= (int)$v['id'] ?>" <?= $v['available'] === 0 ? 'disabled' : '' ?> <?= (int)$selectedVariant['id'] === (int)$v['id'] ? 'selected' : '' ?>>
                  <?= e($v['variant_name'] . ($v['size_label'] && !str_contains($v['variant_name'], $v['size_label']) ? ' · ' . $v['size_label'] : '')) ?>
                  <?= $v['available'] === 0 ? '(Hết hàng)' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label for="tv2-qty" class="block font-semibold mb-2">Số lượng</label>
            <input type="number" id="tv2-qty" name="quantity" value="1" min="1" max="99" required class="w-28 rounded-xl border border-orange-200 px-3 py-2">
          </div>
          <button id="tv2-add" type="submit" class="w-full rounded-xl bg-orange-500 text-white font-bold py-3 hover:bg-orange-600 disabled:opacity-50">Thêm vào giỏ hàng</button>
        </form>
        <p class="text-xs mt-3 text-stone-500">Số lượng và giá cuối cùng được hệ thống giỏ hàng kiểm tra lại khi thêm.</p>
      <?php endif; ?>
    </div>
  </div>
  <?php if (!empty($product['description'])): ?>
    <div class="mt-10 rounded-2xl bg-white border border-orange-100 p-6"><h2 class="text-xl font-bold mb-3">Mô tả sản phẩm</h2><p class="whitespace-pre-line text-stone-700"><?= e($product['description']) ?></p></div>
  <?php endif; ?>
  <?php if (!empty($product['size_guide'])): ?>
    <div class="mt-5 rounded-2xl bg-white border border-orange-100 p-6"><h2 class="text-xl font-bold mb-3">Hướng dẫn chọn cỡ</h2><p class="whitespace-pre-line text-stone-700"><?= e($product['size_guide']) ?></p></div>
  <?php endif; ?>
</section>
<?php if ($first): ?>
<script>
(() => {
  const variants = <?= json_encode(array_values(array_map(static fn($v) => [
      'id' => $v['id'], 'price' => $v['selling_price'], 'available' => $v['available'],
      'image' => $toPhotoUrl($v['image'])
  ], $variants)), JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;
  const select = document.getElementById('tv2-variant');
  const qty = document.getElementById('tv2-qty');
  const button = document.getElementById('tv2-add');
  const price = document.getElementById('tv2-price');
  const stock = document.getElementById('tv2-stock');
  function refresh() {
    const v = variants.find(x => String(x.id) === select.value);
    if (!v) { price.textContent = 'Không có biến thể'; stock.textContent = ''; button.disabled = true; return; }
    price.textContent = new Intl.NumberFormat('vi-VN').format(v.price) + 'đ';
    stock.textContent = v.available === null ? 'Chưa cập nhật kho' : (v.available > 0 ? `Còn ${v.available} sản phẩm` : 'Hết hàng');
    const max = v.available === null ? 99 : Math.min(99, v.available);
    qty.max = String(Math.max(1, max));
    if (Number(qty.value) > max) qty.value = String(Math.max(1, max));
    button.disabled = max <= 0;
    const image = document.getElementById('tv2-main-photo');
    if (image && v.image) image.src = v.image;
  }
  select.addEventListener('change', refresh);
  refresh();
})();
</script>
<?php endif; ?>
