<section class="max-w-md mx-auto my-8 p-6 bg-white rounded-3xl border border-orange-200 text-sm space-y-3">
<h1 class="font-display text-2xl font-bold text-paw-ink">Đăng ký</h1>
<?php include __DIR__ . "/_bao.php"; ?>
<form method="post" action="<?= tk_url('/dang-ky') ?>">
  <?= csrf_field() ?>
  <p><label>Họ tên <input class="mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2.5" name="full_name" value="<?= htmlspecialchars($name) ?>" required></label></p>
  <p><label>Email <input class="mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2.5" type="email" name="email" value="<?= htmlspecialchars($email) ?>" required></label></p>
  <p><label>Số điện thoại <input class="mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2.5" type="tel" name="phone" value="<?= htmlspecialchars($phone) ?>" required></label></p>
  <p><label>Mật khẩu <input class="mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2.5" type="password" name="password" minlength="8" required></label></p>
  <p><label>Nhập lại mật khẩu <input class="mt-1 block w-full rounded-2xl border border-orange-200 px-4 py-2.5" type="password" name="confirm" minlength="8" required></label></p>
  <p><label><input type="checkbox" name="terms" value="1" required> Tôi đồng ý với điều khoản</label></p>
  <?= tk_captcha() ?>
  <button type="submit" class="w-full px-6 py-2.5 rounded-full bg-paw-orange hover:bg-paw-orange-dark text-white text-sm font-semibold transition">Đăng ký</button>
</form>
<p><a class="text-paw-orange font-semibold underline" href="<?= tk_url('/dang-nhap') ?>">Đã có tài khoản? Đăng nhập</a></p>
</section>
