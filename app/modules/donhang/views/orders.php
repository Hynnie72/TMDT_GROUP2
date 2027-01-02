<?php $input = 'px-3.5 py-2 rounded-full border border-orange-100 text-sm';
$btn = 'px-3.5 py-1.5 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-xs font-semibold';
$label = fn($s) => e(DonHang::LABEL[$s] ?? $s); ?>
<h1 class="text-2xl font-bold mb-4"><?= e($title) ?></h1>
<?php if ($mode === 'lookup'): ?><form method="post" class="flex flex-wrap gap-2 mb-4"><?= csrf_field() ?><input class="<?= $input ?>" name="code" placeholder="Mã đơn" required><input class="<?= $input ?>" name="phone" placeholder="Số điện thoại" required><button class="<?= $btn ?>">Tra cứu</button></form><?php endif ?>
<?php if ($mode === 'staff'): ?>
<form method="get" action="<?= e(url('/quan-ly/don-hang')) ?>" class="flex flex-wrap gap-2 mb-3"><input class="<?= $input ?>" name="q" value="<?= e($_GET['q'] ?? '') ?>" placeholder="Mã đơn, SĐT, tên khách"><input type="hidden" name="status" value="<?= e($_GET['status'] ?? '') ?>"><button class="<?= $btn ?>">Tìm</button><a class="<?= $btn ?>" href="<?= e(url('/quan-ly/don-hang/tao')) ?>">Tạo đơn hộ</a></form>
<div class="flex flex-wrap gap-2 mb-4"><?php $curQ = trim((string) ($_GET['q'] ?? '')); $curS = (string) ($_GET['status'] ?? ''); foreach (['' => 'Tất cả'] + DonHang::LABEL as $k => $v): $qs = http_build_query(array_filter(['status' => $k, 'q' => $curQ], fn($x) => $x !== '')); ?><a class="px-3.5 py-1.5 rounded-full text-xs font-semibold <?= $curS === $k ? 'bg-paw-orange text-white' : 'bg-stone-100 text-paw-muted hover:bg-stone-200' ?>" href="<?= e(url('/quan-ly/don-hang') . ($qs ? '?' . $qs : '')) ?>"><?= e($v) ?></a><?php endforeach ?></div>
<?php endif ?>
<?php if (!$orders): ?><p class="text-paw-muted">Chưa có đơn nào.</p><?php endif ?>
<div class="space-y-3"><?php foreach ($orders as $o): ?>
<div class="rounded-3xl bg-white border border-orange-100 p-5 shadow-sm">
  <div class="flex justify-between gap-2"><b><?= e($o['order_code']) ?></b><span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold"><?= $label($o['order_status']) ?></span></div>
  <p class="text-xs text-paw-muted"><?= e($o['created_at']) ?> <?= e($o['tracking_code']) ?></p>
  <?php foreach ($o['items'] as $i): ?><p class="text-sm"><?= e($i['product_name'] . ' ' . $i['variant_label']) ?> × <?= (int) $i['quantity'] ?></p><?php endforeach ?>
  <p class="font-semibold"><?= format_money($o['total_amount']) ?></p>
  <?php if ($mode === 'staff'): ?><p class="text-sm"><?= e($o['recipient_name'] . ' · ' . $o['recipient_phone'] . ' · ' . $o['shipping_address']) ?></p>
    <?php if ($o['failed_reason']): ?><p class="text-sm text-amber-700">Lý do giao thất bại: <?= e($o['failed_reason']) ?></p><?php endif ?>
    <div class="flex flex-wrap gap-2 mt-2"><?php if (!in_array($o['order_status'], ['pending', 'cancelled'], true)): ?><a class="<?= $btn ?>" target="_blank" href="<?= e(url('/quan-ly/don-hang/in') . '?id=' . (int) $o['id']) ?>">In phiếu</a><?php endif ?><?php foreach (DonHang::NEXT[$o['order_status']] ?? [] as $to): ?>
      <form method="post" action="<?= e(url('/quan-ly/don-hang')) ?>" class="flex gap-2"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $o['id'] ?>">
      <?php if ($to === 'delivery_failed'): ?><input class="<?= $input ?>" name="reason" placeholder="Lý do" required><?php endif ?>
      <button class="<?= $btn ?>" name="to" value="<?= e($to) ?>">→ <?= $label($to) ?></button></form><?php endforeach ?></div>
  <?php elseif ($mode === 'mine'): ?><form method="post" action="<?= e(url('/don-hang/mua-lai')) ?>" class="mt-2"><?= csrf_field() ?><button class="<?= $btn ?>" name="id" value="<?= (int) $o['id'] ?>">Mua lại</button></form><?php endif ?>
</div><?php endforeach ?></div>
