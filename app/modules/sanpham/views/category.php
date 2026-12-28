<?php
$basePath = $category ? '/danh-muc/' . $category['slug'] : '/danh-muc';
$queryWith = static function (array $extra = []) use ($filters, $basePath): string {
    $args = array_merge(array_filter($filters, static fn($v) => $v !== '' && $v !== null && $v !== 'newest'), $extra);
    $args = array_filter($args, static fn($v) => $v !== '' && $v !== null);
    unset($args['category_id']);
    return url($basePath) . ($args ? '?' . http_build_query($args) : '');
};
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-10">
  <div class="mb-8">
    <h1 class="font-display font-extrabold text-3xl md:text-4xl"><?= e($category['name'] ?? 'Tất cả sản phẩm') ?></h1>
    <?php if (!empty($category['description'])): ?><p class="text-stone-600 mt-2"><?= e($category['description']) ?></p><?php endif; ?>
  </div>
  <div class="grid lg:grid-cols-[250px_1fr] gap-8">
    <aside>
      <form method="get" action="<?= e(url($basePath)) ?>" class="rounded-2xl border border-orange-100 bg-white p-5 space-y-4">
        <h2 class="font-extrabold text-lg">Lọc sản phẩm</h2>
        <label class="block text-sm font-semibold">Tìm tên sản phẩm
          <input name="q" value="<?= e((string)$filters['q']) ?>" class="mt-2 w-full border border-orange-200 rounded-xl px-3 py-2" placeholder="Ví dụ: cat ve sinh">
        </label>
        <label class="block text-sm font-semibold">Dành cho
          <select name="species" class="mt-2 w-full border border-orange-200 rounded-xl px-3 py-2">
            <?php foreach ([''=>'Tất cả','dog'=>'Chó','cat'=>'Mèo'] as $val => $label): ?>
              <option value="<?= e($val) ?>" <?= $filters['species'] === $val ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="block text-sm font-semibold">Cỡ (S, M, L...)
          <input name="size" value="<?= e((string)$filters['size']) ?>" maxlength="50" class="mt-2 w-full border border-orange-200 rounded-xl px-3 py-2" placeholder="Ví dụ: M">
        </label>
        <div class="grid grid-cols-2 gap-2">
          <label class="block text-sm font-semibold">Giá từ
            <input type="number" name="min_price" min="0" step="1000" value="<?= e((string)$filters['min_price']) ?>" class="mt-2 w-full border border-orange-200 rounded-xl px-3 py-2" placeholder="0">
          </label>
          <label class="block text-sm font-semibold">Đến
            <input type="number" name="max_price" min="0" step="1000" value="<?= e((string)$filters['max_price']) ?>" class="mt-2 w-full border border-orange-200 rounded-xl px-3 py-2" placeholder="500000">
          </label>
        </div>
        <label class="flex items-center gap-2 text-sm font-semibold cursor-pointer">
          <input type="checkbox" name="in_stock" value="1" <?= !empty($filters['in_stock']) ? 'checked' : '' ?> class="h-4 w-4 accent-orange-500">
          <span>Chỉ hiện sản phẩm còn hàng</span>
        </label>
        <label class="block text-sm font-semibold">Sắp xếp
          <select name="sort" class="mt-2 w-full border border-orange-200 rounded-xl px-3 py-2">
            <?php foreach (['newest'=>'Mới nhất','price_asc'=>'Giá tăng dần','price_desc'=>'Giá giảm dần','name'=>'Tên A–Z'] as $val=>$label): ?>
              <option value="<?= e($val) ?>" <?= $filters['sort'] === $val ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <button class="w-full rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white font-bold py-3">Áp dụng bộ lọc</button>
        <a href="<?= e(url($basePath)) ?>" class="block text-center text-sm text-stone-600 hover:underline">Xóa bộ lọc</a>
      </form>
      <div class="mt-5 rounded-2xl border border-orange-100 bg-white p-5">
        <h2 class="font-bold mb-3">Nhóm hàng</h2>
        <div class="space-y-2"><a class="block text-sm hover:text-paw-orange" href="<?= e(url('/danh-muc')) ?>">Tất cả</a>
        <?php foreach ($categories as $cat): ?><a class="block text-sm hover:text-paw-orange <?= ($category['id'] ?? 0) == $cat['id'] ? 'text-paw-orange font-bold' : '' ?>" href="<?= e(url('/danh-muc/' . $cat['slug'])) ?>"><?= e($cat['name']) ?> (<?= (int)$cat['product_count'] ?>)</a><?php endforeach; ?>
        </div>
      </div>
    </aside>
    <div>
      <div class="flex flex-wrap justify-between gap-3 items-center mb-5"><p class="text-stone-600">Có <strong><?= (int)$result['total'] ?></strong> sản phẩm phù hợp</p><span class="text-sm text-stone-500">Trang <?= (int)$result['page'] ?>/<?= (int)$result['pages'] ?></span></div>
      <?php if (!$result['products']): ?>
        <div class="bg-white border border-orange-100 rounded-2xl p-10 text-center"><p class="text-5xl">🔎</p><h2 class="font-bold text-lg mt-4">Chưa tìm thấy sản phẩm</h2><p class="text-stone-500 mt-2">Hãy thử đổi từ khóa, cỡ hoặc khoảng giá.</p><a class="inline-block text-paw-orange mt-4 font-bold" href="<?= e(url($basePath)) ?>">Xóa bộ lọc</a></div>
      <?php else: ?>
        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
          <?php foreach ($result['products'] as $product) require __DIR__ . '/_product_card.php'; ?>
        </div>
        <?php if ($result['pages'] > 1): ?>
          <nav aria-label="Phân trang" class="flex flex-wrap justify-center gap-2 mt-8">
            <?php for ($page = 1; $page <= $result['pages']; $page++): ?>
              <a href="<?= e($queryWith(['page'=>$page])) ?>" class="min-w-10 h-10 inline-flex items-center justify-center rounded-xl border <?= $result['page'] === $page ? 'bg-paw-orange text-white border-paw-orange' : 'bg-white border-orange-200' ?>"><?= $page ?></a>
            <?php endfor; ?>
          </nav>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
