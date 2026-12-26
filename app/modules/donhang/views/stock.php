<h1><?= e($title) ?></h1>
<?php if ($mode === 'create'): ?>
<form method="post"><?= csrf_field() ?><p><input name="name" placeholder="Tên khách" required> <input name="phone" placeholder="SĐT" required> <input name="address" placeholder="Địa chỉ" required></p>
<?php foreach ($variants as $v): ?><p><input type="number" min="0" name="qty[<?= (int) $v['id'] ?>]" style="width:70px"> <?= e($v['name'] . ' - ' . $v['variant_name']) ?></p><?php endforeach ?><button>Tạo đơn</button></form>
<?php else: ?>
<form method="post"><?= csrf_field() ?><select name="variant_id"><?php foreach ($variants as $v): ?><option value="<?= (int) $v['id'] ?>"><?= e($v['name'] . ' - ' . $v['variant_name']) ?></option><?php endforeach ?></select>
<input type="number" min="1" name="qty" placeholder="Số lượng" required> <input type="number" min="0" name="cost" placeholder="Giá nhập"> <input name="supplier" placeholder="Nhà cung cấp" required> <button>Nhập kho</button></form>
<table style="width:100%"><tr><th>Sản phẩm</th><th>Tồn</th><th>Đang giữ</th></tr>
<?php foreach ($variants as $v): ?><tr><td><?= e($v['name'] . ' - ' . $v['variant_name']) ?></td><td><?= (int) $v['on_hand'] ?></td><td><?= (int) $v['held'] ?></td></tr><?php endforeach ?></table>
<?php endif ?>
