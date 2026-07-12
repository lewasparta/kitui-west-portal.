<div class="container my-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow-sm text-center p-4">
        <?php $photo = Setting::get('mp_photo'); ?>
        <?php if ($photo): ?>
          <img src="<?= BASE_URL . '/' . htmlspecialchars($photo) ?>" class="rounded-circle mx-auto mb-3 object-fit-cover" style="width:180px;height:180px" alt="MP official photo">
        <?php else: ?>
          <div class="rounded-circle bg-light mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:180px;height:180px"><i class="bi bi-person fs-1 text-muted"></i></div>
        <?php endif; ?>
        <h4 class="fw-bold mb-0"><?= htmlspecialchars(Setting::get('mp_name', 'Hon. [MP Name]')) ?></h4>
        <p class="text-muted small"><?= htmlspecialchars(Setting::get('mp_position', 'Member of Parliament - Kitui West Constituency')) ?></p>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card shadow-sm p-4 mb-3">
        <h5 class="fw-bold text-gov">Biography</h5>
        <p><?= nl2br(htmlspecialchars(Setting::get('mp_bio'))) ?></p>
        <h5 class="fw-bold text-gov">Leadership Vision</h5>
        <p><?= nl2br(htmlspecialchars(Setting::get('mp_vision'))) ?></p>
        <h5 class="fw-bold text-gov">Development Goals</h5>
        <ul>
          <?php foreach (array_filter(array_map('trim', explode(';', Setting::get('mp_goals')))) as $goal): ?>
          <li><?= htmlspecialchars($goal) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php if ($message): ?>
      <div class="card shadow-sm p-4 mp-message">
        <h5 class="fw-bold text-gov"><?= htmlspecialchars($message['title']) ?></h5>
        <div><?= nl2br(htmlspecialchars($message['content'])) ?></div>
        <p class="mt-3 mb-0 fst-italic fw-semibold"><?= htmlspecialchars($message['signature']) ?></p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
