<section class="max-w-2xl mx-auto px-4 py-10">
  <h1 class="font-display font-extrabold text-2xl sm:text-3xl text-paw-ink">Chạy thử VNPay Sandbox</h1>
  <p class="text-sm text-paw-muted mt-2">Trang dành cho TV4 kiểm tra mã thử nghiệm trong <code>.env</code>. Chỉ hiển thị khi <code>APP_DEBUG=true</code>.</p>

  <div class="mt-6 rounded-2xl bg-white border border-orange-100 shadow-sm p-5">
    <h2 class="font-semibold text-paw-ink mb-3">1. Cấu hình hiện tại</h2>
    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-y-2 text-sm">
      <dt class="text-paw-muted">Trạng thái</dt>
      <dd class="sm:col-span-2">
        <?php if ($configured): ?>
          <span class="inline-block px-2.5 py-0.5 rounded-full bg-green-100 text-green-700 font-semibold">Đã cấu hình</span>
        <?php else: ?>
          <span class="inline-block px-2.5 py-0.5 rounded-full bg-red-100 text-red-700 font-semibold">Chưa cấu hình</span>
        <?php endif; ?>
        <?php if (!$is_sandbox): ?>
          <span class="inline-block px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-700 font-semibold ml-1">Không phải sandbox!</span>
        <?php endif; ?>
      </dd>
      <dt class="text-paw-muted">VNPAY_TMN_CODE</dt>
      <dd class="sm:col-span-2 font-mono"><?= e($tmn_code) ?></dd>
      <dt class="text-paw-muted">VNPAY_HASH_SECRET</dt>
      <dd class="sm:col-span-2 font-mono"><?= e($hash_secret) ?></dd>
      <dt class="text-paw-muted">VNPAY_URL</dt>
      <dd class="sm:col-span-2 font-mono break-all"><?= e($pay_url) ?></dd>
      <dt class="text-paw-muted">VNPAY_RETURN_URL</dt>
      <dd class="sm:col-span-2 font-mono break-all"><?= e($return_url) ?></dd>
    </dl>
  </div>

  <div class="mt-6 rounded-2xl bg-white border border-orange-100 shadow-sm p-5">
    <h2 class="font-semibold text-paw-ink mb-3">2. Tạo giao dịch thử</h2>
    <form method="post" action="<?= e(url('/thanh-toan/vnpay-test')) ?>" class="space-y-4">
      <?= csrf_field() ?>
      <label class="block text-sm">
        <span class="text-paw-muted">Số tiền (VND)</span>
        <input type="number" name="amount" value="10000" min="10000" max="50000000" step="1000" required
               class="mt-1 w-full h-11 px-4 rounded-xl border border-orange-200 focus:outline-none focus:ring-2 focus:ring-paw-orange/40">
      </label>
      <label class="block text-sm">
        <span class="text-paw-muted">Phương thức</span>
        <select name="bank_code" class="mt-1 w-full h-11 px-4 rounded-xl border border-orange-200 bg-white">
          <option value="">Để khách chọn trên cổng VNPay</option>
          <option value="NCB">Thẻ nội địa NCB (thẻ test)</option>
          <option value="VNBANK">Thẻ ATM / Tài khoản ngân hàng</option>
          <option value="VNPAYQR">Quét mã VNPAY-QR</option>
          <option value="INTCARD">Thẻ quốc tế</option>
        </select>
      </label>
      <button type="submit" <?= $configured ? '' : 'disabled' ?>
              class="px-6 py-2.5 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold shadow-sm transition disabled:opacity-50 disabled:cursor-not-allowed">
        Thanh toán thử qua VNPay
      </button>
    </form>
  </div>

  <div class="mt-6 rounded-2xl bg-paw-orange-soft border border-orange-100 p-5 text-sm">
    <h2 class="font-semibold text-paw-ink mb-2">3. Thẻ test ngân hàng NCB (sandbox)</h2>
    <ul class="space-y-1 font-mono">
      <li>Số thẻ: 9704198526191432198</li>
      <li>Tên chủ thẻ: NGUYEN VAN A</li>
      <li>Ngày phát hành: 07/15</li>
      <li>Mật khẩu OTP: 123456</li>
    </ul>
  </div>
</section>
