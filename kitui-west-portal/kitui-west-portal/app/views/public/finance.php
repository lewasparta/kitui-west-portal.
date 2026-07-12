<div class="page-header text-white py-4"><div class="container"><h2 class="fw-bold mb-0"><?= __t('nav_finance') ?></h2></div></div>
<div class="container my-4">
  <form class="row g-2 mb-4" method="get">
    <input type="hidden" name="r" value="finance/index">
    <div class="col-md-3"><select name="fy" class="form-select" onchange="this.form.submit()">
      <?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>" <?= ($selected && $selected['id'] == $y['id']) ? 'selected' : '' ?>><?= htmlspecialchars($y['label']) ?></option><?php endforeach; ?>
    </select></div>
  </form>

  <?php if ($selected && $summary): ?>
  <?php $remaining = (float)$selected['total_allocation'] - (float)$summary['spent']; ?>
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><small class="text-muted"><?= __t('total_allocation') ?></small><h4 class="fw-bold">KSh <?= number_format((float)$selected['total_allocation']) ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><small class="text-muted"><?= __t('projects_funded') ?></small><h4 class="fw-bold"><?= (int)$summary['projects_funded'] ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><small class="text-muted"><?= __t('total_spent') ?></small><h4 class="fw-bold text-success">KSh <?= number_format((float)$summary['spent']) ?></h4></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><small class="text-muted"><?= __t('remaining') ?></small><h4 class="fw-bold">KSh <?= number_format($remaining) ?></h4></div></div>
  </div>

  <div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Development Summary — <?= htmlspecialchars($selected['label']) ?></div>
    <div class="table-responsive"><table class="table table-striped align-middle mb-0">
      <thead class="table-success"><tr><th>Project Name</th><th><?= __t('ward') ?></th><th class="text-end">Amount Allocated</th><th class="text-end">Amount Spent</th><th><?= __t('status') ?></th></tr></thead>
      <tbody>
        <?php foreach ($projects as $p): ?>
        <tr>
          <td><a href="<?= BASE_URL ?>/index.php?r=projects/show&id=<?= (int)$p['id'] ?>" class="text-decoration-none"><?= htmlspecialchars($p['name']) ?></a></td>
          <td><?= htmlspecialchars($p['ward_name']) ?></td>
          <td class="text-end">KSh <?= number_format((float)$p['budget_allocation']) ?></td>
          <td class="text-end">KSh <?= number_format((float)$p['amount_spent']) ?></td>
          <td><span class="badge status-<?= strtolower($p['status']) ?>"><?= htmlspecialchars($p['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$projects): ?><tr><td colspan="5" class="text-muted text-center py-4"><?= __t('no_records') ?></td></tr><?php endif; ?>
      </tbody>
    </table></div>
  </div>
  <?php endif; ?>
</div>
