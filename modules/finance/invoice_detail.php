<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();

$invoiceId = (int) ($_GET['id'] ?? 0);
$scope = company_scope_sql('i.company_id');
$stmt = db()->prepare("SELECT i.*, c.name AS company_name, t.trip_no FROM invoices i JOIN companies c ON c.id=i.company_id LEFT JOIN trips t ON t.id=i.trip_id WHERE i.id=:id AND {$scope} LIMIT 1");
$stmt->execute(['id' => $invoiceId]);
$invoice = $stmt->fetch();
if (!$invoice) {
    http_response_code(404);
    echo 'Invoice not found';
    exit;
}

$paymentsStmt = db()->prepare('SELECT * FROM payments WHERE invoice_id=:id ORDER BY paid_at DESC');
$paymentsStmt->execute(['id' => $invoiceId]);
$payments = $paymentsStmt->fetchAll();

$allocations = [];
$totalTkms = 0.0;
if (!empty($invoice['trip_id'])) {
    $allocStmt = db()->prepare('SELECT c.name AS company_name, s.company_id, SUM(ts.tkms) AS tkms
      FROM trip_shipments ts
      JOIN shipment_requests s ON s.id=ts.shipment_id
      JOIN companies c ON c.id=s.company_id
      WHERE ts.trip_id=:trip
      GROUP BY s.company_id, c.name
      ORDER BY tkms DESC');
    $allocStmt->execute(['trip' => (int) $invoice['trip_id']]);
    $allocations = $allocStmt->fetchAll();
    foreach ($allocations as $a) {
        $totalTkms += (float) $a['tkms'];
    }
}

$companyTkms = 0.0;
foreach ($allocations as $a) {
    if ((int) $a['company_id'] === (int) $invoice['company_id']) {
        $companyTkms = (float) $a['tkms'];
    }
}
$sharePct = $totalTkms > 0 ? ($companyTkms / $totalTkms) * 100 : 0;
$paidTotal = 0.0;
foreach ($payments as $p) {
    $paidTotal += (float) $p['amount'];
}
$balance = (float) $invoice['total_amount'] - $paidTotal;

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Invoice Detail: <?= e($invoice['invoice_no']) ?></h3>
    <p><a href="/modules/finance/invoice_print.php?id=<?= $invoiceId ?>" target="_blank">Print-Friendly Invoice</a></p>

    <div class="card p-3 mb-3">
        <div class="row">
            <div class="col-md-6">
                <p class="mb-1"><strong>Company:</strong> <?= e($invoice['company_name']) ?></p>
                <p class="mb-1"><strong>Trip:</strong> <?= e((string) $invoice['trip_no']) ?></p>
                <p class="mb-1"><strong>Status:</strong> <?= e($invoice['status']) ?></p>
                <p class="mb-1"><strong>Due Date:</strong> <?= e((string) $invoice['due_date']) ?></p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Subtotal:</strong> ₦<?= number_format((float) $invoice['subtotal'], 2) ?></p>
                <p class="mb-1"><strong>Platform Fee:</strong> ₦<?= number_format((float) $invoice['platform_fee'], 2) ?></p>
                <p class="mb-1"><strong>VAT:</strong> ₦<?= number_format((float) $invoice['vat_amount'], 2) ?></p>
                <p class="mb-1"><strong>Total:</strong> ₦<?= number_format((float) $invoice['total_amount'], 2) ?></p>
                <p class="mb-1"><strong>Paid:</strong> ₦<?= number_format($paidTotal, 2) ?> | <strong>Balance:</strong> ₦<?= number_format($balance, 2) ?></p>
            </div>
        </div>
    </div>

    <div class="card p-3 mb-3">
        <h5>T-km Allocation Transparency</h5>
        <p class="text-muted">This company: <?= number_format($companyTkms, 2) ?> T-km of <?= number_format($totalTkms, 2) ?> total trip T-km (<?= number_format($sharePct, 2) ?>% share).</p>
        <table class="table table-sm">
            <tr><th>Company</th><th>T-km</th><th>Share %</th></tr>
            <?php foreach ($allocations as $a): $pct = $totalTkms > 0 ? ((float)$a['tkms'] / $totalTkms) * 100 : 0; ?>
                <tr><td><?= e($a['company_name']) ?></td><td><?= number_format((float) $a['tkms'], 2) ?></td><td><?= number_format($pct, 2) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="card p-3">
        <h5>Payment History</h5>
        <table class="table table-sm">
            <tr><th>Date</th><th>Amount</th><th>Method</th><th>Reference</th></tr>
            <?php foreach ($payments as $p): ?>
                <tr><td><?= e($p['paid_at']) ?></td><td>₦<?= number_format((float) $p['amount'], 2) ?></td><td><?= e($p['method']) ?></td><td><?= e((string) $p['reference_no']) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
