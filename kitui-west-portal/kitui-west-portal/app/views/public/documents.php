<div class="page-header text-white py-4"><div class="container"><h2 class="fw-bold mb-0"><?= __t('nav_documents') ?></h2></div></div>
<div class="container my-4">
  <form class="row g-2 mb-4" method="get">
    <input type="hidden" name="r" value="documents/index">
    <div class="col-6 col-md-3"><select name="category" class="form-select"><option value=""><?= __t('category') ?></option>
      <?php foreach (['Budget','Project Report','Bursary','Public Notice','Other'] as $c): ?><option <?= (($_GET['category'] ?? '') === $c) ? 'selected' : '' ?>><?= $c ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-3"><select name="fy" class="form-select"><option value=""><?= __t('financial_year') ?></option>
      <?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>" <?= (($_GET['fy'] ?? '') == $y['id']) ? 'selected' : '' ?>><?= htmlspecialchars($y['label']) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-3"><select name="ward" class="form-select"><option value=""><?= __t('ward') ?></option>
      <?php foreach ($wards as $w): ?><option value="<?= $w['id'] ?>" <?= (($_GET['ward'] ?? '') == $w['id']) ? 'selected' : '' ?>><?= htmlspecialchars($w['name']) ?></option><?php endforeach; ?></select></div>
    <div class="col-6 col-md-3"><button class="btn btn-gov w-100"><?= __t('filter') ?></button></div>
  </form>
  <div class="card shadow-sm"><ul class="list-group list-group-flush">
    <?php foreach ($documents as $d): ?>
    <li class="list-group-item d-flex justify-content-between align-items-center">
      <div>
        <i class="bi bi-file-earmark-text text-success me-2"></i><strong><?= htmlspecialchars($d['title']) ?></strong>
        <small class="text-muted d-block ms-4"><?= htmlspecialchars($d['category']) ?><?= $d['fy_label'] ? ' · ' . htmlspecialchars($d['fy_label']) : '' ?><?= $d['ward_name'] ? ' · ' . htmlspecialchars($d['ward_name']) : '' ?></small>
      </div>
      <a class="btn btn-sm btn-outline-success" href="<?= BASE_URL . '/' . htmlspecialchars($d['file_path']) ?>" download="<?= htmlspecialchars((string)$d['original_name']) ?>"><?= __t('download') ?></a>
    </li>
    <?php endforeach; ?>
    <?php if (!$documents): ?><li class="list-group-item text-muted text-center py-4"><?= __t('no_records') ?></li><?php endif; ?>
  </ul></div>
</div>
