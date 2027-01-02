<!doctype html>
<html lang="vi">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Phiếu <?= e($o['order_code']) ?></title>
<style>
body{font-family:Arial,sans-serif;max-width:600px;margin:20px auto;padding:0 12px;color:#000}
table{width:100%;border-collapse:collapse}th,td{border:1px solid #000;padding:6px;text-align:left}
.num{text-align:right}@media print{button{display:none}}
</style>
</head>
<body>
<h2>PawHome - Phiếu giao hàng</h2>
<p><b>Mã đơn:</b> <?= e($o['order_code']) ?><br><b>Ngày đặt:</b> <?= e($o['created_at']) ?>
<?php if ($o['tracking_code']): ?><br><b>Mã vận đơn:</b> <?= e($o['tracking_code']) ?><?php endif ?></p>
<p><b>Người nhận:</b> <?= e($o['recipient_name']) ?><br><b>SĐT:</b> <?= e($o['recipient_phone']) ?><br><b>Địa chỉ:</b> <?= e($o['shipping_address']) ?></p>
<table>
<tr><th>Sản phẩm</th><th class="num">SL</th><th class="num">Đơn giá</th><th class="num">Thành tiền</th></tr>
<?php foreach ($o['items'] as $i): ?>
<tr><td><?= e($i['product_name'] . ' ' . $i['variant_label']) ?></td><td class="num"><?= (int) $i['quantity'] ?></td><td class="num"><?= format_money($i['unit_price']) ?></td><td class="num"><?= format_money($i['line_total']) ?></td></tr>
<?php endforeach ?>
</table>
<p class="num">Tổng đơn (gồm phí ship, giảm giá): <?= format_money($o['total_amount']) ?><br>
<b>Cần thu: <?= format_money($o['payment_status'] === 'paid' ? 0 : $o['total_amount']) ?></b></p>
<button onclick="window.print()">In phiếu</button>
</body>
</html>
