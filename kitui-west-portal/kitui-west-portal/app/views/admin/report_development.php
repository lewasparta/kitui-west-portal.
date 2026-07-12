<div class="report-header pb-3 mb-4 text-center">
  <h6 class="text-uppercase mb-1">Republic of Kenya — National Assembly</h6>
  <h3 class="fw-bold mb-1">KITUI WEST DEVELOPMENT REPORT <?= htmlspecialchars($fy['label']) ?></h3>
  <p class="text-muted mb-0">Office of the Member of Parliament — Kitui West Constituency</p>
</div>

<?php if ($message): ?>
<h5 class="fw-bold">Message from the MP</h5>
<p style="white-space:pre-line"><?= htmlspecialchars($message['content']) ?></p>
<p class="fst-italic fw-semibold"><?= htmlspecialchars($message['signature']) ?></p>
<hr>
<?php endif; ?>

<h5 class="fw-bold">Financial Summary</h5>
<?php $remaining = (float)$fy['total_allocation'] - (float)$summary['spent']; ?>
<table class="table table-bordered w-auto">
  <tr><th>Total Allocation</th><td>KSh <?= number_format((float)$fy['total_allocation']) ?></td></tr>
  <tr><th>Projects Funded</th><td><?= (int)$summary['projects_funded'] ?></td></tr>
  <tr><th>Money Spent</th><td>KSh <?= number_format((float)$summary['spent']) ?></td></tr>
  <tr><th>Remaining Balance</th><td>KSh <?= number_format($remaining) ?></td></tr>
  <tr><th>Bursary Beneficiaries (all years)</th><td><?= (int)$bursaryStats['beneficiaries'] ?> (KSh <?= number_format((float)$bursaryStats['total_amount']) ?>)</td></tr>
</table>

<h5 class="fw-bold mt-4">Projects — <?= htmlspecialchars($fy['label']) ?></h5>
<table class="table table-bordered table-sm">
  <thead class="table-light"><tr><th>Project Name</th><th>Ward</th><th>Category</th><th class="text-end">Allocated</th><th class="text-end">Spent</th><th>Status</th></tr></thead>
  <tbody>
    <?php foreach ($projects as $p): ?>
    <tr><td><?= htmlspecialchars($p['name']) ?></td><td><?= htmlspecialchars($p['ward_name']) ?></td><td><?= htmlspecialchars($p['category']) ?></td>
    <td class="text-end"><?= number_format((float)$p['budget_allocation']) ?></td><td class="text-end"><?= number_format((float)$p['amount_spent']) ?></td><td><?= htmlspecialchars($p['status']) ?></td></tr>
    <?php endforeach; ?>
  </tbody>
</table>

<h5 class="fw-bold mt-4">Ward Distribution</h5>
<table class="table table-bordered table-sm">
  <thead class="table-light"><tr><th>Ward</th><th class="text-end">Projects</th><th class="text-end">Completed</th><th class="text-end">Allocation</th><th class="text-end">Bursary Beneficiaries</th></tr></thead>
  <tbody>
    <?php foreach ($wards as $w): ?>
    <tr><td><?= htmlspecialchars($w['name']) ?></td><td class="text-end"><?= (int)$w['project_count'] ?></td><td class="text-end"><?= (int)$w['completed_projects'] ?></td>
    <td class="text-end"><?= number_format((float)$w['total_allocation']) ?></td><td class="text-end"><?= (int)$w['bursary_beneficiaries'] ?></td></tr>
    <?php endforeach; ?>
  </tbody>
</table>
<p class="small text-muted mt-4">Generated on <?= date('j F Y, H:i') ?> — Kitui West Constituency Development &amp; Public Participation Portal</p>
