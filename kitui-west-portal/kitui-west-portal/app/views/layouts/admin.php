<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel — Kitui West Portal</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="admin-body">
<div class="d-flex">
  <aside class="admin-sidebar text-white p-3 d-none d-lg-block">
    <h5 class="fw-bold mb-4"><i class="bi bi-shield-lock me-2"></i>KW Admin</h5>
    <ul class="nav flex-column gap-1">
      <?php
      $items = [
        ['admin/dashboard', 'bi-speedometer2', 'Dashboard'],
        ['admin/projects', 'bi-bricks', 'Projects'],
        ['admin/bursaries', 'bi-mortarboard', 'Bursaries'],
        ['admin/wards', 'bi-geo', 'Wards'],
        ['admin/activities', 'bi-calendar-event', 'MP Activities'],
        ['admin/messages', 'bi-chat-quote', 'MP Messages'],
        ['admin/comments', 'bi-chat-dots', 'Comments'],
        ['admin/documents', 'bi-folder2-open', 'Documents'],
        ['admin/reports', 'bi-file-earmark-bar-graph', 'Reports'],
        ['admin/backups', 'bi-cloud-arrow-down', 'Backups'],
        ['admin/settings', 'bi-gear', 'Settings'],
      ];
      foreach ($items as [$r, $icon, $label]): ?>
      <li class="nav-item"><a class="nav-link text-white-50 px-2 py-1" href="<?= BASE_URL ?>/index.php?r=<?= $r ?>"><i class="bi <?= $icon ?> me-2"></i><?= $label ?></a></li>
      <?php endforeach; ?>
    </ul>
    <hr class="border-secondary">
    <a class="btn btn-outline-light btn-sm w-100" href="<?= BASE_URL ?>/index.php?r=admin/login/logout"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
  </aside>
  <div class="flex-grow-1">
    <nav class="navbar navbar-dark gov-navbar px-3">
      <span class="navbar-brand">Admin Panel</span>
      <span class="text-white-50 small">
        <i class="bi bi-person-circle me-1"></i><?= htmlspecialchars($_SESSION['admin_name'] ?? '') ?> (<?= htmlspecialchars($_SESSION['admin_role'] ?? '') ?>)
        <a class="btn btn-sm btn-outline-light ms-3 d-lg-none" href="<?= BASE_URL ?>/index.php?r=admin/login/logout">Logout</a>
        <a class="btn btn-sm btn-outline-light ms-2" target="_blank" href="<?= BASE_URL ?>/index.php">View Site</a>
      </span>
    </nav>
    <div class="p-4">
      <?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
      <div class="alert alert-<?= htmlspecialchars($f['type']) ?> alert-dismissible fade show"><?= htmlspecialchars($f['message']) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
      <?= $content ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
