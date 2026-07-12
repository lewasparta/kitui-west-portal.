<h4 class="fw-bold mb-3">Settings</h4>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="card shadow-sm p-4 mb-4">
      <h6 class="fw-bold">MP Profile &amp; Site</h6>
      <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/settings/save" enctype="multipart/form-data" class="row g-3">
        <?= Csrf::field() ?>
        <div class="col-12"><label class="form-label">Site Name</label><input class="form-control" name="site_name" value="<?= htmlspecialchars(Setting::get('site_name')) ?>"></div>
        <div class="col-md-6"><label class="form-label">MP Name</label><input class="form-control" name="mp_name" value="<?= htmlspecialchars(Setting::get('mp_name')) ?>"></div>
        <div class="col-md-6"><label class="form-label">Position</label><input class="form-control" name="mp_position" value="<?= htmlspecialchars(Setting::get('mp_position')) ?>"></div>
        <div class="col-12"><label class="form-label">MP Official Photo</label><input type="file" class="form-control" name="mp_photo" accept=".jpg,.jpeg,.png,.webp"></div>
        <div class="col-12"><label class="form-label">Biography</label><textarea class="form-control" name="mp_bio" rows="3"><?= htmlspecialchars(Setting::get('mp_bio')) ?></textarea></div>
        <div class="col-12"><label class="form-label">Leadership Vision</label><textarea class="form-control" name="mp_vision" rows="2"><?= htmlspecialchars(Setting::get('mp_vision')) ?></textarea></div>
        <div class="col-12"><label class="form-label">Development Goals (separate with ;)</label><input class="form-control" name="mp_goals" value="<?= htmlspecialchars(Setting::get('mp_goals')) ?>"></div>
        <hr>
        <h6 class="fw-bold">Contact MP Office</h6>
        <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= htmlspecialchars((string)($contact['phone'] ?? '')) ?>"></div>
        <div class="col-md-6"><label class="form-label">WhatsApp</label><input class="form-control" name="whatsapp" value="<?= htmlspecialchars((string)($contact['whatsapp'] ?? '')) ?>"></div>
        <div class="col-md-6"><label class="form-label">Office Location</label><input class="form-control" name="office_location" value="<?= htmlspecialchars((string)($contact['office_location'] ?? '')) ?>"></div>
        <div class="col-md-6"><label class="form-label">Office Hours</label><input class="form-control" name="office_hours" value="<?= htmlspecialchars((string)($contact['office_hours'] ?? '')) ?>"></div>
        <div class="col-12"><button class="btn btn-success">Save Settings</button></div>
      </form>
    </div>
    <div class="card shadow-sm p-4">
      <h6 class="fw-bold">Change Password</h6>
      <form method="post" action="<?= BASE_URL ?>/index.php?r=admin/settings/password" class="row g-3">
        <?= Csrf::field() ?>
        <div class="col-md-5"><label class="form-label">Current Password</label><input type="password" class="form-control" name="current_password" required></div>
        <div class="col-md-5"><label class="form-label">New Password (min 8 chars)</label><input type="password" class="form-control" name="new_password" required minlength="8"></div>
        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-success w-100">Change</button></div>
      </form>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card shadow-sm p-4">
      <h6 class="fw-bold">Admin Activity Log (last 100)</h6>
      <div style="max-height:600px;overflow-y:auto">
        <table class="table table-sm small">
          <tbody>
            <?php foreach ($logs as $l): ?>
            <tr><td class="text-muted text-nowrap"><?= htmlspecialchars($l['created_at']) ?></td><td><?= htmlspecialchars((string)$l['username']) ?></td><td><?= htmlspecialchars($l['action']) ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
