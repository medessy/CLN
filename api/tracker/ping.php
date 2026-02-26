<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$imei = trim((string) ($_POST['imei'] ?? ''));
$lat = (float) ($_POST['lat'] ?? 0);
$lng = (float) ($_POST['lng'] ?? 0);
$speed = (float) ($_POST['speed_kmh'] ?? 0);
$odometer = (float) ($_POST['odometer'] ?? 0);
$heading = (float) ($_POST['heading'] ?? 0);
$ignition = (int) ($_POST['ignition'] ?? 0);

$deviceStmt = db()->prepare('SELECT id, vehicle_id FROM tracker_devices WHERE imei=:imei AND status=\'active\' LIMIT 1');
$deviceStmt->execute(['imei' => $imei]);
$device = $deviceStmt->fetch();

if (!$device) {
    http_response_code(404);
    echo json_encode(['error' => 'Unknown device']);
    exit;
}

$insert = db()->prepare('INSERT INTO tracker_pings (device_id, vehicle_id, lat, lng, speed_kmh, heading, ignition, odometer, pinged_at)
VALUES (:device_id,:vehicle_id,:lat,:lng,:speed,:heading,:ignition,:odometer,NOW())');
$insert->execute([
    'device_id' => $device['id'],
    'vehicle_id' => $device['vehicle_id'],
    'lat' => $lat,
    'lng' => $lng,
    'speed' => $speed,
    'heading' => $heading,
    'ignition' => $ignition,
    'odometer' => $odometer,
]);

$updateVehicle = db()->prepare('UPDATE vehicles SET last_ping_at=NOW(), last_lat=:lat, last_lng=:lng WHERE id=:id');
$updateVehicle->execute(['lat' => $lat, 'lng' => $lng, 'id' => $device['vehicle_id']]);

$speedLimit = (float) setting('speed_limit_kmh', '90');
if ($speed > $speedLimit) {
    $tripStmt = db()->prepare("SELECT id FROM trips WHERE vehicle_id=:vehicle_id AND status IN ('dispatched','in_transit') ORDER BY id DESC LIMIT 1");
    $tripStmt->execute(['vehicle_id' => $device['vehicle_id']]);
    $tripId = (int) $tripStmt->fetchColumn();

    if ($tripId > 0) {
        db()->prepare('UPDATE trips SET speed_violations = speed_violations + 1 WHERE id=:id')->execute(['id' => $tripId]);

        $users = db()->query("SELECT id FROM users WHERE status='active' AND role_id IN (SELECT id FROM roles WHERE name IN ('super_admin','ops_manager','dispatcher'))")->fetchAll();
        $notif = db()->prepare('INSERT INTO notifications (user_id, title, body, is_read) VALUES (:user_id,:title,:body,0)');
        foreach ($users as $u) {
            $notif->execute([
                'user_id' => (int) $u['id'],
                'title' => 'Speed Violation Alert',
                'body' => sprintf('Vehicle %d exceeded %.0f km/h at %.2f km/h on active trip #%d.', (int) $device['vehicle_id'], $speedLimit, $speed, $tripId),
            ]);
        }
    }
}

echo json_encode(['ok' => true]);
