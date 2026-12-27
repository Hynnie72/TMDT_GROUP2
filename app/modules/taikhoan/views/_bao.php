<?php $msg = $error ?: $success; if ($msg): ?>
<p role="alert" class="rounded-2xl bg-orange-50 px-4 py-2"><?= htmlspecialchars($msg) ?></p>
<script>window.addEventListener('load', () => window.Swal && Swal.fire({ icon: '<?= $error ? 'error' : 'success' ?>', text: <?= json_encode($msg) ?> }));</script>
<?php endif; ?>
<?php if ($link): ?><p><a class="text-paw-orange font-semibold underline" href="<?= htmlspecialchars($link) ?>">Link test (thay cho email)</a></p><?php endif; ?>
