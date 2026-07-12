<div class="page-header text-white py-4"><div class="container"><h2 class="fw-bold mb-0"><?= __t('nav_bursaries') ?></h2></div></div>
<div class="container my-4">
  <div class="row g-3 mb-4">
    <div class="col-md-6"><div class="card stat-card p-3 text-center"><small class="text-muted"><?= __t('bursary_beneficiaries') ?></small><h4 class="fw-bold"><?= (int)$stats['beneficiaries'] ?></h4></div></div>
    <div class="col-md-6"><div class="card stat-card p-3 text-center"><small class="text-muted"><?= __t('total_allocation') ?></small><h4 class="fw-bold">KSh <?= number_format((float)$stats['total_amount']) ?></h4></div></div>
  </div>

  <form class="row g-2 mb-4" method="get">
    <input type="hidden" name="r" value="bursaries/index">
    <div class="col-md-4"><input class="form-control" name="q" placeholder="<?= __t('student_name') ?> / <?= __t('institution') ?>..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"></div>
    <div class="col-6 col-md-2"><select name="ward" class="form-select"><option value=""><?= __t('ward') ?></option>
      <?php foreach ($wards as $w): ?><option value="<?= $w['id'] ?>" <?= (($_GET['ward'] ?? '') == $w['id']) ? 'selected' : '' ?>><?= htmlspecialchars($w['name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-2"><select name="fy" class="form-select"><option value=""><?= __t('financial_year') ?></option>
      <?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>" <?= (($_GET['fy'] ?? '') == $y['id']) ? 'selected' : '' ?>><?= htmlspecialchars($y['label']) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-2"><select name="category" class="form-select"><option value=""><?= __t('category') ?></option>
      <?php foreach (['Secondary','College','University','TVET'] as $c): ?><option <?= (($_GET['category'] ?? '') === $c) ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-2"><button class="btn btn-gov w-100"><?= __t('search') ?></button></div>
  </form>

  <div class="card shadow-sm mb-4">
    <div class="table-responsive"><table class="table table-striped align-middle mb-0">
      <thead class="table-success"><tr><th><?= __t('student_name') ?></th><th><?= __t('institution') ?></th><th><?= __t('ward') ?></th><th><?= __t('category') ?></th><th class="text-end"><?= __t('amount') ?></th><th><?= __t('year') ?></th></tr></thead>
      <tbody>
        <?php foreach ($rows as $b): ?>
        <tr><td><?= htmlspecialchars($b['student_name']) ?></td><td><?= htmlspecialchars($b['institution']) ?></td><td><?= htmlspecialchars($b['ward_name']) ?></td><td><?= htmlspecialchars($b['category']) ?></td><td class="text-end">KSh <?= number_format((float)$b['amount']) ?></td><td><?= htmlspecialchars($b['fy_label']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="6" class="text-muted text-center py-4"><?= __t('no_records') ?></td></tr><?php endif; ?>
      </tbody>
    </table></div>
  </div>

  <?php if ($workbooks): ?>
  <h5 class="fw-bold text-gov"><?= __t('bursary_workbooks') ?></h5>
  <ul class="list-group">
    <?php foreach ($workbooks as $wb): ?>
    <li class="list-group-item d-flex justify-content-between align-items-center">
      <span><i class="bi bi-file-earmark-excel text-success me-2"></i><?= htmlspecialchars($wb['title']) ?> <?= $wb['fy_label'] ? '(' . htmlspecialchars($wb['fy_label']) . ')' : '' ?></span>
      <a class="btn btn-sm btn-outline-success" href="<?= BASE_URL . '/' . htmlspecialchars($wb['file_path']) ?>" download="<?= htmlspecialchars((string)$wb['original_name']) ?>"><?= __t('download') ?></a>
    </li>
    <?php endforeach; ?>
  </ul>
  <?php endif; ?>
</div>
