<div class="page-header text-white py-4"><div class="container"><h2 class="fw-bold mb-0"><?= __t('nav_comments') ?></h2></div></div>
<div class="container my-4">
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card shadow-sm p-4">
        <h5 class="fw-bold text-gov"><?= __t('comment_form_title') ?></h5>
        <p class="small text-muted"><?= __t('comment_note') ?></p>
        <form method="post" action="<?= BASE_URL ?>/index.php?r=comments/store">
          <?= Csrf::field() ?>
          <div class="mb-3"><label class="form-label"><?= __t('your_name') ?> *</label><input class="form-control" name="name" required maxlength="120"></div>
          <div class="mb-3"><label class="form-label"><?= __t('phone_number') ?> *</label><input class="form-control" name="phone" required maxlength="20" placeholder="+2547..."></div>
          <div class="mb-3"><label class="form-label"><?= __t('ward') ?></label><select class="form-select" name="ward_id"><option value=""><?= __t('all') ?></option>
            <?php foreach ($wards as $w): ?><option value="<?= $w['id'] ?>"><?= htmlspecialchars($w['name']) ?></option><?php endforeach; ?></select></div>
          <div class="mb-3"><label class="form-label"><?= __t('your_comment') ?> *</label><textarea class="form-control" name="comment" rows="4" required maxlength="2000"></textarea></div>
          <button class="btn btn-gov"><?= __t('submit') ?></button>
        </form>
      </div>
    </div>
    <div class="col-lg-7">
      <?php foreach ($comments as $c): ?>
      <div class="card shadow-sm mb-3"><div class="card-body">
        <div class="d-flex justify-content-between">
          <h6 class="fw-bold mb-1"><i class="bi bi-person-circle me-1 text-success"></i><?= htmlspecialchars($c['name']) ?></h6>
          <small class="text-muted"><?= htmlspecialchars(date('j M Y', strtotime($c['created_at']))) ?></small>
        </div>
        <?php if ($c['ward_name']): ?><small class="text-muted"><?= htmlspecialchars($c['ward_name']) ?></small><?php endif; ?>
        <p class="mb-0 mt-1"><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
      </div></div>
      <?php endforeach; ?>
      <?php if (!$comments): ?><p class="text-muted"><?= __t('no_records') ?></p><?php endif; ?>
    </div>
  </div>
</div>
