<h1 class="font-display text-2xl font-bold mb-4">Nhật ký hoạt động</h1>
<div class="overflow-x-auto bg-white rounded-2xl border border-orange-100"><table class="w-full text-sm">
<tr class="text-left"><th class="p-3">Lúc</th><th class="p-3">Người</th><th class="p-3">Hành động</th><th class="p-3">Chi tiết</th></tr>
<?php foreach ($logs as $l): ?>
<tr class="border-t border-orange-50"><td class="p-3"><?= e($l['created_at']) ?></td><td class="p-3"><?= e($l['email']) ?></td><td class="p-3"><?= e($l['action']) ?></td>
<td class="p-3"><?= e(trim(($l['target_type'] ? $l['target_type'] . ' #' . $l['target_id'] . ' ' : '') . $l['detail'])) ?></td></tr>
<?php endforeach ?>
</table></div>
<p class="mt-3"><?php if ($page > 1): ?><a href="?page=<?= $page - 1 ?>">Trang trước</a> <?php endif ?><?php if (count($logs) === 50): ?><a href="?page=<?= $page + 1 ?>">Trang sau</a><?php endif ?></p>
