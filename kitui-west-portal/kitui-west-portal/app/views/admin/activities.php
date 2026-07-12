<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold mb-0">MP Activities</h4>
  <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#addBox"><i class="bi bi-plus-lg me-1"></i>New Activity</button>
</div>
<div class="collapse mb-3" id="addBox"><div class="card shadow-sm p-4">
  <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/activities/save" enctype="multipart/form-data" class="row g-3">
    <?= Csrf::field() ?>
    <div class="col-md-4"><label class="form-label">Title *</label><input class="form-control" name="title" required></div>
    <div class="col-md-3"><label class="form-label">Type</label><select class="form-select" name="activity_type">
      <?php foreach (['School Visit','Community Meeting','Development Inspection','Public Participation','Other'] as $t): ?><option><?= $t ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label">Date *</label><input type="date" class="form-control" name="activity_date" required></div>
    <div class="col-md-3"><label class="form-label">Location</label><input class="form-control" name="location"></div>
    <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"></textarea></div>
    <div class="col-md-4"><label class="form-label">Photo</label><input type="file" class="form-control" name="photo" accept=".jpg,.jpeg,.png,.webp"></div>
    <div class="col-md-4"><label class="form-label">Document</label><input type="file" class="form-control" name="document" accept=".pdf,.doc,.docx"></div>
    <div class="col-md-4 d-flex align-items-end"><button class="btn btn-success">Save Activity</button></div>
  </form>
</div></div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-striped align-middle mb-0">
  <thead><tr><th>Title</th><th>Type</th><th>Date</th><th>Location</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($activities as $a): ?>
    <tr>
      <td><?= htmlspecialchars($a['title']) ?></td><td><?= htmlspecialchars($a['activity_type']) ?></td>
      <td><?= htmlspecialchars($a['activity_date']) ?></td><td><?= htmlspecialchars((string)$a['location']) ?></td>
      <td class="text-end">
        <form class="d-inline" method="post" action="<?= BASE_URL ?>/index.php?r=admin/activities/delete" onsubmit="return confirm('Delete this activity?')">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table></div></div>
