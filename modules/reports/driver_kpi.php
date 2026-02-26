<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();

$tolMins = (int) setting('on_time_tolerance_mins', '30');

$sql = "SELECT d.id, d.full_name,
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

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Driver KPI Leaderboard</h3>
    <p class="text-muted">On-time tolerance: <?= $tolMins ?> minutes.</p>

    <table class="table table-sm table-striped">
        <tr><th>Driver</th><th>Total Trips</th><th>On-Time Trips</th><th>On-Time %</th><th>Speed Violations</th><th>Avg Backhaul %</th><th>KPI Stars</th></tr>
        <?php foreach ($rows as $r):
            $total = (int) $r['trips_total'];
            $onTime = (int) $r['on_time'];
            $onTimePct = $total > 0 ? ($onTime / $total) * 100 : 0;
            $violations = (int) $r['speed_violations'];
            $stars = 3.0 + (($onTimePct - 50) / 50) - min(1.5, $violations * 0.1);
            $stars = max(1.0, min(5.0, $stars));
        ?>
            <tr>
                <td><?= e($r['full_name']) ?></td>
                <td><?= $total ?></td>
                <td><?= $onTime ?></td>
                <td><?= number_format($onTimePct, 2) ?>%</td>
                <td><?= $violations ?></td>
                <td><?= number_format((float) ($r['avg_backhaul'] ?? 0), 2) ?>%</td>
                <td><?= number_format($stars, 1) ?> ★</td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
