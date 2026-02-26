<?php
require_once __DIR__ . '/../includes/functions.php';
start_secure_session();
header('Content-Type: application/json');
require_auth();

$sql = 'SELECT id, plate_no, status, COALESCE(last_lat, 9.082) AS last_lat, COALESCE(last_lng, 8.6753) AS last_lng FROM vehicles';
echo json_encode(db()->query($sql)->fetchAll(), JSON_THROW_ON_ERROR);
