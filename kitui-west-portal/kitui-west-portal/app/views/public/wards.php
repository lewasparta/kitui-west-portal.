<div class="page-header text-white py-4"><div class="container"><h2 class="fw-bold mb-0"><?= __t('nav_wards') ?></h2></div></div>
<div class="container my-4">
  <div class="row g-3">
    <?php foreach ($wards as $w): ?>
    <div class="col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm p-3">
        <h6 class="fw-bold text-gov"><i class="bi bi-geo me-1"></i><?= htmlspecialchars($w['name']) ?></h6>
        <ul class="list-unstyled small mb-0">
          <li class="d-flex justify-content-between border-bottom py-1"><span>Projects</span><strong><?= (int)$w['project_count'] ?></strong></li>
          <li class="d-flex justify-content-between border-bottom py-1"><span><?= __t('completed') ?></span><strong><?= (int)$w['completed_projects'] ?></strong></li>
          <li class="d-flex justify-content-between border-bottom py-1"><span><?= __t('total_allocation') ?></span><strong>KSh <?= number_format((float)$w['total_allocation']) ?></strong></li>
          <li class="d-flex justify-content-between py-1"><span><?= __t('bursary_beneficiaries') ?></span><strong><?= (int)$w['bursary_beneficiaries'] ?></strong></li>
        </ul>
        <a class="btn btn-sm btn-outline-success mt-2" href="<?= BASE_URL ?>/index.php?r=projects/index&ward=<?= (int)$w['id'] ?>"><?= __t('view_projects') ?></a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div>
