<?php
/** @var array{code: string, reward_points: int, redemptions: array<int, array<string, mixed>>} $dashboard */
/** @var array<int, array<string, mixed>> $addresses */
?>
<section class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
  <div class="rounded-3xl bg-white border border-orange-100 shadow-sm p-6 sm:p-8">
    <p class="text-xs font-bold uppercase tracking-wide text-paw-orange">Ưu đãi thành viên</p>
    <h1 class="font-display font-black text-3xl text-paw-ink mt-2">Giới thiệu bạn bè</h1>
    <p class="text-paw-muted mt-2">Chia sẻ mã bên dưới. Bạn nhận <?= (int) $dashboard['reward_points'] ?> điểm khi người được mời có đơn hàng đầu tiên đã thanh toán và hoàn tất.</p>
    <div class="mt-5 flex flex-wrap items-center gap-3">
      <code class="rounded-xl bg-paw-cream px-5 py-3 text-xl font-black tracking-widest text-paw-ink"><?= e($dashboard['code']) ?></code>
      <button type="button" class="rounded-full bg-paw-orange px-5 py-3 font-semibold text-white"
        onclick="navigator.clipboard.writeText(<?= e(json_encode($dashboard['code'])) ?>).then(() => alert('Đã sao chép mã giới thiệu'))">
        Sao chép mã
      </button>
    </div>
  </div>

  <form method="post" action="<?= e(url('/gioi-thieu')) ?>" class="mt-6 rounded-2xl bg-white border border-stone-200 p-5 space-y-4">
    <?= csrf_field() ?>
    <h2 class="font-bold text-lg">Bạn có mã giới thiệu?</h2>
    <div class="grid sm:grid-cols-2 gap-3">
      <label class="text-sm font-semibold">Mã giới thiệu
        <input type="text" name="code" maxlength="32" required autocomplete="off" class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2 uppercase">
      </label>
      <label class="text-sm font-semibold">Địa chỉ nhận hàng
        <select name="address_id" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
          <?php foreach ($addresses as $address): ?>
            <option value="<?= (int) $address['id'] ?>"><?= e($address['street_address'] . ', ' . $address['ward']) ?></option>
          <?php endforeach ?>
        </select>
      </label>
    </div>
    <?php if (!$addresses): ?>
      <p class="text-sm text-amber-700">Hãy thêm địa chỉ giao hàng trong <a class="underline font-semibold" href="<?= e(url('/tai-khoan')) ?>">Tài khoản</a> trước.</p>
    <?php else: ?>
      <button class="rounded-full bg-paw-ink px-5 py-2.5 font-semibold text-white">Áp dụng mã</button>
    <?php endif ?>
  </form>

  <div class="mt-8 rounded-2xl bg-white border border-stone-200 overflow-hidden">
    <h2 class="font-bold p-5 border-b border-stone-100">Lượt giới thiệu</h2>
    <?php if (!$dashboard['redemptions']): ?>
      <p class="p-5 text-sm text-paw-muted">Chưa có lượt giới thiệu nào.</p>
    <?php else: ?>
      <div class="divide-y divide-stone-100">
        <?php foreach ($dashboard['redemptions'] as $entry): ?>
          <?php $labels = ['pending' => 'Chờ đơn hoàn tất', 'qualified' => 'Đủ điều kiện', 'rewarded' => 'Đã thưởng', 'rejected' => 'Không hợp lệ']; ?>
          <div class="p-4 sm:px-5 flex flex-wrap justify-between gap-2 text-sm">
            <div>
              <p class="font-semibold"><?= e($entry['referred_name']) ?></p>
              <p class="text-xs text-paw-muted"><?= e(date('d/m/Y', strtotime($entry['created_at']))) ?></p>
            </div>
            <span class="rounded-full bg-paw-cream px-3 py-1"><?= e($labels[$entry['status']] ?? $entry['status']) ?></span>
          </div>
        <?php endforeach ?>
      </div>
    <?php endif ?>
  </div>
</section>
