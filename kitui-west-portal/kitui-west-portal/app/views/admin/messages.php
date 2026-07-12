<h4 class="fw-bold mb-3">MP Messages</h4>
<div class="card shadow-sm p-4 mb-4">
  <h6 class="fw-bold">Write / Update Message</h6>
  <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/messages/save" class="row g-3">
    <?= Csrf::field() ?>
    <input type="hidden" name="id" value="">
    <div class="col-md-6"><label class="form-label">Title *</label><input class="form-control" name="title" required value="Message From Your Member of Parliament"></div>
    <div class="col-md-3"><label class="form-label">Date Published</label><input type="date" class="form-control" name="published_at" value="<?= date('Y-m-d') ?>"></div>
    <div class="col-md-3"><label class="form-label">MP Signature *</label><input class="form-control" name="signature" required placeholder="Hon. [MP Name], MP Kitui West"></div>
    <div class="col-12"><label class="form-label">Message Content *</label><textarea class="form-control" name="content" rows="8" required></textarea></div>
    <div class="col-12 form-check ms-2"><input type="checkbox" class="form-check-input" name="is_active" id="isActive" checked><label class="form-check-label" for="isActive">Publish as the active message</label></div>
    <div class="col-12"><button class="btn btn-success">Save Message</button></div>
  </form>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-striped mb-0">
  <thead><tr><th>Title</th><th>Signature</th><th>Published</th><th>Active</th></tr></thead>
  <tbody>
    <?php foreach ($messages as $m): ?>
    <tr><td><?= htmlspecialchars($m['title']) ?></td><td><?= htmlspecialchars($m['signature']) ?></td><td><?= htmlspecialchars($m['published_at']) ?></td>
    <td><?= $m['is_active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Archived</span>' ?></td></tr>
    <?php endforeach; ?>
  </tbody>
</table></div></div>
