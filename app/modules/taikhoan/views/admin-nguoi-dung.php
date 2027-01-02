<h1 class="font-display text-2xl font-bold mb-4">Người dùng</h1>
<form class="mb-4"><input name="q" value="<?= e($q) ?>" placeholder="Tên, email, số điện thoại" class="rounded-full border border-orange-200 px-4 py-2"> <button class="px-4 py-2 rounded-full bg-paw-orange text-white">Tìm</button></form>
<div class="overflow-x-auto bg-white rounded-2xl border border-orange-100"><table class="w-full text-sm">
<?php foreach ($users as $u): ?>
<tr class="border-b border-orange-50">
  <td class="p-3"><?= e($u['full_name']) ?><br><span class="text-stone-500"><?= e($u['email']) ?> <?= e($u['phone']) ?></span></td>
  <td class="p-3"><form method="post" action="<?= url('/admin/nguoi-dung/' . (int) $u['id']) ?>" class="flex gap-2"><?= csrf_field() ?>
    <?php if ($u['status'] === 'deleted'): ?>Đã xóa<?php else: ?>
    <select name="role" class="rounded-xl border border-orange-200 bg-white px-3 py-1.5 text-sm"><?php foreach (['customer' => 'Khách', 'staff' => 'Nhân viên', 'admin' => 'Admin'] as $k => $v): ?><option value="<?= $k ?>" <?= $u['role'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach ?></select>
    <select name="status" class="rounded-xl border border-orange-200 bg-white px-3 py-1.5 text-sm"><option value="active">Hoạt động</option><option value="locked" <?= $u['status'] === 'locked' ? 'selected' : '' ?>>Khóa</option></select>
    <button class="text-paw-orange font-semibold">Lưu</button><?php endif ?>
  </form></td>
</tr>
<?php endforeach ?>
</table></div>
<p class="mt-3"><?php if ($page > 1): ?><a href="?<?= e(http_build_query(['q' => $q, 'page' => $page - 1])) ?>">Trang trước</a> <?php endif ?><?php if (count($users) === 20): ?><a href="?<?= e(http_build_query(['q' => $q, 'page' => $page + 1])) ?>">Trang sau</a><?php endif ?></p>
