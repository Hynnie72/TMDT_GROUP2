<section class="max-w-md mx-auto my-8 p-6 bg-white rounded-3xl border border-orange-200 text-sm space-y-3">
<h1 class="font-display text-2xl font-bold text-paw-ink">Đăng nhập</h1>
<?php include __DIR__ . "/_bao.php"; ?>
<form method="post" action="<?= tk_url('/dang-nhap') ?>">
  <?= csrf_field() ?>
  <p><label>Email <input class="mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2.5" type="email" name="email" value="<?= htmlspecialchars($email) ?>" required></label></p>
  <p><label>Mật khẩu <input class="mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2.5" type="password" name="password" required></label></p>
  <?php if (($_SESSION['fails'] ?? 0) >= 3): ?><?= tk_captcha() ?><?php endif; ?>
  <button type="submit" class="w-full px-6 py-2.5 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold transition">Đăng nhập</button>
</form>
<p><a class="text-paw-orange font-semibold underline" href="<?= tk_url('/quen-mat-khau') ?>">Quên mật khẩu?</a></p>
<p>Chưa có tài khoản? <a class="text-paw-orange font-semibold underline" href="<?= tk_url('/dang-ky') ?>">Đăng ký</a></p>
<a class="block text-center px-5 py-2.5 rounded-full border border-orange-200 font-semibold" href="<?= url('/dang-nhap/google') ?>">Đăng nhập bằng Google</a>
</section>
