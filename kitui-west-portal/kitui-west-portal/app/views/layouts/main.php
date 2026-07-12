<?php $siteName = Setting::get('site_name', 'Kitui West Portal'); $contact = (new Contact())->primary(); ?>
<!DOCTYPE html>
<html lang="<?= Lang::current() ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($siteName) ?></title>
<meta name="description" content="Official development and public participation transparency portal for Kitui West Constituency, Kenya.">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="gov-topbar py-1 small text-white">
  <div class="container d-flex justify-content-between">
    <span><i class="bi bi-bank me-1"></i>Republic of Kenya &mdash; National Assembly</span>
    <span>
      <a class="text-white text-decoration-none me-2" href="?<?= http_build_query(array_merge($_GET, ['lang' => 'en'])) ?>">EN</a>|
      <a class="text-white text-decoration-none ms-2" href="?<?= http_build_query(array_merge($_GET, ['lang' => 'sw'])) ?>">SW</a>
    </span>
  </div>
</div>
<nav class="navbar navbar-expand-lg navbar-dark gov-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php">
      <i class="bi bi-shield-check me-2"></i>Kitui West
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php?r=home/index"><?= __t('nav_home') ?></a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php?r=home/mp-profile"><?= __t('nav_mp') ?></a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php?r=projects/index"><?= __t('nav_projects') ?></a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php?r=finance/index"><?= __t('nav_finance') ?></a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php?r=bursaries/index"><?= __t('nav_bursaries') ?></a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php?r=wards/index"><?= __t('nav_wards') ?></a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php?r=activities/index"><?= __t('nav_activities') ?></a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php?r=documents/index"><?= __t('nav_documents') ?></a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php?r=comments/index"><?= __t('nav_comments') ?></a></li>
        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/index.php?r=contact/index"><?= __t('nav_contact') ?></a></li>
      </ul>
    </div>
  </div>
</nav>

<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="container mt-3"><div class="alert alert-<?= htmlspecialchars($f['type']) ?> alert-dismissible fade show">
  <?= htmlspecialchars($f['message']) ?><button class="btn-close" data-bs-dismiss="alert"></button>
</div></div>
<?php endif; ?>

<main><?= $content ?></main>

<?php if ($contact): ?>
<div class="floating-contacts">
  <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', (string)$contact['whatsapp']) ?>" target="_blank" rel="noopener" class="btn btn-success rounded-circle shadow" title="<?= __t('whatsapp_us') ?>"><i class="bi bi-whatsapp"></i></a>
  <a href="tel:<?= htmlspecialchars((string)$contact['phone']) ?>" class="btn btn-primary rounded-circle shadow" title="<?= __t('call_us') ?>"><i class="bi bi-telephone-fill"></i></a>
</div>
<?php endif; ?>

<footer class="gov-footer text-white mt-5 pt-5 pb-3">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-5">
        <h6 class="fw-bold text-uppercase"><?= htmlspecialchars($siteName) ?></h6>
        <p class="small opacity-75"><?= __t('footer_tagline') ?></p>
      </div>
      <div class="col-md-4">
        <h6 class="fw-bold text-uppercase">Quick Links</h6>
        <ul class="list-unstyled small">
          <li><a class="text-white-50" href="<?= BASE_URL ?>/index.php?r=projects/index"><?= __t('nav_projects') ?></a></li>
          <li><a class="text-white-50" href="<?= BASE_URL ?>/index.php?r=finance/index"><?= __t('nav_finance') ?></a></li>
          <li><a class="text-white-50" href="<?= BASE_URL ?>/index.php?r=bursaries/index"><?= __t('nav_bursaries') ?></a></li>
          <li><a class="text-white-50" href="<?= BASE_URL ?>/index.php?r=admin/login">Admin Login</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h6 class="fw-bold text-uppercase"><?= __t('nav_contact') ?></h6>
        <?php if ($contact): ?>
        <p class="small text-white-50 mb-1"><i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars((string)$contact['office_location']) ?></p>
        <p class="small text-white-50 mb-1"><i class="bi bi-telephone me-1"></i><?= htmlspecialchars((string)$contact['phone']) ?></p>
        <p class="small text-white-50"><i class="bi bi-clock me-1"></i><?= htmlspecialchars((string)$contact['office_hours']) ?></p>
        <?php endif; ?>
      </div>
    </div>
    <hr class="border-secondary">
    <p class="small text-center text-white-50 mb-0">&copy; <?= date('Y') ?> Office of the MP, Kitui West Constituency. All rights reserved.</p>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>
