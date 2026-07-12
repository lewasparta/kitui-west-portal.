<div class="d-flex align-items-center justify-content-center" style="min-height:100vh">
  <div class="card shadow p-4" style="max-width:400px;width:100%">
    <div class="text-center mb-3">
      <i class="bi bi-shield-lock display-4 text-success"></i>
      <h4 class="fw-bold mt-2">Admin Login</h4>
      <p class="text-muted small">Kitui West Constituency Portal</p>
    </div>
    <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/login/authenticate">
      <?= Csrf::field() ?>
      <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required autofocus></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
      <button class="btn btn-success w-100">Login</button>
    </form>
  </div>
</div>
