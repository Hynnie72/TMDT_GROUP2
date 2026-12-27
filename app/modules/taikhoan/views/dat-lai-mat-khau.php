<section class="max-w-md mx-auto my-8 p-6 bg-white rounded-3xl border border-orange-200 text-sm space-y-3">
<h1 class="font-display text-2xl font-bold text-paw-ink">Đặt lại mật khẩu</h1>
<?php include __DIR__ . "/_bao.php"; ?>
<?php if ($valid && !$success): ?>
<form method="post" action="<?= tk_url('/dat-lai-mat-khau') ?>">
  <?= csrf_field() ?>
  <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
  <p><label>Mật khẩu mới <input class="mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2.5" type="password" name="password" minlength="8" required></label></p>
  <p><label>Nhập lại <input class="mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2.5" type="password" name="confirm" minlength="8" required></label></p>
  <button type="submit" class="w-full px-6 py-2.5 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold transition">Đổi mật khẩu</button>
</form>
<?php endif; ?>
<p><a class="text-paw-orange font-semibold underline" href="<?= tk_url('/dang-nhap') ?>">Về trang đăng nhập</a></p>
</section>
