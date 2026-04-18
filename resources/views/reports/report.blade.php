<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>SEO Report</title>
  <style>
    body { font-family: DejaVu Sans, sans-serif; color:#111; }
    .card { border:1px solid #ddd; padding:16px; border-radius:10px; margin-top:16px; }
    h1 { margin:0; }
    .row { margin:8px 0; }
    .label { font-weight:bold; }
  </style>
</head>
<body>

  <h1>SEO Report</h1>

  <div class="card">
    <h3>Overview</h3>

    <div class="row"><span class="label">Total Pages Found:</span> {{ $totalPages }}</div>
    <div class="row"><span class="label">Healthy Pages:</span> {{ $healthyPages }}</div>
    <div class="row"><span class="label">Crawler Issues Total:</span> {{ $issuesTotal }}</div>
    <div class="row"><span class="label">Issues Fixed:</span> {{ $issuesFixed }}</div>
  </div>

</body>
</html>
