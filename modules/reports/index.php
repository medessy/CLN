<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();

$scope = company_scope_sql('s.company_id');
$shipments = (int) db()->query("SELECT COUNT(*) FROM shipment_requests s WHERE {$scope}")->fetchColumn();
$delivered = (int) db()->query("SELECT COUNT(*) FROM shipment_requests s WHERE {$scope} AND status='delivered'")->fetchColumn();
$invoiceTotal = (float) db()->query("SELECT COALESCE(SUM(i.total_amount),0) FROM invoices i WHERE " . company_scope_sql('i.company_id'))->fetchColumn();

$onTimeRate = (float) db()->query("SELECT COALESCE(AVG(CASE WHEN actual_arrival IS NOT NULL AND estimated_arrival IS NOT NULL AND actual_arrival <= DATE_ADD(estimated_arrival, INTERVAL " . (int) setting('on_time_tolerance_mins', '30') . " MINUTE) THEN 100 ELSE 0 END),0) FROM trips")->fetchColumn();
$speedViolations = (int) db()->query('SELECT COALESCE(SUM(speed_violations),0) FROM trips')->fetchColumn();
$avgBackhaul = (float) db()->query('SELECT COALESCE(AVG(backhaul_efficiency_pct),0) FROM trips')->fetchColumn();

$monthlyRows = db()->query("SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym, COUNT(*) as total FROM trips GROUP BY ym ORDER BY ym DESC LIMIT 6")->fetchAll();
$monthlyRows = array_reverse($monthlyRows);
$labels = array_map(fn($r) => $r['ym'], $monthlyRows);
$values = array_map(fn($r) => (int) $r['total'], $monthlyRows);

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Reports & Analytics</h3>
    <p><a href="/modules/reports/driver_kpi.php">Driver KPI Leaderboard</a> | <a href="/modules/reports/export.php?type=trips">Export Trips CSV</a> | <a href="/modules/reports/export.php?type=driver_kpi">Export Driver KPI CSV</a></p>

    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="card p-3"><h6>Total Shipments</h6><h4><?= $shipments ?></h4></div></div>
        <div class="col-md-4"><div class="card p-3"><h6>Delivered Shipments</h6><h4><?= $delivered ?></h4></div></div>
        <div class="col-md-4"><div class="card p-3"><h6>Invoice Value</h6><h4>₦<?= number_format($invoiceTotal, 2) ?></h4></div></div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4"><div class="card p-3"><h6>On-Time Rate</h6><h4><?= number_format($onTimeRate, 2) ?>%</h4></div></div>
        <div class="col-md-4"><div class="card p-3"><h6>Speed Violations</h6><h4><?= $speedViolations ?></h4></div></div>
        <div class="col-md-4"><div class="card p-3"><h6>Avg Backhaul</h6><h4><?= number_format($avgBackhaul, 2) ?>%</h4></div></div>
    </div>

    <div class="card p-3 mb-3">
        <h6>Trip Volume Trend</h6>
        <canvas id="trendChart" height="100"></canvas>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{ label: 'Trips', data: <?= json_encode($values) ?>, borderColor: '#3b82f6', fill: false }]
    }
});
</script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
