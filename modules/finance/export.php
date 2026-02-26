<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();

$type = (string) ($_GET['type'] ?? 'invoice_aging');
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="finance-' . preg_replace('/[^a-z_]/', '', $type) . '.csv"');
$out = fopen('php://output', 'w');

if ($type === 'invoice_aging') {
    fputcsv($out, ['Invoice', 'Company', 'Status', 'Due Date', 'Total', 'Paid', 'Balance', 'Aging Days']);
    $scope = company_scope_sql('i.company_id');
    $rows = db()->query("SELECT i.id, i.invoice_no, c.name AS company_name, i.status, i.due_date, i.total_amount,
      COALESCE((SELECT SUM(p.amount) FROM payments p WHERE p.invoice_id=i.id),0) AS paid,
      DATEDIFF(CURDATE(), i.due_date) AS aging_days
      FROM invoices i JOIN companies c ON c.id=i.company_id WHERE {$scope} ORDER BY i.id DESC")->fetchAll();
    foreach ($rows as $r) {
        $balance = (float) $r['total_amount'] - (float) $r['paid'];
        fputcsv($out, [$r['invoice_no'], $r['company_name'], $r['status'], $r['due_date'], $r['total_amount'], $r['paid'], $balance, $r['aging_days']]);
    }
}

if ($type === 'payments') {
    fputcsv($out, ['Invoice', 'Company', 'Paid At', 'Method', 'Reference', 'Amount']);
    $scope = company_scope_sql('i.company_id');
    $rows = db()->query("SELECT i.invoice_no, c.name AS company_name, p.paid_at, p.method, p.reference_no, p.amount
      FROM payments p JOIN invoices i ON i.id=p.invoice_id JOIN companies c ON c.id=i.company_id
      WHERE {$scope} ORDER BY p.paid_at DESC")->fetchAll();
    foreach ($rows as $r) {
        fputcsv($out, [$r['invoice_no'], $r['company_name'], $r['paid_at'], $r['method'], $r['reference_no'], $r['amount']]);
    }
}

fclose($out);
exit;
