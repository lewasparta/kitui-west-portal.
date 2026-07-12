<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold mb-0">Bursaries</h4>
  <div>
    <button class="btn btn-outline-success" data-bs-toggle="collapse" data-bs-target="#uploadBox"><i class="bi bi-file-earmark-excel me-1"></i>Upload Workbook</button>
    <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#addBox"><i class="bi bi-plus-lg me-1"></i>Add Record</button>
  </div>
</div>

<div class="collapse mb-3" id="uploadBox"><div class="card shadow-sm p-4">
  <h6 class="fw-bold">Upload Bursary Excel Workbook (.xlsx)</h6>
  <p class="small text-muted mb-3">The original workbook is preserved exactly as uploaded — citizens can view/download it but never edit it. Optionally attach a CSV export of the same data to import records into the searchable database (columns: financial_year, ward, student_name, institution, admission_no, category, amount, approval_date).</p>
  <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/bursaries/upload" enctype="multipart/form-data" class="row g-3">
    <?= Csrf::field() ?>
    <div class="col-md-4"><label class="form-label">Title</label><input class="form-control" name="title" placeholder="Bursary List 2025/2026"></div>
    <div class="col-md-3"><label class="form-label">Financial Year</label><select class="form-select" name="financial_year_id"><option value="">—</option>
      <?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>"><?= htmlspecialchars($y['label']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><label class="form-label">Workbook (.xlsx) *</label><input type="file" class="form-control" name="workbook" accept=".xlsx,.xls" required></div>
    <div class="col-md-2"><label class="form-label">CSV (optional)</label><input type="file" class="form-control" name="csv" accept=".csv"></div>
    <div class="col-12"><button class="btn btn-success">Upload</button></div>
  </form>
</div></div>

<div class="collapse mb-3" id="addBox"><div class="card shadow-sm p-4">
  <h6 class="fw-bold">Add Bursary Record</h6>
  <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/bursaries/save" class="row g-3">
    <?= Csrf::field() ?>
    <div class="col-md-3"><label class="form-label">Student Name *</label><input class="form-control" name="student_name" required></div>
    <div class="col-md-3"><label class="form-label">Institution *</label><input class="form-control" name="institution" required></div>
    <div class="col-md-2"><label class="form-label">Admission No</label><input class="form-control" name="admission_no"></div>
    <div class="col-md-2"><label class="form-label">Category</label><select class="form-select" name="category"><?php foreach (['Secondary','College','University','TVET'] as $c): ?><option><?= $c ?></option><?php endforeach; ?></select></div>
    <div class="col-md-2"><label class="form-label">Amount (KSh)</label><input type="number" step="0.01" class="form-control" name="amount" required></div>
    <div class="col-md-3"><label class="form-label">Ward</label><select class="form-select" name="ward_id"><?php foreach ($wards as $w): ?><option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><label class="form-label">Financial Year</label><select class="form-select" name="financial_year_id"><?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>"><?= htmlspecialchars($y['label']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-3"><label class="form-label">Approval Date</label><input type="date" class="form-control" name="approval_date"></div>
    <div class="col-md-3 d-flex align-items-end"><button class="btn btn-success w-100">Save</button></div>
  </form>
</div></div>

<form class="row g-2 mb-3" method="get">
  <input type="hidden" name="r" value="admin/bursaries">
  <div class="col-md-4"><input class="form-control" name="q" placeholder="Search student / institution..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"></div>
  <div class="col-md-2"><button class="btn btn-outline-success w-100">Search</button></div>
</form>

<div class="card shadow-sm"><div class="table-responsive"><table class="table table-striped align-middle mb-0">
  <thead><tr><th>Student</th><th>Institution</th><th>Ward</th><th>Category</th><th class="text-end">Amount</th><th>Year</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($rows as $b): ?>
    <tr>
      <td><?= htmlspecialchars($b['student_name']) ?></td><td><?= htmlspecialchars($b['institution']) ?></td>
      <td><?= htmlspecialchars($b['ward_name']) ?></td><td><?= htmlspecialchars($b['category']) ?></td>
      <td class="text-end">KSh <?= number_format((float)$b['amount']) ?></td><td><?= htmlspecialchars($b['fy_label']) ?></td>
      <td class="text-end">
        <form class="d-inline" method="post" action="<?= BASE_URL ?>/index.php?r=admin/bursaries/delete" onsubmit="return confirm('Delete this record?')">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table></div></div>
