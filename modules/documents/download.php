<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$user = require_auth();

$docId = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT d.*, i.company_id AS invoice_company_id, t.id AS trip_exists FROM documents d LEFT JOIN invoices i ON i.id=d.invoice_id LEFT JOIN trips t ON t.id=d.trip_id WHERE d.id=:id LIMIT 1');
$stmt->execute(['id' => $docId]);
$doc = $stmt->fetch();

if (!$doc) {
    http_response_code(404);
    echo 'Document not found';
    exit;
}

$isAllowed = is_medessy_user($user) || ((int) $user['company_id'] > 0 && ((int) $doc['company_id'] === (int) $user['company_id'] || (int) $doc['invoice_company_id'] === (int) $user['company_id']));
if (!$isAllowed) {
    http_response_code(403);
    echo 'Access denied';
    exit;
}

$path = __DIR__ . '/../../uploads/' . $doc['stored_name'];
if (!is_file($path)) {
    http_response_code(404);
    echo 'File missing';
    exit;
}

header('Content-Type: ' . $doc['mime_type']);
header('Content-Length: ' . (string) filesize($path));
header('Content-Disposition: attachment; filename="' . str_replace('"', '', $doc['original_name']) . '"');
readfile($path);
exit;
