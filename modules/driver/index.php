<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();

$driverId = (int) ($_GET['driver_id'] ?? 1);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid token.');
        redirect('/modules/driver/index.php?driver_id=' . $driverId);
    }

    $tripId = (int) $_POST['trip_id'];
    $status = (string) $_POST['status'];
    $allowed = ['dispatched', 'in_transit', 'arrived', 'completed'];
    if (in_array($status, $allowed, true)) {
        $stmt = db()->prepare('UPDATE trips SET status=:status, actual_arrival=IF(:status IN (\'arrived\',\'completed\'), NOW(), actual_arrival) WHERE id=:id');
        $stmt->execute(['status' => $status, 'id' => $tripId]);
        flash('success', 'Trip status updated.');
    }
    redirect('/modules/driver/index.php?driver_id=' . $driverId);
}

$drivers = db()->query("SELECT id, full_name FROM drivers WHERE status='active' ORDER BY full_name")->fetchAll();
$stmt = db()->prepare('SELECT t.trip_no, t.id, t.qr_token, t.status, t.estimated_arrival, r.route_name, v.plate_no FROM trips t JOIN routes r ON r.id=t.route_id LEFT JOIN vehicles v ON v.id=t.vehicle_id WHERE t.driver_id=:driver_id ORDER BY t.id DESC');
$stmt->execute(['driver_id' => $driverId]);
$trips = $stmt->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Driver Portal</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <form method="get" class="mb-3">
        <label class="form-label">Driver</label>
        <select class="form-select" name="driver_id" onchange="this.form.submit()">
            <?php foreach ($drivers as $d): ?>
                <option value="<?= $d['id'] ?>" <?= $d['id'] === $driverId ? 'selected' : '' ?>><?= e($d['full_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <table class="table table-sm table-striped">
        <tr><th>Trip</th><th>Route</th><th>Vehicle</th><th>ETA</th><th>Status</th><th>Check-in</th><th>POD</th><th>Update</th></tr>
        <?php foreach ($trips as $t): ?>
            <tr>
                <td><a href="/modules/operations/trip_detail.php?id=<?= $t['id'] ?>"><?= e($t['trip_no']) ?></a></td>
                <td><?= e($t['route_name']) ?></td>
                <td><?= e((string) $t['plate_no']) ?></td>
                <td><?= e((string) $t['estimated_arrival']) ?></td>
                <td><?= e($t['status']) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-secondary" href="/modules/driver/checkin.php?token=<?= urlencode($t['qr_token']) ?>&type=pickup">Pickup</a>
                    <a class="btn btn-sm btn-outline-secondary" href="/modules/driver/checkin.php?token=<?= urlencode($t['qr_token']) ?>&type=delivery">Delivery</a>
                </td>
                <td><a class="btn btn-sm btn-outline-success" href="/modules/driver/pod.php?trip_id=<?= $t['id'] ?>">POD</a></td>
                <td>
                    <form method="post" class="d-flex gap-1">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="trip_id" value="<?= $t['id'] ?>">
                        <select class="form-select form-select-sm" name="status">
                            <option>dispatched</option><option>in_transit</option><option>arrived</option><option>completed</option>
                        </select>
                        <button class="btn btn-sm btn-primary">Update</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
