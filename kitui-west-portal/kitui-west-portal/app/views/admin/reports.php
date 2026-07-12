<h4 class="fw-bold mb-3">Report Generation</h4>
<div class="card shadow-sm p-4" style="max-width:600px">
  <p class="text-muted small">Generate the constituency development report for a financial year. The PDF report opens as a print-optimized page — use "Print / Save as PDF". The Excel export downloads the projects table.</p>
  <form method="get" class="row g-3">
    <input type="hidden" name="r" value="admin/reports/development">
    <div class="col-md-6"><label class="form-label">Financial Year</label><select class="form-select" name="fy">
      <?php foreach ($years as $y): ?><option value="<?= $y['id'] ?>"><?= htmlspecialchars($y['label']) ?></option><?php endforeach; ?></select></div>
    <div class="col-md-6 d-flex align-items-end gap-2">
      <button class="btn btn-success"><i class="bi bi-file-earmark-pdf me-1"></i>PDF Report</button>
      <button class="btn btn-outline-success" formaction="" onclick="this.form.r.value='admin/reports/excel'"><i class="bi bi-file-earmark-excel me-1"></i>Excel Export</button>
    </div>
  </form>
</div>
