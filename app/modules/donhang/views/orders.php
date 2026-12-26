<h1><?= e($title) ?></h1>
<?php if ($mode === 'lookup'): ?><form method="post"><?= csrf_field() ?><input name="code" placeholder="Mã đơn" required> <input name="phone" placeholder="Số điện thoại" required> <button>Tra cứu</button></form><?php endif ?>
<?php if ($mode === 'staff'): ?><p><a href="<?= e(url('/quan-ly/don-hang/tao')) ?>">Tạo đơn hộ</a> · <a href="<?= e(url('/quan-ly/don-hang')) ?>">Tất cả</a>
<?php foreach (DonHang::LABEL as $k => $v): ?> · <a href="<?= e(url('/quan-ly/don-hang') . '?status=' . $k) ?>"><?= $v ?></a><?php endforeach ?></p><?php endif ?>
<?php if (!$orders): ?><p>Chưa có đơn nào.</p><?php endif ?>
<div style="overflow-x:auto"><table style="width:100%"><?php foreach ($orders as $o): ?><tr style="border-top:1px solid #ddd">
<td><b><?= e($o['order_code']) ?></b><br><?= e($o['created_at']) ?></td>
<td><?php foreach ($o['items'] as $i): ?><?= e($i['product_name'] . ' ' . $i['variant_label']) ?> × <?= (int) $i['quantity'] ?><br><?php endforeach ?><?= format_money($o['total_amount']) ?></td>
<?php if ($mode === 'staff'): ?><td><?= e($o['recipient_name']) ?><br><?= e($o['recipient_phone']) ?><br><?= e($o['shipping_address']) ?></td><?php endif ?>
<td><?= DonHang::LABEL[$o['order_status']] ?><br><?= e($o['tracking_code']) ?></td>
<td><?php if ($mode === 'staff'): foreach (DonHang::NEXT[$o['order_status']] ?? [] as $to): ?>
<form method="post" action="<?= e(url('/quan-ly/don-hang')) ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $o['id'] ?>"><button name="to" value="<?= $to ?>">→ <?= DonHang::LABEL[$to] ?></button></form>
<?php endforeach; elseif ($mode === 'mine'): ?><form method="post" action="<?= e(url('/don-cua-toi/mua-lai')) ?>"><?= csrf_field() ?><button name="id" value="<?= (int) $o['id'] ?>">Mua lại</button></form><?php endif ?></td>
</tr><?php endforeach ?></table></div>
