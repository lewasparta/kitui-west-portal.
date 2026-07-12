<h4 class="fw-bold mb-3"><?= $project ? 'Edit Project' : 'New Project' ?></h4>
<form method="post" action="<?= BASE_URL ?>/index.php?r=admin/projects/save" enctype="multipart/form-data">
  <?= Csrf::field() ?>
  <input type="hidden" name="id" value="<?= (int)($project['id'] ?? 0) ?>">
  <div class="card shadow-sm p-4 mb-3"><div class="row g-3">
    <div class="col-md-8"><label class="form-label">Project Name *</label><input class="form-control" name="name" required value="<?= htmlspecialchars($project['name'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Category *</label><select class="form-select" name="category">
      <?php foreach (['Education','Water','Roads','Health','Agriculture','Youth','Women Empowerment','Other'] as $c): ?>
      <option <?= (($project['category'] ?? '') === $c) ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?></select></div>
    <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($project['description'] ?? '') ?></textarea></div>
    <div class="col-md-4"><label class="form-label">Ward *</label><select class="form-select" name="ward_id" required>
      <?php foreach ($wards as $w): ?><option value="<?= $w['id'] ?>" <?= (($project['ward_id'] ?? 0) == $w['id']) ? 'selected' : '' ?>><?= htmlspecialchars($w['name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">Financial Year *</label><select class="form-select" name="financial_year_id" required>
      <?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>" <?= (($project['financial_year_id'] ?? 0) == $y['id']) ? 'selected' : '' ?>><?= htmlspecialchars($y['label']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status">
      <?php foreach (['Planned','Ongoing','Completed'] as $s): ?><option <?= (($project['status'] ?? '') === $s) ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">Location Name</label><input class="form-control" name="location_name" value="<?= htmlspecialchars($project['location_name'] ?? '') ?>"></div>
    <div class="col-md-4"><label class="form-label">Latitude</label><input class="form-control" name="latitude" placeholder="-1.456789" value="<?= htmlspecialchars((string)($project['latitude'] ?? '')) ?>"></div>
    <div class="col-md-4"><label class="form-label">Longitude</label><input class="form-control" name="longitude" placeholder="38.123456" value="<?= htmlspecialchars((string)($project['longitude'] ?? '')) ?>"></div>
    <div class="col-md-3"><label class="form-label">Budget Allocation (KSh)</label><input type="number" step="0.01" class="form-control" name="budget_allocation" value="<?= htmlspecialchars((string)($project['budget_allocation'] ?? '0')) ?>"></div>
    <div class="col-md-3"><label class="form-label">Amount Spent (KSh)</label><input type="number" step="0.01" class="form-control" name="amount_spent" value="<?= htmlspecialchars((string)($project['amount_spent'] ?? '0')) ?>"></div>
    <div class="col-md-3"><label class="form-label">Contractor Name</label><input class="form-control" name="contractor_name" value="<?= htmlspecialchars($project['contractor_name'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Contractor Contact</label><input class="form-control" name="contractor_contact" value="<?= htmlspecialchars($project['contractor_contact'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Start Date</label><input type="date" class="form-control" name="start_date" value="<?= htmlspecialchars($project['start_date'] ?? '') ?>"></div>
    <div class="col-md-3"><label class="form-label">Completion Date</label><input type="date" class="form-control" name="completion_date" value="<?= htmlspecialchars($project['completion_date'] ?? '') ?>"></div>
  </div></div>

  <div class="card shadow-sm p-4 mb-3">
    <h6 class="fw-bold">Photos &amp; Documents</h6>
    <div class="row g-3">
      <div class="col-md-4"><label class="form-label">Before Photo</label><input type="file" class="form-control" name="photo_before" accept=".jpg,.jpeg,.png,.webp"></div>
      <div class="col-md-4"><label class="form-label">During Construction Photo</label><input type="file" class="form-control" name="photo_during" accept=".jpg,.jpeg,.png,.webp"></div>
      <div class="col-md-4"><label class="form-label">After Completion Photo</label><input type="file" class="form-control" name="photo_after" accept=".jpg,.jpeg,.png,.webp"></div>
      <div class="col-md-6"><label class="form-label">Document (PDF/Report)</label><input type="file" class="form-control" name="document" accept=".pdf,.doc,.docx,.xls,.xlsx"></div>
      <div class="col-md-6"><label class="form-label">Document Title</label><input class="form-control" name="document_title" placeholder="e.g. Completion report"></div>
    </div>
    <?php if ($images): ?>
    <hr><h6 class="fw-bold small">Existing Photos</h6>
    <div class="d-flex flex-wrap gap-2">
      <?php foreach ($images as $img): ?>
      <figure class="text-center"><img src="<?= BASE_URL . '/' . htmlspecialchars($img['file_path']) ?>" style="height:80px" class="rounded border"><figcaption class="small text-muted"><?= htmlspecialchars($img['phase']) ?></figcaption></figure>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
  <button class="btn btn-success"><i class="bi bi-save me-1"></i>Save Project</button>
  <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/index.php?r=admin/projects">Cancel</a>
</form>
