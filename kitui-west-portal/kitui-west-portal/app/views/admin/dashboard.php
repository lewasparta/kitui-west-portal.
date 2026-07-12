<h4 class="fw-bold mb-4">Dashboard</h4>
<div class="row g-3 mb-4">
  <?php
  $cards = [
    ['Total Projects', (int)$stats['total'], 'bi-bricks', 'primary'],
    ['Completed', (int)$stats['completed'], 'bi-check-circle', 'success'],
    ['Ongoing', (int)$stats['ongoing'], 'bi-arrow-repeat', 'warning'],
    ['Total Allocation', 'KSh ' . number_format((float)$stats['total_allocation'] / 1e6, 1) . 'M', 'bi-cash-stack', 'success'],
    ['Total Spending', 'KSh ' . number_format((float)$stats['total_spent'] / 1e6, 1) . 'M', 'bi-wallet2', 'info'],
    ['Bursary Beneficiaries', (int)$bursary['beneficiaries'], 'bi-mortarboard', 'primary'],
    ['Comments (' . $pendingComments . ' pending)', (int)$commentCount, 'bi-chat-dots', 'secondary'],
    ['MP Activities', (int)$activityCount, 'bi-calendar-event', 'dark'],
  ];
  foreach ($cards as [$label, $value, $icon, $color]): ?>
  <div class="col-6 col-lg-3"><div class="card shadow-sm p-3">
    <div class="d-flex align-items-center gap-3">
      <i class="bi <?= $icon ?> fs-2 text-<?= $color ?>"></i>
      <div><h5 class="fw-bold mb-0"><?= $value ?></h5><small class="text-muted"><?= $label ?></small></div>
    </div>
  </div></div>
  <?php endforeach; ?>
</div>

<div class="row g-3">
  <div class="col-lg-4"><div class="card shadow-sm p-3"><h6 class="fw-bold">Budget Distribution by Category</h6><canvas id="chartCategory"></canvas></div></div>
  <div class="col-lg-4"><div class="card shadow-sm p-3"><h6 class="fw-bold">Ward Comparison (Allocation)</h6><canvas id="chartWard"></canvas></div></div>
  <div class="col-lg-4"><div class="card shadow-sm p-3"><h6 class="fw-bold">Project Completion</h6><canvas id="chartStatus"></canvas></div></div>
</div>

<script>
const catData = <?= json_encode(array_map(fn($r) => ['label' => $r['category'], 'value' => (float)$r['total']], $byCategory)) ?>;
const wardData = <?= json_encode(array_map(fn($r) => ['label' => $r['name'], 'alloc' => (float)$r['allocation'], 'completed' => (int)$r['completed'], 'projects' => (int)$r['projects']], $byWard)) ?>;
const statusData = { completed: <?= (int)$stats['completed'] ?>, ongoing: <?= (int)$stats['ongoing'] ?>, planned: <?= (int)$stats['planned'] ?> };
const palette = ['#14532d','#16a34a','#65a30d','#ca8a04','#0891b2','#7c3aed','#db2777','#475569'];

new Chart(document.getElementById('chartCategory'), {
  type: 'doughnut',
  data: { labels: catData.map(d => d.label), datasets: [{ data: catData.map(d => d.value), backgroundColor: palette }] },
});
new Chart(document.getElementById('chartWard'), {
  type: 'bar',
  data: { labels: wardData.map(d => d.label), datasets: [{ label: 'Allocation (KSh)', data: wardData.map(d => d.alloc), backgroundColor: '#16a34a' }] },
  options: { plugins: { legend: { display: false } } },
});
new Chart(document.getElementById('chartStatus'), {
  type: 'pie',
  data: { labels: ['Completed', 'Ongoing', 'Planned'], datasets: [{ data: [statusData.completed, statusData.ongoing, statusData.planned], backgroundColor: ['#16a34a', '#ca8a04', '#64748b'] }] },
});
</script>
