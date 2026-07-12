<h4 class="fw-bold mb-3">Backups</h4>
<div class="d-flex gap-2 mb-3">
  <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/backups/create"><?= Csrf::field() ?><input type="hidden" name="type" value="database"><button class="btn btn-success"><i class="bi bi-database me-1"></i>Backup Database</button></form>
  <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/backups/create"><?= Csrf::field() ?><input type="hidden" name="type" value="files"><button class="btn btn-outline-success"><i class="bi bi-folder me-1"></i>Backup Files</button></form>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-striped align-middle mb-0">
  <thead><tr><th>Type</th><th>File</th><th class="text-end">Size</th><th>Created</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($backups as $b): ?>
    <tr>
      <td><span class="badge bg-<?= $b['type'] === 'database' ? 'primary' : 'secondary' ?>"><?= htmlspecialchars($b['type']) ?></span></td>
      <td class="small"><?= htmlspecialchars(basename($b['file_path'])) ?></td>
      <td class="text-end"><?= number_format((int)$b['size_bytes'] / 1024, 1) ?> KB</td>
      <td><?= htmlspecialchars($b['created_at']) ?></td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-success" href="<?= BASE_URL ?>/index.php?r=admin/backups/download&id=<?= (int)$b['id'] ?>">Download</a>
        <?php if ($b['type'] === 'database'): ?>
        <form class="d-inline" method="post" action="<?= BASE_URL ?>/index.php?r=admin/backups/restore" onsubmit="return confirm('Restore this backup? Current data will be overwritten!')">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
          <button class="btn btn-sm btn-outline-danger">Restore</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$backups): ?><tr><td colspan="5" class="text-muted text-center py-4">No backups yet.</td></tr><?php endif; ?>
  </tbody>
</table></div></div>
