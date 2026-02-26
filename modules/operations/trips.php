<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid token.');
        redirect('/modules/operations/trips.php');
    }

    if (($_POST['action'] ?? '') === 'create_trip') {
        $shipmentIds = array_map('intval', $_POST['shipment_ids'] ?? []);
        if (count($shipmentIds) < 1) {
            flash('danger', 'Select at least one shipment.');
            redirect('/modules/operations/trips.php');
        }

        $tripNo = 'TRP-' . date('Ymd') . '-' . str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT);
        $qrToken = bin2hex(random_bytes(16));
        $tripStmt = db()->prepare('INSERT INTO trips (trip_no, route_id, vehicle_id, driver_id, qr_token, status, estimated_arrival, backhaul_efficiency_pct) VALUES (:trip_no,:route_id,:vehicle_id,:driver_id,:qr_token,\'planned\',:eta,0)');
        $tripStmt->execute([
            'trip_no' => $tripNo,
            'route_id' => (int) $_POST['route_id'],
            'vehicle_id' => (int) $_POST['vehicle_id'],
            'driver_id' => (int) $_POST['driver_id'],
            'qr_token' => $qrToken,
            'eta' => (string) $_POST['estimated_arrival'],
        ]);
        $tripId = (int) db()->lastInsertId();

        $distStmt = db()->prepare('SELECT distance_km FROM routes WHERE id=:id');
        $distStmt->execute(['id' => (int) $_POST['route_id']]);
        $distance = (float) ($distStmt->fetchColumn() ?: 0);

        $capacityStmt = db()->prepare('SELECT capacity_tonnes FROM vehicles WHERE id=:id');
        $capacityStmt->execute(['id' => (int) $_POST['vehicle_id']]);
        $vehicleCapacity = (float) ($capacityStmt->fetchColumn() ?: 30);

        $totalWeight = 0.0;
        $linkStmt = db()->prepare('INSERT INTO trip_shipments (trip_id, shipment_id, leg, distance_km, tkms) VALUES (:trip_id,:shipment_id,:leg,:distance,:tkms)');
        $shipmentRead = db()->prepare('SELECT direction, cargo_weight_tonnes FROM shipment_requests WHERE id=:id');
        $shipmentUpdate = db()->prepare("UPDATE shipment_requests SET status='in_trip' WHERE id=:id");

        foreach ($shipmentIds as $sid) {
            $shipmentRead->execute(['id' => $sid]);
            $s = $shipmentRead->fetch();
            if (!$s) {
                continue;
            }
            $weight = (float) $s['cargo_weight_tonnes'];
            $tkms = $weight * $distance;
            $totalWeight += $weight;
            $linkStmt->execute([
                'trip_id' => $tripId,
                'shipment_id' => $sid,
                'leg' => $s['direction'] === 'northbound' ? 'backhaul' : 'outbound',
                'distance' => $distance,
                'tkms' => $tkms,
            ]);
            $shipmentUpdate->execute(['id' => $sid]);
        }

        $efficiency = $vehicleCapacity > 0 ? min(100, ($totalWeight / $vehicleCapacity) * 100) : 0;
        db()->prepare('UPDATE trips SET backhaul_efficiency_pct=:eff WHERE id=:id')->execute(['eff' => $efficiency, 'id' => $tripId]);

        flash('success', 'Trip created: ' . $tripNo);
    }

    if (($_POST['action'] ?? '') === 'update_status') {
        $tripId = (int) $_POST['trip_id'];
        $status = (string) $_POST['status'];
        $allowed = ['planned', 'dispatched', 'in_transit', 'arrived', 'completed'];
        if (in_array($status, $allowed, true)) {
            db()->prepare('UPDATE trips SET status=:status, actual_arrival=IF(:status IN (\'arrived\',\'completed\'),NOW(),actual_arrival) WHERE id=:id')
                ->execute(['status' => $status, 'id' => $tripId]);
            flash('success', 'Trip status updated.');
        }
    }

    redirect('/modules/operations/trips.php');
}

$trips = db()->query('SELECT t.*, v.plate_no, d.full_name AS driver_name, r.route_name FROM trips t LEFT JOIN vehicles v ON v.id=t.vehicle_id LEFT JOIN drivers d ON d.id=t.driver_id LEFT JOIN routes r ON r.id=t.route_id ORDER BY t.id DESC')->fetchAll();
$routes = db()->query('SELECT id, route_name FROM routes WHERE is_active=1 ORDER BY route_name')->fetchAll();
$vehicles = db()->query("SELECT id, plate_no FROM vehicles WHERE status='active' ORDER BY plate_no")->fetchAll();
$drivers = db()->query("SELECT id, full_name FROM drivers WHERE status='active' ORDER BY full_name")->fetchAll();
$pendingShipments = db()->query("SELECT id, reference_no, direction, cargo_weight_tonnes FROM shipment_requests WHERE status='pending' ORDER BY requested_date")->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Trip Management</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <form method="post" class="card p-3 mb-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="create_trip">
        <h5>Create Trip</h5>
        <div class="row g-2">
            <div class="col-md-3"><select class="form-select" name="route_id" required><?php foreach ($routes as $r): ?><option value="<?= $r['id'] ?>"><?= e($r['route_name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><select class="form-select" name="vehicle_id" required><?php foreach ($vehicles as $v): ?><option value="<?= $v['id'] ?>"><?= e($v['plate_no']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><select class="form-select" name="driver_id" required><?php foreach ($drivers as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['full_name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><input class="form-control" type="datetime-local" name="estimated_arrival" required></div>
        </div>
        <div class="mt-2">
            <label class="form-label">Attach pending shipments</label>
            <?php foreach ($pendingShipments as $s): ?>
                <div><label><input type="checkbox" name="shipment_ids[]" value="<?= $s['id'] ?>"> <?= e($s['reference_no']) ?> (<?= e($s['direction']) ?>, <?= e((string) $s['cargo_weight_tonnes']) ?>t)</label></div>
            <?php endforeach; ?>
        </div>
        <button class="btn btn-primary mt-2">Create Trip</button>
    </form>

    <table class="table table-striped table-sm">
        <tr><th>Trip No</th><th>Route</th><th>Vehicle</th><th>Driver</th><th>Status</th><th>Backhaul %</th><th>QR</th><th>Actions</th></tr>
        <?php foreach ($trips as $trip): ?>
            <tr>
                <td><a href="/modules/operations/trip_detail.php?id=<?= $trip['id'] ?>"><?= e($trip['trip_no']) ?></a></td>
                <td><?= e($trip['route_name'] ?? '-') ?></td>
                <td><?= e($trip['plate_no'] ?? '-') ?></td>
                <td><?= e($trip['driver_name'] ?? '-') ?></td>
                <td><?= e($trip['status']) ?></td>
                <td><?= e((string) $trip['backhaul_efficiency_pct']) ?></td>
                <td><code><?= e(substr($trip['qr_token'], 0, 8)) ?>...</code></td>
                <td>
                    <form method="post" class="d-flex gap-1">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="trip_id" value="<?= $trip['id'] ?>">
                        <select class="form-select form-select-sm" name="status">
                            <option>planned</option><option>dispatched</option><option>in_transit</option><option>arrived</option><option>completed</option>
                        </select>
                        <button class="btn btn-sm btn-outline-primary">Set</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
