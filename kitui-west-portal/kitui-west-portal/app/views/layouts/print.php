<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Development Report — Kitui West</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  @media print { .no-print { display: none !important; } body { font-size: 12px; } }
  body { background: #fff; }
  .report-header { border-bottom: 4px solid #14532d; }
</style>
</head>
<body class="p-4">
<div class="no-print mb-3 text-end">
  <button class="btn btn-success" onclick="window.print()">Print / Save as PDF</button>
  <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>/index.php?r=admin/reports">Back</a>
</div>
<?= $content ?>
</body>
</html>
