<?php $editing = is_array($edit); ?>
<div class="space-y-5">
  <div class="flex flex-wrap gap-3 items-center justify-between">
    <p class="text-stone-600">Thêm, sửa, ẩn/hiện sản phẩm. Sản phẩm mới cần biến thể để xuất hiện trên trang khách.</p>
    <a class="text-orange-600 font-bold" href="<?= e(url('/admin/nhom-hang')) ?>">Quản lý nhóm hàng →</a>
  </div>
  <div class="bg-white rounded-2xl p-5 shadow-sm border border-orange-100">
    <h2 class="text-lg font-bold mb-4"><?= $editing ? 'Sửa sản phẩm #'.(int)$edit['id'] : 'Thêm sản phẩm' ?></h2>
    <form method="post" action="<?= e(url('/admin/san-pham/luu')) ?>" class="grid md:grid-cols-2 gap-3">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $editing ? (int)$edit['id'] : 0 ?>">
      <label class="block">Tên sản phẩm <input required maxlength="255" name="name" value="<?= e((string)($edit['name']??'')) ?>" class="w-full border rounded-xl p-2"></label>
      <label class="block">Slug (để trống sẽ tạo từ tên) <input maxlength="255" name="slug" value="<?= e((string)($edit['slug']??'')) ?>" class="w-full border rounded-xl p-2"></label>
      <label class="block">Nhóm hàng <select required name="category_id" class="w-full border rounded-xl p-2">
       <option value="">Chọn nhóm</option><?php foreach($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)($edit['category_id']??0)===(int)$c['id']?'selected':'' ?>><?= e($c['name']) ?><?= $c['is_active']?'':' (đang ẩn)' ?></option><?php endforeach ?>
      </select></label>
      <label class="block">Dành cho <select name="species" class="w-full border rounded-xl p-2"><?php foreach(['both'=>'Chó và mèo','dog'=>'Chó','cat'=>'Mèo'] as $val=>$label): ?><option value="<?= $val ?>" <?= ($edit['species']??'both')===$val?'selected':'' ?>><?= $label ?></option><?php endforeach ?></select></label>
      <label class="md:col-span-2">Mô tả ngắn <input name="short_description" maxlength="500" value="<?= e((string)($edit['short_description']??'')) ?>" class="w-full border rounded-xl p-2"></label>
      <label class="md:col-span-2">Mô tả chi tiết <textarea name="description" rows="3" class="w-full border rounded-xl p-2"><?= e((string)($edit['description']??'')) ?></textarea></label>
      <label class="md:col-span-2">Đường dẫn ảnh (tùy chọn) <input name="primary_image" maxlength="500" value="<?= e((string)($edit['primary_image']??'')) ?>" class="w-full border rounded-xl p-2"></label>
      <div class="md:col-span-2 flex gap-3 items-center"><button class="bg-orange-500 text-white font-bold px-5 py-2 rounded-xl">Lưu sản phẩm</button><a href="<?= e(url('/admin/san-pham')) ?>">Thêm mới / Hủy sửa</a></div>
    </form>
  </div>
  <?php if($editing): ?>
  <div class="bg-white rounded-2xl p-5 border border-orange-100 space-y-3">
    <h2 class="text-lg font-bold">Biến thể của <?= e($edit['name']) ?></h2>
    <p class="text-sm text-stone-600">Sản phẩm mới mặc định ẩn. Thêm ít nhất một biến thể với giá, rồi bật hiển thị ở danh sách bên dưới.</p>
    <form method="post" action="<?= e(url('/admin/san-pham/'.(int)$edit['id'].'/bien-the')) ?>" class="grid grid-cols-2 md:grid-cols-5 gap-2 items-end">
      <?= csrf_field() ?>
      <label>SKU<input required name="sku" maxlength="80" class="w-full border rounded-xl p-2" placeholder="TV2-NEW-01"></label>
      <label>Cỡ<input name="size_label" maxlength="50" class="w-full border rounded-xl p-2" placeholder="M / 5kg"></label>
      <label>Giá (VNĐ)<input required type="number" min="0" step="1" name="price" class="w-full border rounded-xl p-2"></label>
      <label>Tồn kho ban đầu<input required type="number" min="0" step="1" name="stock" value="0" class="w-full border rounded-xl p-2"></label>
      <button class="rounded-xl bg-teal-600 text-white px-3 py-2">Thêm biến thể</button>
    </form>
    <div class="text-sm text-stone-700"><?php if(!$variants): ?>Chưa có biến thể.<?php else: foreach($variants as $v): ?><p><?= e($v['sku']) ?> · <?= e((string)$v['size_label']) ?> · <?= number_format((float)$v['price'],0,',','.') ?>đ · Kho <?= isset($v['on_hand']) ? (int)$v['on_hand'] : 'chưa có dữ liệu' ?></p><?php endforeach; endif ?></div>
  </div>
  <?php endif ?>
  <div class="bg-white rounded-2xl p-5 border border-orange-100 overflow-x-auto">
    <h2 class="font-bold text-lg mb-3">Danh sách sản phẩm (100 sản phẩm mới nhất)</h2>
    <table class="w-full text-sm"><thead><tr class="border-b text-left"><th class="p-2">Tên</th><th class="p-2">Nhóm hàng</th><th class="p-2">Biến thể</th><th class="p-2">Trạng thái</th><th class="p-2">Thao tác</th></tr></thead><tbody>
    <?php foreach($products as $p): ?><tr class="border-b">
      <td class="p-2 font-medium"><?= e($p['name']) ?></td><td class="p-2"><?= e($p['category_name']) ?></td><td class="p-2"><?= (int)$p['variant_count'] ?></td><td class="p-2"><?= $p['is_active']?'Đang hiện':'Đang ẩn' ?></td>
      <td class="p-2"><div class="flex gap-3"><a class="text-orange-600" href="<?= e(url('/admin/san-pham?edit='.(int)$p['id'])) ?>">Sửa</a>
      <form method="post" action="<?= e(url('/admin/san-pham/'.(int)$p['id'].'/an-hien')) ?>"><?= csrf_field() ?><button class="text-teal-700" type="submit"><?= $p['is_active']?'Ẩn':'Hiện' ?></button></form></div></td>
    </tr><?php endforeach ?></tbody></table>
  </div>
</div>
