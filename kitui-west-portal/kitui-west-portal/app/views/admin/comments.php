<h4 class="fw-bold mb-3">Public Comments</h4>
<div class="mb-3">
  <a class="btn btn-sm btn-outline-secondary" href="<?= BASE_URL ?>/index.php?r=admin/comments">All</a>
  <a class="btn btn-sm btn-outline-warning" href="<?= BASE_URL ?>/index.php?r=admin/comments&status=pending">Pending</a>
  <a class="btn btn-sm btn-outline-success" href="<?= BASE_URL ?>/index.php?r=admin/comments&status=approved">Approved</a>
  <a class="btn btn-sm btn-outline-danger" href="<?= BASE_URL ?>/index.php?r=admin/comments&status=rejected">Rejected</a>
</div>
<?php foreach ($comments as $c): ?>
<div class="card shadow-sm mb-2"><div class="card-body py-3">
  <div class="d-flex justify-content-between flex-wrap gap-2">
    <div>
      <strong><?= htmlspecialchars($c['name']) ?></strong>
      <small class="text-muted">· <?= htmlspecialchars($c['phone']) ?><?= $c['ward_name'] ? ' · ' . htmlspecialchars($c['ward_name']) : '' ?> · <?= htmlspecialchars($c['created_at']) ?></small>
      <span class="badge bg-<?= $c['status'] === 'approved' ? 'success' : ($c['status'] === 'pending' ? 'warning text-dark' : 'danger') ?>"><?= htmlspecialchars($c['status']) ?></span>
      <p class="mb-0 mt-1"><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
    </div>
    <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/comments/moderate" class="d-flex gap-1 align-items-start">
      <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
      <button name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
      <button name="action" value="reject" class="btn btn-sm btn-warning">Reject</button>
      <button name="action" value="delete" class="btn btn-sm btn-danger" onclick="return confirm('Delete comment?')">Delete</button>
    </form>
  </div>
</div></div>
<?php endforeach; ?>
<?php if (!$comments): ?><p class="text-muted">No comments.</p><?php endif; ?>
