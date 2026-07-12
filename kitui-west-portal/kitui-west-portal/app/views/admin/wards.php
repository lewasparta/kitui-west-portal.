<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold mb-0">Wards</h4>
  <button class="btn btn-success" data-bs-toggle="collapse" data-bs-target="#addBox"><i class="bi bi-plus-lg me-1"></i>Add Ward</button>
</div>
<div class="collapse mb-3" id="addBox"><div class="card shadow-sm p-4">
  <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/wards/save" class="row g-3">
    <?= Csrf::field() ?>
    <div class="col-md-4"><label class="form-label">Ward Name *</label><input class="form-control" name="name" required></div>
    <div class="col-md-6"><label class="form-label">Description</label><input class="form-control" name="description"></div>
    <div class="col-md-2 d-flex align-items-end"><button class="btn btn-success w-100">Save</button></div>
  </form>
</div></div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-striped align-middle mb-0">
  <thead><tr><th>Ward</th><th class="text-end">Projects</th><th class="text-end">Completed</th><th class="text-end">Allocation</th><th class="text-end">Bursary Beneficiaries</th><th class="text-end">Bursary Total</th></tr></thead>
  <tbody>
    <?php foreach ($wards as $w): ?>
    <tr>
      <td><?= htmlspecialchars($w['name']) ?></td>
      <td class="text-end"><?= (int)$w['project_count'] ?></td>
      <td class="text-end"><?= (int)$w['completed_projects'] ?></td>
      <td class="text-end">KSh <?= number_format((float)$w['total_allocation']) ?></td>
      <td class="text-end"><?= (int)$w['bursary_beneficiaries'] ?></td>
      <td class="text-end">KSh <?= number_format((float)$w['bursary_total']) ?></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table></div></div>
