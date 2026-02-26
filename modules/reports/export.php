<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();

$type = (string) ($_GET['type'] ?? 'trips');

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="report-' . preg_replace('/[^a-z_]/', '', $type) . '.csv"');
$out = fopen('php://output', 'w');

if ($type === 'trips') {
    fputcsv($out, ['Trip No', 'Route', 'Status', 'Backhaul %', 'Speed Violations', 'Created At']);
    $rows = db()->query('SELECT t.trip_no, r.route_name, t.status, t.backhaul_efficiency_pct, t.speed_violations, t.created_at FROM trips t LEFT JOIN routes r ON r.id=t.route_id ORDER BY t.id DESC')->fetchAll();
    foreach ($rows as $r) {
        fputcsv($out, [$r['trip_no'], $r['route_name'], $r['status'], $r['backhaul_efficiency_pct'], $r['speed_violations'], $r['created_at']]);
    }
}

if ($type === 'driver_kpi') {
    $tolMins = (int) setting('on_time_tolerance_mins', '30');
    fputcsv($out, ['Driver', 'Total Trips', 'On Time Trips', 'On Time %', 'Speed Violations', 'Avg Backhaul %']);
    $sql = "SELECT d.full_name,
COUNT(t.id) AS trips_total,
SUM(CASE WHEN t.actual_arrival IS NOT NULL
          AND t.estimated_arrival IS NOT NULL
          AND t.actual_arrival <= DATE_ADD(t.estimated_arrival, INTERVAL :tol MINUTE) THEN 1 ELSE 0 END) AS on_time,
SUM(COALESCE(t.speed_violations,0)) AS speed_violations,
AVG(t.backhaul_efficiency_pct) AS avg_backhaul
FROM drivers d
LEFT JOIN trips t ON t.driver_id=d.id
GROUP BY d.id, d.full_name
ORDER BY on_time DESC, trips_total DESC";
    $stmt = db()->prepare($sql);
    $stmt->bindValue(':tol', $tolMins, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    foreach ($rows as $r) {
        $total = (int) $r['trips_total'];
        $onTime = (int) $r['on_time'];
        $onTimePct = $total > 0 ? ($onTime / $total) * 100 : 0;
        fputcsv($out, [$r['full_name'], $total, $onTime, number_format($onTimePct, 2), (int) $r['speed_violations'], number_format((float) ($r['avg_backhaul'] ?? 0), 2)]);
    }
}

if ($type === 'settlement') {
    $month = trim((string) ($_GET['month'] ?? date('Y-m')));
    fputcsv($out, ['Month', 'Company', 'T-km', 'Subtotal', 'Platform Fee', 'VAT', 'Total Invoice']);

    $stmt = db()->prepare("SELECT DATE_FORMAT(i.created_at, '%Y-%m') AS ym, c.name AS company_name,
SUM(i.subtotal) AS subtotal, SUM(i.platform_fee) AS platform_fee, SUM(i.vat_amount) AS vat_amount,
SUM(i.total_amount) AS invoice_total
FROM invoices i JOIN companies c ON c.id=i.company_id
WHERE DATE_FORMAT(i.created_at, '%Y-%m') = :month
GROUP BY ym, c.name
ORDER BY c.name");
    $stmt->execute(['month' => $month]);
    $rows = $stmt->fetchAll();

    $tkmStmt = db()->prepare("SELECT c.name AS company_name, SUM(ts.tkms) AS tkms
FROM trip_shipments ts
JOIN shipment_requests s ON s.id=ts.shipment_id
JOIN companies c ON c.id=s.company_id
JOIN trips t ON t.id=ts.trip_id
WHERE DATE_FORMAT(t.created_at, '%Y-%m') = :month
GROUP BY c.name ORDER BY c.name");
    $tkmStmt->execute(['month' => $month]);
    $tkmRows = $tkmStmt->fetchAll();
    $tkmMap = [];
    foreach ($tkmRows as $t) {
        $tkmMap[$t['company_name']] = (float) $t['tkms'];
    }

    foreach ($rows as $r) {
        fputcsv($out, [$r['ym'], $r['company_name'], $tkmMap[$r['company_name']] ?? 0, $r['subtotal'], $r['platform_fee'], $r['vat_amount'], $r['invoice_total']]);
    }
}

fclose($out);
exit;
