<div class="page-header text-white py-4"><div class="container"><h2 class="fw-bold mb-0"><?= __t('nav_activities') ?></h2></div></div>
<div class="container my-4">
  <div class="row g-3">
    <?php foreach ($activities as $a): ?>
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow-sm">
        <?php if ($a['photo_path']): ?><img src="<?= BASE_URL . '/' . htmlspecialchars($a['photo_path']) ?>" class="card-img-top object-fit-cover" style="height:200px" alt="<?= htmlspecialchars($a['title']) ?>" loading="lazy"><?php endif; ?>
        <div class="card-body">
          <small class="text-success fw-semibold"><?= htmlspecialchars($a['activity_type']) ?> &middot; <?= htmlspecialchars(date('j M Y', strtotime($a['activity_date']))) ?></small>
          <h6 class="fw-bold mt-1"><?= htmlspecialchars($a['title']) ?></h6>
          <p class="small text-muted"><?= nl2br(htmlspecialchars((string)$a['description'])) ?></p>
          <?php if ($a['location']): ?><small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($a['location']) ?></small><?php endif; ?>
          <?php if ($a['document_path']): ?><div class="mt-2"><a class="btn btn-sm btn-outline-success" href="<?= BASE_URL . '/' . htmlspecialchars($a['document_path']) ?>" download><?= __t('download') ?></a></div><?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php if (!$activities): ?><p class="text-muted"><?= __t('no_records') ?></p><?php endif; ?>
  </div>
</div>
