<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$checks = ['db' => false, 'tables' => [], 'app' => APP_NAME, 'version' => APP_VERSION];

try {
    $pdo = db();
    $checks['db'] = true;

    $required = ['companies', 'users', 'trips', 'invoices', 'tracker_pings', 'settings'];
    foreach ($required as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '" . $table . "'");
        $checks['tables'][$table] = $stmt->fetchColumn() !== false;
    }

    $checks['ok'] = !in_array(false, $checks['tables'], true);
    echo json_encode($checks, JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500);
    $checks['ok'] = false;
    $checks['error'] = $e->getMessage();
    echo json_encode($checks);
}
