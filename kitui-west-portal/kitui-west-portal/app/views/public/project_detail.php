<div class="page-header text-white py-4"><div class="container">
  <h2 class="fw-bold mb-1"><?= htmlspecialchars($project['name']) ?></h2>
  <span class="badge status-<?= strtolower($project['status']) ?>"><?= htmlspecialchars($project['status']) ?></span>
  <span class="badge bg-light text-dark"><?= htmlspecialchars($project['category']) ?></span>
</div></div>
<div class="container my-4">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card shadow-sm p-4 mb-4">
        <h5 class="fw-bold text-gov">Description</h5>
        <p><?= nl2br(htmlspecialchars((string)$project['description'])) ?></p>
        <div class="row small">
          <div class="col-sm-6 mb-2"><strong><?= __t('ward') ?>:</strong> <?= htmlspecialchars($project['ward_name']) ?></div>
          <div class="col-sm-6 mb-2"><strong><?= __t('financial_year') ?>:</strong> <?= htmlspecialchars($project['fy_label']) ?></div>
          <div class="col-sm-6 mb-2"><strong>Location:</strong> <?= htmlspecialchars((string)$project['location_name']) ?></div>
          <div class="col-sm-6 mb-2"><strong><?= __t('gps') ?>:</strong>
            <?php if ($project['latitude'] !== null): ?>
              Latitude: <?= htmlspecialchars((string)$project['latitude']) ?>, Longitude: <?= htmlspecialchars((string)$project['longitude']) ?>
            <?php else: ?>&mdash;<?php endif; ?>
          </div>
          <div class="col-sm-6 mb-2"><strong><?= __t('contractor') ?>:</strong> <?= htmlspecialchars((string)($project['contractor_name'] ?: '—')) ?> <?= $project['contractor_contact'] ? '(' . htmlspecialchars($project['contractor_contact']) . ')' : '' ?></div>
          <div class="col-sm-6 mb-2"><strong><?= __t('timeline') ?>:</strong>
            <?= $project['start_date'] ? htmlspecialchars(date('j M Y', strtotime($project['start_date']))) : 'TBD' ?> &rarr;
            <?= $project['completion_date'] ? htmlspecialchars(date('j M Y', strtotime($project['completion_date']))) : 'Ongoing' ?></div>
        </div>
      </div>

      <?php
      $byPhase = ['before' => [], 'during' => [], 'after' => []];
      foreach ($images as $img) $byPhase[$img['phase']][] = $img;
      ?>
      <?php if ($images): ?>
      <div class="card shadow-sm p-4 mb-4">
        <h5 class="fw-bold text-gov mb-3">Before &amp; After Gallery</h5>
        <div class="row g-3">
          <?php foreach (['before' => __t('before'), 'during' => __t('during'), 'after' => __t('after')] as $phase => $label): ?>
            <?php if ($byPhase[$phase]): ?>
            <div class="col-md-4">
              <h6 class="small fw-bold text-uppercase text-muted"><?= $label ?></h6>
              <?php foreach ($byPhase[$phase] as $img): ?>
                <img src="<?= BASE_URL . '/' . htmlspecialchars($img['file_path']) ?>" class="img-fluid rounded mb-2 border" alt="<?= $label ?> photo" loading="lazy">
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($documents): ?>
      <div class="card shadow-sm p-4">
        <h5 class="fw-bold text-gov mb-3">Project Documents</h5>
        <ul class="list-group list-group-flush">
          <?php foreach ($documents as $d): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center px-0">
            <span><i class="bi bi-file-earmark-pdf text-danger me-2"></i><?= htmlspecialchars($d['title']) ?></span>
            <a class="btn btn-sm btn-outline-success" href="<?= BASE_URL . '/' . htmlspecialchars($d['file_path']) ?>" download><?= __t('download') ?></a>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm p-4">
        <h5 class="fw-bold text-gov">Financial Summary</h5>
        <p class="mb-1 small"><?= __t('budget') ?></p>
        <h4 class="fw-bold">KSh <?= number_format((float)$project['budget_allocation']) ?></h4>
        <p class="mb-1 small mt-3"><?= __t('spent') ?></p>
        <h5 class="text-success fw-bold">KSh <?= number_format((float)$project['amount_spent']) ?></h5>
        <?php $pct = $project['budget_allocation'] > 0 ? min(100, round($project['amount_spent'] / $project['budget_allocation'] * 100)) : 0; ?>
        <div class="progress my-2" style="height:10px"><div class="progress-bar bg-success" style="width:<?= $pct ?>%"></div></div>
        <small class="text-muted"><?= $pct ?>% of budget utilised</small>
      </div>
    </div>
  </div>
</div>
