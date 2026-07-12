<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="fw-bold mb-0">Projects</h4>
  <a class="btn btn-success" href="<?= BASE_URL ?>/index.php?r=admin/projects/form"><i class="bi bi-plus-lg me-1"></i>New Project</a>
</div>
<form class="row g-2 mb-3" method="get">
  <input type="hidden" name="r" value="admin/projects">
  <div class="col-md-4"><input class="form-control" name="q" placeholder="Search projects..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"></div>
  <div class="col-md-2"><button class="btn btn-outline-success w-100">Search</button></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-striped align-middle mb-0">
  <thead><tr><th>Name</th><th>Ward</th><th>Year</th><th>Category</th><th class="text-end">Budget</th><th>Status</th><th></th></tr></thead>
  <tbody>
    <?php foreach ($projects as $p): ?>
    <tr>
      <td><?= htmlspecialchars($p['name']) ?></td>
      <td><?= htmlspecialchars($p['ward_name']) ?></td>
      <td><?= htmlspecialchars($p['fy_label']) ?></td>
      <td><?= htmlspecialchars($p['category']) ?></td>
      <td class="text-end">KSh <?= number_format((float)$p['budget_allocation']) ?></td>
      <td><span class="badge status-<?= strtolower($p['status']) ?>"><?= htmlspecialchars($p['status']) ?></span></td>
      <td class="text-end text-nowrap">
        <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>/index.php?r=admin/projects/form&id=<?= (int)$p['id'] ?>"><i class="bi bi-pencil"></i></a>
        <form class="d-inline" method="post" action="<?= BASE_URL ?>/index.php?r=admin/projects/delete" onsubmit="return confirm('Delete this project?')">
          <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table></div></div>
