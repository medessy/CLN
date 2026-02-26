<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();
require_role(['super_admin', 'finance_officer', 'auditor']);

$month = trim((string) ($_GET['month'] ?? date('Y-m')));

$stmt = db()->prepare("SELECT DATE_FORMAT(i.created_at, '%Y-%m') AS ym, c.name AS company_name,
SUM(i.subtotal) AS subtotal, SUM(i.platform_fee) AS platform_fee, SUM(i.vat_amount) AS vat_amount,
SUM(i.total_amount) AS invoice_total
FROM invoices i JOIN companies c ON c.id=i.company_id
WHERE DATE_FORMAT(i.created_at, '%Y-%m') = :month
GROUP BY ym, c.name
ORDER BY c.name");
$stmt->execute(['month' => $month]);
$rows = $stmt->fetchAll();

$tkmStmt = db()->prepare("SELECT c.name AS company_name, SUM(ts.tkms) AS tkms
FROM trip_shipments ts
JOIN shipment_requests s ON s.id=ts.shipment_id
JOIN companies c ON c.id=s.company_id
JOIN trips t ON t.id=ts.trip_id
WHERE DATE_FORMAT(t.created_at, '%Y-%m') = :month
GROUP BY c.name ORDER BY c.name");
$tkmStmt->execute(['month' => $month]);
$tkmRows = $tkmStmt->fetchAll();
$tkmMap = [];
foreach ($tkmRows as $t) {
    $tkmMap[$t['company_name']] = (float) $t['tkms'];
}

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Settlement Ledger</h3>
    <p><a href="/modules/reports/export.php?type=settlement&month=<?= e($month) ?>">Export Settlement CSV</a></p>
    <form method="get" class="row g-2 mb-3" style="max-width:420px;">
        <div class="col-md-8"><input type="month" class="form-control" name="month" value="<?= e($month) ?>"></div>
        <div class="col-md-4"><button class="btn btn-primary w-100">Load</button></div>
    </form>

    <table class="table table-sm table-striped">
        <tr><th>Company</th><th>T-km</th><th>Subtotal</th><th>Platform Fee</th><th>VAT</th><th>Total Invoice</th></tr>
        <?php foreach ($rows as $r): ?>
            <tr>
                <td><?= e($r['company_name']) ?></td>
                <td><?= number_format($tkmMap[$r['company_name']] ?? 0, 2) ?></td>
                <td>₦<?= number_format((float) $r['subtotal'], 2) ?></td>
                <td>₦<?= number_format((float) $r['platform_fee'], 2) ?></td>
                <td>₦<?= number_format((float) $r['vat_amount'], 2) ?></td>
                <td>₦<?= number_format((float) $r['invoice_total'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
