<?php
/** @var bool $admin */
/** @var int|null $balance */
/** @var array<int, array<string, mixed>> $transactions */
/** @var string $adjustmentKey */
/** @var array<int, array<string, mixed>> $users */
?>
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
  <div class="rounded-3xl bg-white border border-orange-100 shadow-sm p-6 sm:p-8">
    <p class="text-xs font-bold uppercase tracking-wide text-paw-orange"><?= $admin ? 'Quản trị' : 'Tài khoản của bạn' ?></p>
    <h1 class="font-display font-black text-3xl text-paw-ink mt-2"><?= $admin ? 'Điều chỉnh điểm thưởng' : 'Điểm thưởng' ?></h1>
    <?php if (!$admin): ?>
      <p class="text-paw-muted mt-2">Số dư hiện tại: <strong class="text-paw-orange"><?= number_format((int) $balance) ?> điểm</strong></p>
      <p class="text-xs text-paw-muted mt-1">Đơn đã thanh toán và hoàn tất được xử lý điểm qua tác vụ TV7.</p>
    <?php endif ?>
  </div>

  <?php if ($admin): ?>
    <form method="post" action="<?= e(url('/admin/diem-thuong')) ?>" class="mt-6 rounded-2xl bg-white border border-stone-200 p-5 space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="idempotency_key" value="<?= e($adjustmentKey) ?>">
      <div class="grid sm:grid-cols-3 gap-3">
        <label class="text-sm font-semibold">Tài khoản
          <select name="user_id" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
            <?php foreach ($users as $user): ?>
              <option value="<?= (int) $user['id'] ?>"><?= e($user['full_name'] . ' · ' . ($user['email'] ?? ('#' . $user['id']))) ?></option>
            <?php endforeach ?>
          </select>
        </label>
        <label class="text-sm font-semibold">Điểm thay đổi (+/-)
          <input type="number" name="points_delta" required step="1" class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
        </label>
        <label class="text-sm font-semibold">Lý do
          <input type="text" name="reason" maxlength="255" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
        </label>
      </div>
      <button class="px-5 py-2.5 rounded-full bg-paw-orange text-white font-semibold">Ghi nhận điều chỉnh</button>
    </form>
  <?php else: ?>
    <div class="mt-6 rounded-2xl bg-white border border-stone-200 overflow-hidden">
      <h2 class="font-bold p-5 border-b border-stone-100">Lịch sử giao dịch gần đây</h2>
      <?php if (!$transactions): ?>
        <p class="p-5 text-sm text-paw-muted">Chưa có giao dịch điểm.</p>
      <?php else: ?>
        <div class="divide-y divide-stone-100">
          <?php foreach ($transactions as $transaction): ?>
            <div class="p-4 sm:px-5 flex justify-between gap-4">
              <div>
                <p class="font-medium text-paw-ink"><?= e($transaction['reason']) ?></p>
                <p class="text-xs text-paw-muted mt-1"><?= e(date('d/m/Y H:i', strtotime($transaction['created_at']))) ?></p>
              </div>
              <strong class="<?= (int) $transaction['points_delta'] > 0 ? 'text-emerald-700' : 'text-red-600' ?>">
                <?= (int) $transaction['points_delta'] > 0 ? '+' : '' ?><?= number_format((int) $transaction['points_delta']) ?>
              </strong>
            </div>
          <?php endforeach ?>
        </div>
      <?php endif ?>
    </div>
  <?php endif ?>
</section>
