<section class="max-w-xl mx-auto px-4 py-12 text-center">
  <?php if ($success): ?>
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-green-100 text-green-600 text-4xl mb-4">✓</div>
    <h1 class="font-display font-extrabold text-2xl text-paw-ink">Thanh toán thành công</h1>
  <?php else: ?>
    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-red-100 text-red-600 text-4xl mb-4">✕</div>
    <h1 class="font-display font-extrabold text-2xl text-paw-ink">Thanh toán chưa thành công</h1>
  <?php endif; ?>
  <p class="text-sm text-paw-muted mt-2"><?= e($message) ?></p>

  <div class="mt-6 rounded-2xl bg-white border border-orange-100 shadow-sm p-5 text-left text-sm">
    <dl class="grid grid-cols-2 gap-y-2">
      <dt class="text-paw-muted">Mã giao dịch</dt><dd class="font-mono break-all"><?= e($txn_ref) ?></dd>
      <dt class="text-paw-muted">Số tiền</dt><dd><?= e(format_money($amount)) ?></dd>
      <dt class="text-paw-muted">Ngân hàng</dt><dd><?= e($bank_code ?: '—') ?></dd>
      <dt class="text-paw-muted">Mã GD VNPay</dt><dd class="font-mono"><?= e($txn_no ?: '—') ?></dd>
      <dt class="text-paw-muted">Thời gian</dt>
      <dd><?= e($pay_date !== '' && ($d = DateTime::createFromFormat('YmdHis', $pay_date)) ? $d->format('d/m/Y H:i:s') : '—') ?></dd>
      <dt class="text-paw-muted">Mã phản hồi</dt><dd class="font-mono"><?= e($resp_code) ?></dd>
      <dt class="text-paw-muted">Chữ ký</dt>
      <dd><?= $valid ? '<span class="text-green-700 font-semibold">Hợp lệ</span>' : '<span class="text-red-700 font-semibold">Không hợp lệ</span>' ?></dd>
    </dl>
  </div>

  <div class="mt-6 flex flex-wrap justify-center gap-3">
    <?php if ($is_test): ?>
      <a href="<?= e(url('/thanh-toan/vnpay-test')) ?>" class="px-6 py-2.5 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold">Chạy thử lần nữa</a>
    <?php endif; ?>
    <a href="<?= e(url('/')) ?>" class="px-6 py-2.5 rounded-full bg-white border border-orange-200 hover:bg-paw-orange-soft text-paw-ink text-sm font-semibold">Về trang chủ</a>
  </div>
</section>
