<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();

$tripId = (int) ($_GET['id'] ?? 0);
$tripStmt = db()->prepare('SELECT t.*, r.route_name, r.origin_lat, r.origin_lng, r.destination_lat, r.destination_lng, d.full_name AS driver_name, v.plate_no FROM trips t JOIN routes r ON r.id=t.route_id LEFT JOIN drivers d ON d.id=t.driver_id LEFT JOIN vehicles v ON v.id=t.vehicle_id WHERE t.id=:id LIMIT 1');
$tripStmt->execute(['id' => $tripId]);
$trip = $tripStmt->fetch();
if (!$trip) {
    http_response_code(404);
    echo 'Trip not found';
    exit;
}

$shipmentsStmt = db()->prepare('SELECT s.reference_no, s.cargo_type, s.direction, ts.tkms, ts.leg FROM trip_shipments ts JOIN shipment_requests s ON s.id=ts.shipment_id WHERE ts.trip_id=:id');
$shipmentsStmt->execute(['id' => $tripId]);
$shipments = $shipmentsStmt->fetchAll();

$checkinsStmt = db()->prepare('SELECT tc.*, d.full_name driver_name FROM trip_checkins tc LEFT JOIN drivers d ON d.id=tc.driver_id WHERE tc.trip_id=:id ORDER BY tc.id DESC');
$checkinsStmt->execute(['id' => $tripId]);
$checkins = $checkinsStmt->fetchAll();

$docsStmt = db()->prepare('SELECT * FROM documents WHERE trip_id=:id ORDER BY id DESC');
$docsStmt->execute(['id' => $tripId]);
$docs = $docsStmt->fetchAll();

$pickupUrl = '/modules/driver/checkin.php?token=' . urlencode($trip['qr_token']) . '&type=pickup';
$deliveryUrl = '/modules/driver/checkin.php?token=' . urlencode($trip['qr_token']) . '&type=delivery';

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Trip Detail: <?= e($trip['trip_no']) ?></h3>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card p-3">
                <p class="mb-1"><strong>Route:</strong> <?= e($trip['route_name']) ?></p>
                <p class="mb-1"><strong>Vehicle:</strong> <?= e((string) $trip['plate_no']) ?></p>
                <p class="mb-1"><strong>Driver:</strong> <?= e((string) $trip['driver_name']) ?></p>
                <p class="mb-1"><strong>Status:</strong> <?= e($trip['status']) ?></p>
                <p class="mb-1"><strong>ETA:</strong> <?= e((string) $trip['estimated_arrival']) ?></p>
                <p class="mb-1"><strong>QR Token:</strong> <code><?= e($trip['qr_token']) ?></code></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h6>Driver Check-in Links</h6>
                <p class="mb-1"><a target="_blank" href="<?= e($pickupUrl) ?>">Pickup Check-in URL</a></p>
                <p class="mb-1"><a target="_blank" href="<?= e($deliveryUrl) ?>">Delivery Check-in URL</a></p>
                <p class="text-muted small mb-0">These links represent QR payload URLs for the driver portal.</p>
                <a class="btn btn-sm btn-outline-primary mt-2" href="/modules/driver/pod.php?trip_id=<?= $trip['id'] ?>">Open POD Workflow</a>
            </div>
        </div>
    </div>

    <div class="card p-3 mb-3">
        <h5>Trip Shipments</h5>
        <table class="table table-sm">
            <tr><th>Reference</th><th>Cargo Type</th><th>Direction</th><th>Leg</th><th>T-km</th></tr>
            <?php foreach ($shipments as $s): ?>
                <tr><td><?= e($s['reference_no']) ?></td><td><?= e($s['cargo_type']) ?></td><td><?= e($s['direction']) ?></td><td><?= e($s['leg']) ?></td><td><?= e((string) $s['tkms']) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="card p-3 mb-3">
        <h5>Check-in Timeline</h5>
        <table class="table table-sm">
            <tr><th>Time</th><th>Type</th><th>Driver</th><th>Coordinates</th><th>Geofence</th><th>Override</th></tr>
            <?php foreach ($checkins as $c): ?>
                <tr>
                    <td><?= e($c['created_at']) ?></td>
                    <td><?= e($c['checkin_type']) ?></td>
                    <td><?= e((string) $c['driver_name']) ?></td>
                    <td><?= e((string) $c['lat']) ?>, <?= e((string) $c['lng']) ?></td>
                    <td><?= (int) $c['geofence_pass'] === 1 ? 'PASS' : 'WARN' ?></td>
                    <td><?= e((string) $c['override_reason']) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="card p-3">
        <h5>POD Documents</h5>
        <table class="table table-sm">
            <tr><th>Type</th><th>Filename</th><th>Date</th></tr>
            <?php foreach ($docs as $d): ?>
                <tr><td><?= e($d['document_type']) ?></td><td><?= e($d['original_name']) ?></td><td><?= e($d['created_at']) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
