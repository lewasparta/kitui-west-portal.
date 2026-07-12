<div class="page-header text-white py-4"><div class="container"><h2 class="fw-bold mb-0"><?= __t('nav_projects') ?></h2></div></div>
<div class="container my-4">
  <form class="row g-2 mb-4" method="get">
    <input type="hidden" name="r" value="projects/index">
    <div class="col-md-3"><input class="form-control" name="q" placeholder="<?= __t('search') ?>..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"></div>
    <div class="col-6 col-md-2"><select name="fy" class="form-select"><option value=""><?= __t('financial_year') ?></option>
      <?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>" <?= (($_GET['fy'] ?? '') == $y['id']) ? 'selected' : '' ?>><?= htmlspecialchars($y['label']) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-2"><select name="ward" class="form-select"><option value=""><?= __t('ward') ?></option>
      <?php foreach ($wards as $w): ?><option value="<?= $w['id'] ?>" <?= (($_GET['ward'] ?? '') == $w['id']) ? 'selected' : '' ?>><?= htmlspecialchars($w['name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-2"><select name="category" class="form-select"><option value=""><?= __t('category') ?></option>
      <?php foreach (['Education','Water','Roads','Health','Agriculture','Youth','Women Empowerment','Other'] as $c): ?><option <?= (($_GET['category'] ?? '') === $c) ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-2"><select name="status" class="form-select"><option value=""><?= __t('status') ?></option>
      <?php foreach (['Planned','Ongoing','Completed'] as $s): ?><option <?= (($_GET['status'] ?? '') === $s) ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
    <div class="col-md-1"><button class="btn btn-gov w-100"><i class="bi bi-search"></i></button></div>
  </form>

  <?php if (!$projects): ?><p class="text-muted"><?= __t('no_records') ?></p><?php endif; ?>
  <div class="row g-3">
    <?php foreach ($projects as $p): ?>
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 project-card shadow-sm">
        <div class="card-body">
          <span class="badge status-<?= strtolower($p['status']) ?>"><?= htmlspecialchars($p['status']) ?></span>
          <span class="badge bg-light text-dark border"><?= htmlspecialchars($p['category']) ?></span>
          <h6 class="fw-bold mt-2"><a class="stretched-link text-decoration-none text-dark" href="<?= BASE_URL ?>/index.php?r=projects/show&id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a></h6>
          <small class="text-muted d-block"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($p['ward_name']) ?> &middot; <?= htmlspecialchars($p['fy_label']) ?></small>
          <div class="d-flex justify-content-between small mt-2">
            <span><?= __t('budget') ?>: <strong>KSh <?= number_format((float)$p['budget_allocation']) ?></strong></span>
            <span><?= __t('spent') ?>: KSh <?= number_format((float)$p['amount_spent']) ?></span>
          </div>
          <?php $pct = $p['budget_allocation'] > 0 ? min(100, round($p['amount_spent'] / $p['budget_allocation'] * 100)) : 0; ?>
          <div class="progress mt-2" style="height:6px"><div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
