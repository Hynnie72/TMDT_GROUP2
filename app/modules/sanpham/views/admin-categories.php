<?php $editing=is_array($edit); ?>
<div class="space-y-5">
  <a class="text-orange-600 font-bold" href="<?= e(url('/admin/san-pham')) ?>">← Quản lý sản phẩm</a>
  <div class="bg-white border border-orange-100 rounded-2xl p-5">
    <h2 class="font-bold text-lg mb-4"><?= $editing?'Sửa nhóm hàng':'Thêm nhóm hàng' ?></h2>
    <form method="post" action="<?= e(url('/admin/nhom-hang/luu')) ?>" class="space-y-3">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
      <label class="block">Tên nhóm hàng<input required maxlength="150" name="name" value="<?= e((string)($edit['name']??'')) ?>" class="block w-full border rounded-xl p-2"></label>
      <label class="block">Slug (để trống tự tạo)<input name="slug" maxlength="180" value="<?= e((string)($edit['slug']??'')) ?>" class="block w-full border rounded-xl p-2"></label>
      <label class="block">Mô tả<textarea name="description" class="block w-full border rounded-xl p-2"><?= e((string)($edit['description']??'')) ?></textarea></label>
      <label class="block">Hướng dẫn chọn cỡ<textarea name="size_guide" class="block w-full border rounded-xl p-2"><?= e((string)($edit['size_guide']??'')) ?></textarea></label>
      <label class="block">Thứ tự<input type="number" min="0" step="1" name="sort_order" value="<?= (int)($edit['sort_order']??0) ?>" class="block w-28 border rounded-xl p-2"></label>
      <button class="bg-orange-500 text-white font-bold px-5 py-2 rounded-xl">Lưu nhóm hàng</button>
      <a href="<?= e(url('/admin/nhom-hang')) ?>" class="ml-3">Thêm mới / Hủy sửa</a>
    </form>
  </div>
  <div class="bg-white border border-orange-100 rounded-2xl p-5 overflow-x-auto">
    <h2 class="font-bold text-lg mb-3">Danh sách nhóm hàng</h2>
    <table class="w-full text-sm"><thead><tr class="border-b text-left"><th class="p-2">Tên</th><th class="p-2">Số sản phẩm</th><th class="p-2">Trạng thái</th><th class="p-2">Thao tác</th></tr></thead><tbody>
    <?php foreach($categories as $c): ?><tr class="border-b"><td class="p-2"><?= e($c['name']) ?></td><td class="p-2"><?= (int)$c['product_count'] ?></td><td class="p-2"><?= $c['is_active']?'Đang hiện':'Đang ẩn' ?></td><td class="p-2">
      <div class="flex gap-3"><a class="text-orange-600" href="<?= e(url('/admin/nhom-hang?edit='.(int)$c['id'])) ?>">Sửa</a>
      <form method="post" action="<?= e(url('/admin/nhom-hang/'.(int)$c['id'].'/an-hien')) ?>"><?= csrf_field() ?><button class="text-teal-700" type="submit"><?= $c['is_active']?'Ẩn':'Hiện' ?></button></form></div>
    </td></tr><?php endforeach ?></tbody></table>
  </div>
</div>
