<section class="hero text-white text-center d-flex align-items-center">
  <div class="container py-5">
    <p class="text-uppercase small letter-spacing mb-2 opacity-75">Republic of Kenya</p>
    <h1 class="display-4 fw-bold"><?= __t('hero_title') ?></h1>
    <h2 class="h4 fw-light mb-3"><?= __t('hero_subtitle') ?></h2>
    <p class="lead opacity-75"><?= __t('hero_lead') ?></p>
    <div class="mt-4">
      <a href="<?= BASE_URL ?>/index.php?r=projects/index" class="btn btn-gov btn-lg me-2"><?= __t('view_projects') ?></a>
      <a href="<?= BASE_URL ?>/index.php?r=home/mp-profile" class="btn btn-outline-light btn-lg"><?= __t('read_mp_message') ?></a>
    </div>
  </div>
</section>

<section class="container stat-cards">
  <div class="row g-3">
    <div class="col-6 col-md-3"><div class="card stat-card text-center p-3"><i class="bi bi-bricks fs-2 text-gov"></i><h3 class="fw-bold mb-0"><?= (int)$stats['total'] ?></h3><small class="text-muted"><?= __t('total_projects') ?></small></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card text-center p-3"><i class="bi bi-check-circle fs-2 text-success"></i><h3 class="fw-bold mb-0"><?= (int)$stats['completed'] ?></h3><small class="text-muted"><?= __t('completed') ?></small></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card text-center p-3"><i class="bi bi-cash-stack fs-2 text-gov"></i><h3 class="fw-bold mb-0">KSh <?= number_format((float)$stats['total_allocation'] / 1e6, 1) ?>M</h3><small class="text-muted"><?= __t('total_allocation') ?></small></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card text-center p-3"><i class="bi bi-mortarboard fs-2 text-gov"></i><h3 class="fw-bold mb-0"><?= (int)$bursary['beneficiaries'] ?></h3><small class="text-muted"><?= __t('bursary_beneficiaries') ?></small></div></div>
  </div>
</section>

<?php if ($message): ?>
<section class="container my-5">
  <div class="card border-0 shadow-sm mp-message">
    <div class="card-body p-4 p-md-5">
      <h3 class="fw-bold text-gov mb-3"><i class="bi bi-chat-quote me-2"></i><?= htmlspecialchars($message['title']) ?></h3>
      <div class="mp-message-content"><?= nl2br(htmlspecialchars($message['content'])) ?></div>
      <p class="mt-4 mb-0 fst-italic fw-semibold"><?= htmlspecialchars($message['signature']) ?></p>
      <small class="text-muted">Published: <?= htmlspecialchars(date('j F Y', strtotime($message['published_at']))) ?></small>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-gov mb-0"><?= __t('latest_projects') ?></h3>
    <a href="<?= BASE_URL ?>/index.php?r=projects/index" class="btn btn-sm btn-outline-success"><?= __t('view_all') ?></a>
  </div>
  <div class="row g-3">
    <?php foreach ($latest as $p): ?>
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 project-card shadow-sm">
        <div class="card-body">
          <span class="badge status-<?= strtolower($p['status']) ?>"><?= htmlspecialchars($p['status']) ?></span>
          <span class="badge bg-light text-dark border"><?= htmlspecialchars($p['category']) ?></span>
          <h6 class="fw-bold mt-2"><a class="stretched-link text-decoration-none text-dark" href="<?= BASE_URL ?>/index.php?r=projects/show&id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a></h6>
          <small class="text-muted"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($p['ward_name']) ?> &middot; <?= htmlspecialchars($p['fy_label']) ?></small>
          <p class="small mt-2 mb-0">KSh <?= number_format((float)$p['budget_allocation']) ?></p>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php if ($activities): ?>
<section class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold text-gov mb-0"><?= __t('recent_activities') ?></h3>
    <a href="<?= BASE_URL ?>/index.php?r=activities/index" class="btn btn-sm btn-outline-success"><?= __t('view_all') ?></a>
  </div>
  <div class="row g-3">
    <?php foreach ($activities as $a): ?>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm"><div class="card-body">
        <small class="text-success fw-semibold"><?= htmlspecialchars($a['activity_type']) ?> &middot; <?= htmlspecialchars(date('j M Y', strtotime($a['activity_date']))) ?></small>
        <h6 class="fw-bold mt-1"><?= htmlspecialchars($a['title']) ?></h6>
        <p class="small text-muted mb-0"><?= htmlspecialchars(mb_substr((string)$a['description'], 0, 120)) ?>...</p>
      </div></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
