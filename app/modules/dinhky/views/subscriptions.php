<?php
/** @var int|null $userId */
/** @var array<int, array<string, mixed>> $variants */
/** @var array<int, array<string, mixed>> $addresses */
/** @var array<int, array<string, mixed>> $subscriptions */
?>
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
  <div class="rounded-3xl bg-white border border-orange-100 shadow-sm p-6 sm:p-8">
    <p class="text-xs font-bold uppercase tracking-wide text-paw-orange">Tiện lợi cho thú cưng</p>
    <h1 class="font-display font-black text-3xl text-paw-ink mt-2">Gói giao định kỳ</h1>
    <p class="text-paw-muted mt-2">Chọn sản phẩm, chu kỳ giao và địa chỉ. Chu kỳ dài hơn nhận mức ưu đãi cao hơn.</p>
    <div class="grid md:grid-cols-3 gap-3 mt-5 text-sm">
      <div class="rounded-2xl bg-paw-cream p-4"><b>Mỗi 2 tuần</b><p class="text-paw-muted mt-1">Giảm 5%</p></div>
      <div class="rounded-2xl bg-paw-cream p-4"><b>Mỗi 4 tuần</b><p class="text-paw-muted mt-1">Giảm 7,5%</p></div>
      <div class="rounded-2xl bg-paw-cream p-4"><b>Mỗi 6 tuần</b><p class="text-paw-muted mt-1">Giảm 10%</p></div>
    </div>
  </div>

  <?php if (!$userId): ?>
    <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
      Đăng nhập và lưu địa chỉ giao hàng trước khi đăng ký gói.
      <a class="font-semibold underline" href="<?= e(url('/dang-nhap')) ?>">Đăng nhập</a>
    </div>
  <?php elseif (!$addresses): ?>
    <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
      Bạn cần thêm địa chỉ giao hàng trong <a class="font-semibold underline" href="<?= e(url('/tai-khoan')) ?>">Tài khoản</a> trước.
    </div>
  <?php elseif (!$variants): ?>
    <div class="mt-6 rounded-2xl border border-stone-200 bg-white p-5 text-sm text-paw-muted">
      Hiện chưa có sản phẩm đủ điều kiện giao định kỳ.
    </div>
  <?php else: ?>
    <form method="post" action="<?= e(url('/goi-dinh-ky')) ?>" class="mt-6 rounded-3xl bg-white border border-stone-200 shadow-sm p-5 sm:p-7 space-y-4">
      <?= csrf_field() ?>
      <h2 class="font-bold text-lg text-paw-ink">Đăng ký gói mới</h2>
      <div class="grid sm:grid-cols-2 gap-4">
        <label class="text-sm font-semibold text-paw-ink">Sản phẩm / biến thể
          <select name="variant_id" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
            <?php foreach ($variants as $variant): ?>
              <option value="<?= (int) $variant['variant_id'] ?>">
                <?= e($variant['product_name'] . ' – ' . $variant['variant_name'] . ' · ' . format_money((int) $variant['current_price'])) ?>
              </option>
            <?php endforeach ?>
          </select>
        </label>
        <label class="text-sm font-semibold text-paw-ink">Địa chỉ giao
          <select name="address_id" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
            <?php foreach ($addresses as $address): ?>
              <option value="<?= (int) $address['id'] ?>">
                <?= e($address['receiver_name'] . ' – ' . $address['street_address'] . ', ' . $address['ward']) ?>
              </option>
            <?php endforeach ?>
          </select>
        </label>
        <label class="text-sm font-semibold text-paw-ink">Chu kỳ giao
          <select name="interval_weeks" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
            <option value="2">Mỗi 2 tuần · giảm 5%</option>
            <option value="4">Mỗi 4 tuần · giảm 7,5%</option>
            <option value="6">Mỗi 6 tuần · giảm 10%</option>
          </select>
        </label>
        <label class="text-sm font-semibold text-paw-ink">Số lượng
          <input type="number" name="quantity" min="1" max="50" value="1" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
        </label>
        <label class="text-sm font-semibold text-paw-ink">Thanh toán
          <select name="payment_method" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
            <option value="cod">Thanh toán khi nhận hàng (COD)</option>
            <option value="vnpay">VNPay / QR</option>
          </select>
        </label>
      </div>
      <p class="text-xs text-paw-muted">Đơn định kỳ tự tạo hiện hỗ trợ COD. Luồng tạo QR và xác nhận VNPay cần được nối với TV4 trước khi chọn VNPay cho các kỳ giao tự động.</p>
      <button class="px-5 py-3 rounded-full bg-paw-orange text-white font-semibold hover:bg-paw-orange-dark">Đăng ký gói</button>
    </form>
  <?php endif ?>

  <?php if ($userId): ?>
    <div class="mt-8">
      <h2 class="font-display font-bold text-2xl text-paw-ink mb-4">Gói của bạn</h2>
      <?php if (!$subscriptions): ?>
        <p class="rounded-2xl bg-white border border-stone-200 p-5 text-sm text-paw-muted">Bạn chưa có gói định kỳ nào.</p>
      <?php else: ?>
        <div class="space-y-4">
          <?php foreach ($subscriptions as $subscription): ?>
            <?php
              $statusLabels = ['active' => 'Đang hoạt động', 'paused' => 'Đang tạm dừng', 'cancelled' => 'Đã hủy'];
              $paymentLabels = ['cod' => 'COD', 'vnpay' => 'VNPay / QR'];
            ?>
            <article class="rounded-2xl bg-white border border-stone-200 p-5">
              <div class="flex flex-wrap justify-between gap-3">
                <div>
                  <h3 class="font-bold text-paw-ink"><?= e($subscription['product_name'] . ' – ' . $subscription['variant_name']) ?></h3>
                  <p class="text-sm text-paw-muted mt-1">
                    <?= (int) $subscription['quantity'] ?> sản phẩm · mỗi <?= (int) $subscription['interval_weeks'] ?> tuần · giảm <?= e(number_format((float) $subscription['discount_percent'], 2)) ?>%
                  </p>
                  <p class="text-sm text-paw-muted">Kỳ tiếp theo: <?= e(date('d/m/Y H:i', strtotime($subscription['next_order_at']))) ?></p>
                  <p class="text-sm text-paw-muted">Giao tới: <?= e(trim(($subscription['street_address'] ?? '') . ', ' . ($subscription['ward'] ?? ''))) ?: 'Cần chọn lại địa chỉ' ?></p>
                </div>
                <span class="h-fit rounded-full bg-paw-cream px-3 py-1 text-xs font-semibold"><?= e($statusLabels[$subscription['status']] ?? $subscription['status']) ?></span>
              </div>
              <?php if ($subscription['status'] !== 'cancelled'): ?>
                <form method="post" action="<?= e(url('/goi-dinh-ky/' . (int) $subscription['id'] . '/settings')) ?>" class="mt-4 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                  <?= csrf_field() ?>
                  <label class="text-xs font-semibold">Trạng thái
                    <select name="status" class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm">
                      <option value="active" <?= $subscription['status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
                      <option value="paused" <?= $subscription['status'] === 'paused' ? 'selected' : '' ?>>Tạm dừng</option>
                      <option value="cancelled">Hủy gói</option>
                    </select>
                  </label>
                  <label class="text-xs font-semibold">Chu kỳ giao
                    <select name="interval_weeks" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm">
                      <option value="2" <?= (int) $subscription['interval_weeks'] === 2 ? 'selected' : '' ?>>Mỗi 2 tuần · giảm 5%</option>
                      <option value="4" <?= (int) $subscription['interval_weeks'] === 4 ? 'selected' : '' ?>>Mỗi 4 tuần · giảm 7,5%</option>
                      <option value="6" <?= (int) $subscription['interval_weeks'] === 6 ? 'selected' : '' ?>>Mỗi 6 tuần · giảm 10%</option>
                    </select>
                  </label>
                  <?php if ($addresses): ?>
                    <label class="text-xs font-semibold">Địa chỉ
                      <select name="address_id" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm">
                        <?php foreach ($addresses as $address): ?>
                          <option value="<?= (int) $address['id'] ?>" <?= (int) $subscription['address_id'] === (int) $address['id'] ? 'selected' : '' ?>>
                            <?= e($address['street_address'] . ', ' . $address['ward']) ?>
                          </option>
                        <?php endforeach ?>
                      </select>
                    </label>
                  <?php else: ?>
                    <p class="text-xs text-amber-700">Chưa có địa chỉ. Có thể tạm dừng/hủy gói; cần thêm địa chỉ để kích hoạt lại.</p>
                  <?php endif ?>
                  <label class="text-xs font-semibold">Thanh toán
                    <select name="payment_method" class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm">
                      <option value="cod" <?= $subscription['payment_method'] === 'cod' ? 'selected' : '' ?>>COD</option>
                      <option value="vnpay" <?= $subscription['payment_method'] === 'vnpay' ? 'selected' : '' ?>>VNPay / QR</option>
                    </select>
                  </label>
                  <button class="px-4 py-2.5 rounded-full bg-paw-ink text-white text-sm font-semibold">Lưu thay đổi</button>
                </form>
                <?php if ($subscription['status'] === 'active' && strtotime($subscription['next_order_at']) > time()): ?>
                  <form method="post" action="<?= e(url('/goi-dinh-ky/' . (int) $subscription['id'] . '/skip')) ?>" class="mt-3"
                    onsubmit="return confirm('Bỏ kỳ giao kế tiếp? Lịch sẽ chuyển sang kỳ sau.')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="expected_next_order_at" value="<?= e($subscription['next_order_at']) ?>">
                    <button class="px-4 py-2 rounded-full border border-amber-300 text-amber-800 text-sm font-semibold hover:bg-amber-50">
                      Bỏ kỳ giao kế tiếp
                    </button>
                  </form>
                <?php endif ?>
              <?php endif ?>
              <p class="text-xs text-paw-muted mt-2">Thanh toán đã chọn: <?= e($paymentLabels[$subscription['payment_method']] ?? $subscription['payment_method']) ?></p>
            </article>
          <?php endforeach ?>
        </div>
      <?php endif ?>
    </div>
  <?php endif ?>
</section>
