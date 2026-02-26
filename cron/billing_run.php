<?php
require_once __DIR__ . '/../includes/functions.php';
start_secure_session();

$vat = (float) setting('vat_rate', '7.5');
$platform = (float) setting('platform_fee_pct', '12');

$sql = "SELECT company_id, SUM(cargo_weight_tonnes * 1000) AS tkms FROM shipment_requests WHERE status='in_trip' GROUP BY company_id";
$rows = db()->query($sql)->fetchAll();

foreach ($rows as $row) {
    $subtotal = (float) $row['tkms'] * 50;
    $pf = $subtotal * ($platform / 100);
    $vatAmount = ($subtotal + $pf) * ($vat / 100);
    $total = $subtotal + $pf + $vatAmount;

    $stmt = db()->prepare('INSERT INTO invoices (company_id, invoice_no, subtotal, platform_fee, vat_amount, total_amount, status, due_date)
    VALUES (:company_id,:invoice_no,:subtotal,:platform_fee,:vat,:total,\'draft\',DATE_ADD(CURDATE(), INTERVAL 30 DAY))');
    $stmt->execute([
        'company_id' => $row['company_id'],
        'invoice_no' => 'INV-' . date('Ym') . '-' . str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT),
        'subtotal' => $subtotal,
        'platform_fee' => $pf,
        'vat' => $vatAmount,
        'total' => $total,
    ]);
}

echo "Billing run complete\n";
