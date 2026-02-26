<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$user = require_auth();

$token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));
$type = trim((string) ($_GET['type'] ?? $_POST['checkin_type'] ?? 'pickup'));
if (!in_array($type, ['pickup', 'delivery'], true)) {
    $type = 'pickup';
}

$tripStmt = db()->prepare('SELECT t.*, r.origin_lat, r.origin_lng, r.destination_lat, r.destination_lng FROM trips t JOIN routes r ON r.id=t.route_id WHERE t.qr_token=:token LIMIT 1');
$tripStmt->execute(['token' => $token]);
$trip = $tripStmt->fetch();
if (!$trip) {
    http_response_code(404);
    echo 'Invalid trip token';
    exit;
}

function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float {
    $earth = 6371000;
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
    return $earth * 2 * atan2(sqrt($a), sqrt(1-$a));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/driver/checkin.php?token=' . urlencode($token) . '&type=' . urlencode($type));
    }

    $lat = (float) ($_POST['lat'] ?? 0);
    $lng = (float) ($_POST['lng'] ?? 0);
    $override = trim((string) ($_POST['override_reason'] ?? ''));
    $radius = (float) setting('geofence_radius_m', '500');

    if ($type === 'pickup') {
        $targetLat = (float) ($trip['origin_lat'] ?? 0);
        $targetLng = (float) ($trip['origin_lng'] ?? 0);
        $nextStatus = 'dispatched';
    } else {
        $targetLat = (float) ($trip['destination_lat'] ?? 0);
        $targetLng = (float) ($trip['destination_lng'] ?? 0);
        $nextStatus = 'arrived';
    }

    $distance = ($targetLat === 0.0 && $targetLng === 0.0) ? 999999 : haversine($lat, $lng, $targetLat, $targetLng);
    $pass = $distance <= $radius ? 1 : 0;

    if ($pass === 0 && $override === '') {
        flash('danger', 'Outside geofence. Provide override reason.');
        redirect('/modules/driver/checkin.php?token=' . urlencode($token) . '&type=' . urlencode($type));
    }

    db()->prepare('INSERT INTO trip_checkins (trip_id, driver_id, checkin_type, lat, lng, geofence_pass, override_reason, created_at) VALUES (:trip_id,:driver_id,:type,:lat,:lng,:pass,:reason,NOW())')
        ->execute([
            'trip_id' => $trip['id'],
            'driver_id' => $trip['driver_id'],
            'type' => $type,
            'lat' => $lat,
            'lng' => $lng,
            'pass' => $pass,
            'reason' => $override !== '' ? $override : null,
        ]);

    db()->prepare('UPDATE trips SET status=:status WHERE id=:id')->execute(['status' => $nextStatus, 'id' => $trip['id']]);
    flash('success', 'Check-in recorded (' . ($pass ? 'PASS' : 'WARN') . ').');
    redirect('/modules/operations/trip_detail.php?id=' . $trip['id']);
}

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container" style="max-width:700px;">
    <h3>QR Check-in: <?= e($trip['trip_no']) ?> (<?= e($type) ?>)</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <form method="post" class="card p-3" id="checkin-form">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <input type="hidden" name="checkin_type" value="<?= e($type) ?>">
        <div class="row g-2">
            <div class="col-md-6"><label class="form-label">Latitude</label><input id="lat" class="form-control" name="lat" required></div>
            <div class="col-md-6"><label class="form-label">Longitude</label><input id="lng" class="form-control" name="lng" required></div>
            <div class="col-md-12"><label class="form-label">Override Reason (if outside geofence)</label><input class="form-control" name="override_reason"></div>
        </div>
        <div class="d-flex gap-2 mt-3">
            <button type="button" class="btn btn-outline-secondary" onclick="useLocation()">Use Current GPS</button>
            <button class="btn btn-primary">Submit Check-in</button>
        </div>
    </form>
</div>
<script>
function useLocation() {
  if (!navigator.geolocation) return;
  navigator.geolocation.getCurrentPosition((p) => {
    document.getElementById('lat').value = p.coords.latitude.toFixed(6);
    document.getElementById('lng').value = p.coords.longitude.toFixed(6);
  });
}
</script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
