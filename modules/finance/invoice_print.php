<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();

$invoiceId = (int) ($_GET['id'] ?? 0);
$scope = company_scope_sql('i.company_id');
$stmt = db()->prepare("SELECT i.*, c.name AS company_name, c.address AS company_address, t.trip_no FROM invoices i JOIN companies c ON c.id=i.company_id LEFT JOIN trips t ON t.id=i.trip_id WHERE i.id=:id AND {$scope} LIMIT 1");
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
$paid = 0.0;
foreach ($payments as $p) { $paid += (float) $p['amount']; }
$balance = (float) $invoice['total_amount'] - $paid;

require __DIR__ . '/../../includes/header.php';
?>
<style>
@media print {
  .no-print { display:none !important; }
  body { background:#fff; }
}
.invoice-box { max-width:900px; margin:20px auto; background:#fff; border:1px solid #ddd; padding:24px; }
</style>
<div class="invoice-box">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h3>CLN Invoice</h3>
      <p class="mb-1"><strong>Invoice:</strong> <?= e($invoice['invoice_no']) ?></p>
      <p class="mb-1"><strong>Trip:</strong> <?= e((string) $invoice['trip_no']) ?></p>
      <p class="mb-1"><strong>Date:</strong> <?= e($invoice['created_at']) ?></p>
      <p class="mb-1"><strong>Due:</strong> <?= e((string) $invoice['due_date']) ?></p>
    </div>
    <div class="text-end">
      <h5><?= e(APP_NAME) ?></h5>
      <p class="mb-0">Medessy Enterprises Limited</p>
    </div>
  </div>

  <hr>
  <h6>Bill To</h6>
  <p class="mb-1"><strong><?= e($invoice['company_name']) ?></strong></p>
  <p><?= e((string) $invoice['company_address']) ?></p>

  <table class="table table-sm">
    <tr><th>Description</th><th class="text-end">Amount (₦)</th></tr>
    <tr><td>Freight Subtotal</td><td class="text-end"><?= number_format((float) $invoice['subtotal'], 2) ?></td></tr>
    <tr><td>CLN Platform Fee</td><td class="text-end"><?= number_format((float) $invoice['platform_fee'], 2) ?></td></tr>
    <tr><td>VAT</td><td class="text-end"><?= number_format((float) $invoice['vat_amount'], 2) ?></td></tr>
    <tr><th>Total</th><th class="text-end"><?= number_format((float) $invoice['total_amount'], 2) ?></th></tr>
    <tr><td>Paid</td><td class="text-end"><?= number_format($paid, 2) ?></td></tr>
    <tr><th>Balance</th><th class="text-end"><?= number_format($balance, 2) ?></th></tr>
  </table>

  <h6>Payments</h6>
  <table class="table table-sm">
    <tr><th>Date</th><th>Method</th><th>Reference</th><th class="text-end">Amount</th></tr>
    <?php foreach ($payments as $p): ?>
      <tr><td><?= e($p['paid_at']) ?></td><td><?= e($p['method']) ?></td><td><?= e((string) $p['reference_no']) ?></td><td class="text-end"><?= number_format((float) $p['amount'],2) ?></td></tr>
    <?php endforeach; ?>
  </table>

  <div class="no-print mt-3 d-flex gap-2">
    <button class="btn btn-primary" onclick="window.print()">Print</button>
    <a class="btn btn-outline-secondary" href="/modules/finance/invoice_detail.php?id=<?= $invoiceId ?>">Back</a>
  </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
