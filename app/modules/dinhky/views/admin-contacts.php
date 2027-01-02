<?php
/** @var array<int, array<string, mixed>> $messages */
?>
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
  <div class="mb-5">
    <p class="text-xs font-bold uppercase tracking-wide text-paw-orange">Hỗ trợ khách hàng</p>
    <h1 class="font-display font-black text-3xl text-paw-ink mt-2">Tin nhắn liên hệ</h1>
  </div>
  <?php if (!$messages): ?>
    <div class="rounded-2xl border border-stone-200 bg-white p-5 text-sm text-paw-muted">Chưa có tin nhắn.</div>
  <?php else: ?>
    <div class="space-y-4">
      <?php foreach ($messages as $message): ?>
        <article class="rounded-2xl border border-stone-200 bg-white p-5">
          <div class="flex flex-wrap justify-between gap-3">
            <div>
              <h2 class="font-bold text-paw-ink"><?= e($message['subject']) ?></h2>
              <p class="text-sm text-paw-muted mt-1">
                <?= e($message['name']) ?>
                <?php if ($message['email']): ?> · <?= e($message['email']) ?><?php endif ?>
                <?php if ($message['phone']): ?> · <?= e($message['phone']) ?><?php endif ?>
              </p>
              <p class="text-xs text-paw-muted mt-1"><?= e(date('d/m/Y H:i', strtotime($message['created_at']))) ?></p>
            </div>
            <?php $contactStatusLabels = ['new' => 'Mới', 'in_progress' => 'Đang xử lý', 'resolved' => 'Đã giải quyết']; ?>
            <span class="h-fit rounded-full bg-paw-cream px-3 py-1 text-xs font-semibold"><?= e($contactStatusLabels[$message['status']] ?? $message['status']) ?></span>
          </div>
          <p class="whitespace-pre-line text-sm text-paw-ink mt-4"><?= e($message['message']) ?></p>
          <form method="post" action="<?= e(url('/admin/lien-he/' . (int) $message['id'])) ?>" class="mt-4 grid sm:grid-cols-3 gap-3 items-end">
            <?= csrf_field() ?>
            <label class="text-xs font-semibold">Trạng thái
              <select name="status" class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm">
                <?php foreach (['new' => 'Mới', 'in_progress' => 'Đang xử lý', 'resolved' => 'Đã giải quyết'] as $value => $label): ?>
                  <option value="<?= e($value) ?>" <?= $message['status'] === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach ?>
              </select>
            </label>
            <label class="text-xs font-semibold sm:col-span-1">Ghi chú nhân viên
              <input name="staff_note" maxlength="5000" value="<?= e($message['staff_note'] ?? '') ?>" class="mt-1 w-full rounded-xl border border-stone-300 bg-white px-3 py-2 text-sm">
            </label>
            <button class="rounded-full bg-paw-ink px-4 py-2.5 text-sm font-semibold text-white">Cập nhật</button>
          </form>
        </article>
      <?php endforeach ?>
    </div>
  <?php endif ?>
</section>
