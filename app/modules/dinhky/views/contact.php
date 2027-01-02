<section class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
  <div class="rounded-3xl bg-white border border-orange-100 shadow-sm p-6 sm:p-8">
    <p class="text-xs font-bold uppercase tracking-wide text-paw-orange">PawHome hỗ trợ bạn</p>
    <h1 class="font-display font-black text-3xl text-paw-ink mt-2">Liên hệ cửa hàng</h1>
    <p class="text-paw-muted mt-2">Để lại lời nhắn, nhân viên sẽ tiếp nhận và phản hồi sớm.</p>
  </div>
  <form method="post" action="<?= e(url('/lien-he')) ?>" class="mt-6 rounded-2xl bg-white border border-stone-200 p-5 sm:p-7 space-y-4">
    <?= csrf_field() ?>
    <div class="grid sm:grid-cols-2 gap-4">
      <label class="text-sm font-semibold">Họ tên
        <input name="name" maxlength="150" required value="<?= e(old('name', $profile['full_name'] ?? '')) ?>" class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
      </label>
      <label class="text-sm font-semibold">Email
        <input type="email" name="email" maxlength="254" value="<?= e(old('email', $profile['email'] ?? '')) ?>" class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
      </label>
      <label class="text-sm font-semibold">Số điện thoại
        <input name="phone" maxlength="30" value="<?= e(old('phone', $profile['phone'] ?? '')) ?>" class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
      </label>
      <label class="text-sm font-semibold">Chủ đề
        <input name="subject" maxlength="200" required value="<?= e(old('subject')) ?>" class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2">
      </label>
    </div>
    <label class="block text-sm font-semibold">Nội dung
      <textarea name="message" rows="6" maxlength="10000" required class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2"><?= e(old('message')) ?></textarea>
    </label>
    <button class="rounded-full bg-paw-orange px-6 py-3 font-semibold text-white hover:bg-paw-orange-dark">Gửi liên hệ</button>
  </form>
</section>
