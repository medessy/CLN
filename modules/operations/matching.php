<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();

$south = db()->query("SELECT * FROM shipment_requests WHERE direction='southbound' AND status='pending'")->fetchAll();
$north = db()->query("SELECT * FROM shipment_requests WHERE direction='northbound' AND status='pending'")->fetchAll();
$matches = [];

foreach ($south as $s) {
    foreach ($north as $n) {
        $score = 0;
        if ((int) $s['origin_route_id'] === (int) $n['destination_route_id']) {
            $score += 50;
        }
        $days = abs((int)((strtotime($s['requested_date']) - strtotime($n['requested_date'])) / 86400));
        $score += $days <= 2 ? 30 : ($days <= 5 ? 20 : ($days <= 10 ? 10 : ($days <= 14 ? 5 : 0)));
        $combined = (float) $s['cargo_weight_tonnes'] + (float) $n['cargo_weight_tonnes'];
        $score += $combined <= 30 ? 20 : ($combined <= 40 ? 10 : ($combined <= 60 ? 5 : 0));

        if ($score >= 20) {
            $matches[] = ['south' => $s, 'north' => $n, 'score' => $score, 'weight' => $combined];
        }
    }
}
usort($matches, fn($a, $b) => $b['score'] <=> $a['score']);

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Load Matching Suggestions</h3>
    <table class="table table-bordered table-sm">
        <tr><th>Southbound Ref</th><th>Northbound Ref</th><th>Score</th><th>Combined Weight</th><th>Rating</th></tr>
        <?php foreach ($matches as $m): $rating = $m['score'] >= 80 ? 'Excellent' : ($m['score'] >= 60 ? 'Good' : ($m['score'] >= 40 ? 'Fair' : 'Weak')); ?>
        <tr>
            <td><?= e($m['south']['reference_no']) ?></td>
            <td><?= e($m['north']['reference_no']) ?></td>
            <td><?= $m['score'] ?></td>
            <td><?= e((string) $m['weight']) ?> t</td>
            <td><?= $rating ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
