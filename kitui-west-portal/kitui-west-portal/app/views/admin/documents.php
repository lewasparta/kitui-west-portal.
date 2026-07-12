<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold mb-0">Documents</h4>
  <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#addBox"><i class="bi bi-upload me-1"></i>Upload Document</button>
</div>
<div class="collapse mb-3" id="addBox"><div class="card shadow-sm p-4">
  <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/documents/save" enctype="multipart/form-data" class="row g-3">
    <?= Csrf::field() ?>
    <div class="col-md-4"><label class="form-label">Title *</label><input class="form-control" name="title" required></div>
    <div class="col-md-2"><label class="form-label">Category</label><select class="form-select" name="category">
      <?php foreach (['Budget','Project Report','Bursary','Public Notice','Other'] as $c): ?><option><?= $c ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label">Financial Year</label><select class="form-select" name="financial_year_id"><option value="">—</option>
      <?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>"><?= htmlspecialchars($y['label']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label">Ward</label><select class="form-select" name="ward_id"><option value="">—</option>
      <?php foreach ($wards as $w): ?><option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label">File *</label><input type="file" class="form-control" name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.csv"></div>
    <div class="col-12 form-check ms-2"><input type="checkbox" class="form-check-input" name="is_public" id="isPublic" checked><label class="form-check-label" for="isPublic">Visible to the public</label></div>
    <div class="col-12"><button class="btn btn-success">Upload</button></div>
  </form>
</div></div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-striped align-middle mb-0">
  <thead><tr><th>Title</th><th>Category</th><th>Public</th><th>Uploaded</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($documents as $d): ?>
    <tr>
      <td><?= htmlspecialchars($d['title']) ?></td><td><?= htmlspecialchars($d['category']) ?></td>
      <td><?= $d['is_public'] ? 'Yes' : 'No' ?></td><td><?= htmlspecialchars($d['uploaded_at']) ?></td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-success" href="<?= BASE_URL . '/' . htmlspecialchars($d['file_path']) ?>" download>Download</a>
        <form class="d-inline" method="post" action="<?= BASE_URL ?>/index.php?r=admin/documents/delete" onsubmit="return confirm('Delete document?')">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table></div></div>
