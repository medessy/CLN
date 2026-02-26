<?php
require_once __DIR__ . '/../includes/functions.php';

$thresholdMins = 30;
$sql = "SELECT v.id, v.plate_no, t.id AS trip_id, t.trip_no
        FROM vehicles v
        JOIN trips t ON t.vehicle_id=v.id
        WHERE t.status IN ('dispatched','in_transit')
          AND (v.last_ping_at IS NULL OR v.last_ping_at < DATE_SUB(NOW(), INTERVAL :mins MINUTE))";
$stmt = db()->prepare($sql);
$stmt->bindValue(':mins', $thresholdMins, PDO::PARAM_INT);
$stmt->execute();
$offline = $stmt->fetchAll();

$users = db()->query("SELECT id FROM users WHERE status='active' AND role_id IN (SELECT id FROM roles WHERE name IN ('super_admin','ops_manager','dispatcher'))")->fetchAll();
$notif = db()->prepare('INSERT INTO notifications (user_id, title, body, is_read) VALUES (:user_id,:title,:body,0)');

foreach ($offline as $v) {
    foreach ($users as $u) {
        $notif->execute([
            'user_id' => (int) $u['id'],
            'title' => 'Tracker Offline Alert',
            'body' => sprintf('Vehicle %s on trip %s has no ping for over %d minutes.', $v['plate_no'], $v['trip_no'], $thresholdMins),
        ]);
    }
}

echo 'Offline on-trip vehicles: ' . count($offline) . PHP_EOL;
