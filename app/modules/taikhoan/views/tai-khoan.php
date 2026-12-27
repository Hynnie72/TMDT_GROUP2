<?php
$in = 'mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2';
$btn = 'px-5 py-2 rounded-full bg-paw-orange text-white font-semibold';
$card = 'p-6 bg-white rounded-3xl border border-orange-200 space-y-3';
$h = 'font-display text-xl font-bold';
?>
<div class="max-w-2xl mx-auto my-8 px-4 space-y-6 text-sm">
<section class="<?= $card ?>">
  <h1 class="<?= $h ?>">Tài khoản của tôi</h1>
  <p><?= e($me['email']) ?> · <a class="underline text-paw-orange" href="<?= url('/dang-xuat') ?>">Đăng xuất</a></p>
  <form method="post" action="<?= url('/tai-khoan') ?>" class="space-y-3"><?= csrf_field() ?>
    <label class="block">Họ tên <input class="<?= $in ?>" name="full_name" value="<?= e($me['full_name']) ?>" required></label>
    <label class="block">Số điện thoại <input class="<?= $in ?>" name="phone" value="<?= e($me['phone']) ?>" required></label>
    <button class="<?= $btn ?>">Lưu thông tin</button>
  </form>
  <details><summary class="cursor-pointer font-semibold">Đổi mật khẩu</summary>
    <form method="post" action="<?= url('/tai-khoan/mat-khau') ?>" class="space-y-3 mt-3"><?= csrf_field() ?>
      <?php if ($me['password_hash']): ?><label class="block">Mật khẩu cũ <input type="password" class="<?= $in ?>" name="old" required></label><?php endif ?>
      <label class="block">Mật khẩu mới <input type="password" class="<?= $in ?>" name="password" minlength="8" required></label>
      <label class="block">Nhập lại <input type="password" class="<?= $in ?>" name="confirm" minlength="8" required></label>
      <button class="<?= $btn ?>">Đổi mật khẩu</button>
    </form>
  </details>
</section>

<section class="<?= $card ?>">
  <h2 class="<?= $h ?>">Địa chỉ giao hàng</h2>
  <?php foreach (array_merge($addresses, [[]]) as $a): ?>
  <details>
    <summary class="cursor-pointer font-semibold"><?= $a ? e($a['receiver_name'] . ', ' . $a['street_address'] . ', ' . $a['ward']) . ($a['is_default'] ? ' (mặc định)' : '') : 'Thêm địa chỉ' ?></summary>
    <form method="post" action="<?= url('/tai-khoan/dia-chi') ?>" class="space-y-3 mt-3"><?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($a['id'] ?? 0) ?>">
      <label class="block">Người nhận <input class="<?= $in ?>" name="receiver_name" value="<?= e($a['receiver_name'] ?? '') ?>" required></label>
      <label class="block">Số điện thoại <input class="<?= $in ?>" name="phone" value="<?= e($a['phone'] ?? '') ?>" required></label>
      <label class="block">Phường <select class="<?= $in ?>" name="ward_id"><?php foreach ($wards as $w): ?>
        <option value="<?= (int) $w['id'] ?>" <?= ($a['ward_id'] ?? 0) == $w['id'] ? 'selected' : '' ?>><?= e($w['name']) ?></option><?php endforeach ?></select></label>
      <label class="block">Số nhà, đường <input class="<?= $in ?>" name="street_address" value="<?= e($a['street_address'] ?? '') ?>" required></label>
      <label class="block"><input type="checkbox" name="is_default" value="1" <?= !empty($a['is_default']) ? 'checked' : '' ?>> Đặt làm mặc định</label>
      <button class="<?= $btn ?>">Lưu địa chỉ</button>
    </form>
    <?php if ($a): ?><form method="post" action="<?= url('/tai-khoan/dia-chi/' . (int) $a['id'] . '/xoa') ?>" onsubmit="return confirm('Xóa địa chỉ này?')"><?= csrf_field() ?><button class="text-red-600 mt-2">Xóa địa chỉ</button></form><?php endif ?>
  </details>
  <?php endforeach ?>
</section>

<section class="<?= $card ?>">
  <h2 class="<?= $h ?>">Thú cưng của tôi</h2>
  <?php foreach (array_merge($pets, [[]]) as $p): ?>
  <details>
    <summary class="cursor-pointer font-semibold"><?= $p ? e($p['name']) . ' (' . ($p['species'] === 'dog' ? 'chó' : 'mèo') . ', ' . e($p['weight_kg']) . ' kg)' : 'Thêm thú cưng' ?></summary>
    <form method="post" action="<?= url('/tai-khoan/thu-cung') ?>" class="space-y-3 mt-3"><?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($p['id'] ?? 0) ?>">
      <label class="block">Tên <input class="<?= $in ?>" name="name" value="<?= e($p['name'] ?? '') ?>" required></label>
      <label class="block">Loài <select class="<?= $in ?>" name="species"><option value="dog">Chó</option><option value="cat" <?= ($p['species'] ?? '') === 'cat' ? 'selected' : '' ?>>Mèo</option></select></label>
      <label class="block">Ngày sinh <input type="date" class="<?= $in ?>" name="birth_date" value="<?= e($p['birth_date'] ?? '') ?>"></label>
      <label class="block">Cân nặng (kg) <input type="number" step="0.01" min="0.01" class="<?= $in ?>" name="weight_kg" value="<?= e((string) ($p['weight_kg'] ?? '')) ?>" required></label>
      <button class="<?= $btn ?>">Lưu thú cưng</button>
    </form>
    <?php if ($p): ?><form method="post" action="<?= url('/tai-khoan/thu-cung/' . (int) $p['id'] . '/xoa') ?>" onsubmit="return confirm('Xóa thú cưng này?')"><?= csrf_field() ?><button class="text-red-600 mt-2">Xóa</button></form><?php endif ?>
  </details>
  <?php endforeach ?>
</section>
</div>
