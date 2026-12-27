<?php $input = 'px-3.5 py-2 rounded-full border border-orange-100 text-sm';
$btn = 'px-3.5 py-2 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold'; ?>
<h1 class="text-2xl font-bold mb-4"><?= e($title) ?></h1>
<div class="rounded-3xl bg-white border border-orange-100 p-5 shadow-sm">
<?php if ($mode === 'create'): ?>
<form method="post" class="space-y-3"><?= csrf_field() ?><div class="flex flex-wrap gap-2"><input class="<?= $input ?>" name="name" placeholder="Tên khách" required><input class="<?= $input ?>" name="phone" placeholder="SĐT" required><input class="<?= $input ?>" name="address" placeholder="Địa chỉ" required></div>
<?php foreach ($variants as $v): ?><p class="text-sm"><input class="<?= $input ?> w-24" type="number" min="0" name="qty[<?= (int) $v['id'] ?>]"> <?= e($v['name'] . ' - ' . $v['variant_name']) ?></p><?php endforeach ?><button class="<?= $btn ?>">Tạo đơn</button></form>
<?php else: ?>
<form method="post" class="flex flex-wrap gap-2 mb-4"><?= csrf_field() ?><select class="<?= $input ?>" name="type"><option value="receipt">Nhập kho</option><option value="adjust">Điều chỉnh (hỏng/mất nhập số âm)</option></select>
<select class="<?= $input ?>" name="variant_id"><?php foreach ($variants as $v): ?><option value="<?= (int) $v['id'] ?>"><?= e($v['name'] . ' - ' . $v['variant_name']) ?></option><?php endforeach ?></select>
<input class="<?= $input ?>" type="number" name="qty" placeholder="Số lượng" required><input class="<?= $input ?>" type="number" min="0" name="cost" placeholder="Giá nhập"><input class="<?= $input ?>" name="supplier" placeholder="Nhà cung cấp"><input class="<?= $input ?>" name="note" placeholder="Ghi chú"><button class="<?= $btn ?>">Lưu</button></form>
<div class="overflow-x-auto"><table class="w-full text-sm"><tr class="text-left"><th>Sản phẩm</th><th>Tồn</th><th>Đang giữ</th><th>Bán được</th></tr>
<?php foreach ($variants as $v): ?><tr class="border-t border-orange-100"><td class="py-2"><?= e($v['name'] . ' - ' . $v['variant_name']) ?></td><td><?= (int) $v['on_hand'] ?></td><td><?= (int) $v['held'] ?></td><td><?= (int) $v['on_hand'] - (int) $v['held'] ?></td></tr><?php endforeach ?></table></div>
<?php endif ?>
</div>
