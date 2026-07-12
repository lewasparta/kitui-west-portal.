<div class="page-header text-white py-4"><div class="container"><h2 class="fw-bold mb-0"><?= __t('nav_contact') ?></h2></div></div>
<div class="container my-5">
  <?php if ($contact): ?>
  <div class="row g-4 justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm text-center p-5 h-100">
        <i class="bi bi-whatsapp display-3 text-success"></i>
        <h5 class="fw-bold mt-3"><?= __t('whatsapp_us') ?></h5>
        <p class="text-muted small"><?= htmlspecialchars((string)$contact['whatsapp']) ?></p>
        <a class="btn btn-success btn-lg" target="_blank" rel="noopener" href="https://wa.me/<?= preg_replace('/[^0-9]/', '', (string)$contact['whatsapp']) ?>?text=Hello%20MP%20Office%20Kitui%20West"><i class="bi bi-whatsapp me-2"></i>WhatsApp</a>
      </div>
    </div>
    <div class="col-md-5">
      <div class="card shadow-sm text-center p-5 h-100">
        <i class="bi bi-telephone-fill display-3 text-gov"></i>
        <h5 class="fw-bold mt-3"><?= __t('call_us') ?></h5>
        <p class="text-muted small"><?= htmlspecialchars((string)$contact['phone']) ?></p>
        <a class="btn btn-gov btn-lg" href="tel:<?= htmlspecialchars((string)$contact['phone']) ?>"><i class="bi bi-telephone me-2"></i>Call Now</a>
      </div>
    </div>
    <div class="col-md-10">
      <div class="card shadow-sm p-4 text-center">
        <p class="mb-1"><i class="bi bi-geo-alt me-1 text-gov"></i><strong><?= htmlspecialchars((string)$contact['office_location']) ?></strong></p>
        <p class="mb-0 text-muted"><i class="bi bi-clock me-1"></i><?= htmlspecialchars((string)$contact['office_hours']) ?></p>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>
