<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$user = require_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/finance/invoices.php');
    }

    if (($_POST['action'] ?? '') === 'generate_trip_invoice') {
        $tripId = (int) $_POST['trip_id'];
        $shipmentsStmt = db()->prepare('SELECT s.company_id, SUM(ts.tkms) AS tkms FROM trip_shipments ts JOIN shipment_requests s ON s.id=ts.shipment_id WHERE ts.trip_id=:trip GROUP BY s.company_id');
        $shipmentsStmt->execute(['trip' => $tripId]);
        $rows = $shipmentsStmt->fetchAll();
        $totalTkms = 0.0;
        foreach ($rows as $r) {
            $totalTkms += (float) $r['tkms'];
        }

        $platformFeePct = (float) setting('platform_fee_pct', '12');
        $vatRate = (float) setting('vat_rate', '7.5');
        $ratePerTkm = 50.0;
        $dueDays = (int) setting('payment_terms_days', '30');

        foreach ($rows as $r) {
            $companyTkms = (float) $r['tkms'];
            $share = $totalTkms > 0 ? $companyTkms / $totalTkms : 0;
            $subtotal = $share * $totalTkms * $ratePerTkm;
            $platformFee = $subtotal * ($platformFeePct / 100);
            $vat = ($subtotal + $platformFee) * ($vatRate / 100);
            $total = $subtotal + $platformFee + $vat;

            $invStmt = db()->prepare('INSERT INTO invoices (company_id, trip_id, invoice_no, subtotal, platform_fee, vat_amount, total_amount, status, due_date) VALUES (:company_id,:trip_id,:invoice_no,:subtotal,:platform_fee,:vat,:total,\'draft\',DATE_ADD(CURDATE(), INTERVAL :due_days DAY))');
            $invStmt->bindValue(':company_id', (int) $r['company_id'], PDO::PARAM_INT);
            $invStmt->bindValue(':trip_id', $tripId, PDO::PARAM_INT);
            $invStmt->bindValue(':invoice_no', 'INV-' . date('Ymd') . '-' . str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT));
            $invStmt->bindValue(':subtotal', $subtotal);
            $invStmt->bindValue(':platform_fee', $platformFee);
            $invStmt->bindValue(':vat', $vat);
            $invStmt->bindValue(':total', $total);
            $invStmt->bindValue(':due_days', $dueDays, PDO::PARAM_INT);
            $invStmt->execute();
        }

        flash('success', 'Draft invoices generated from trip.');
    }

    if (($_POST['action'] ?? '') === 'record_payment') {
        $invoiceId = (int) $_POST['invoice_id'];
        $amount = (float) $_POST['amount'];
        if ($amount <= 0) {
            flash('danger', 'Payment amount must be greater than zero.');
            redirect('/modules/finance/invoices.php');
        }
        db()->prepare('INSERT INTO payments (invoice_id, amount, method, reference_no, paid_at) VALUES (:invoice,:amount,:method,:ref,NOW())')
            ->execute([
                'invoice' => $invoiceId,
                'amount' => $amount,
                'method' => (string) $_POST['method'],
                'ref' => trim((string) $_POST['reference_no']),
            ]);

        $sumStmt = db()->prepare('SELECT COALESCE(SUM(amount),0) FROM payments WHERE invoice_id=:id');
        $sumStmt->execute(['id' => $invoiceId]);
        $paidTotal = (float) $sumStmt->fetchColumn();

        $invStmt = db()->prepare('SELECT total_amount FROM invoices WHERE id=:id');
        $invStmt->execute(['id' => $invoiceId]);
        $invoiceTotal = (float) $invStmt->fetchColumn();

        $status = $paidTotal <= 0 ? 'sent' : ($paidTotal < $invoiceTotal ? 'partially_paid' : 'paid');
        db()->prepare('UPDATE invoices SET status=:status WHERE id=:id')->execute(['status' => $status, 'id' => $invoiceId]);
        flash('success', 'Payment recorded.');
    }

    redirect('/modules/finance/invoices.php');
}

$scope = company_scope_sql('i.company_id');
$invoices = db()->query("SELECT i.*, c.name company_name FROM invoices i JOIN companies c ON c.id=i.company_id WHERE {$scope} ORDER BY i.id DESC")->fetchAll();
$trips = db()->query("SELECT id, trip_no FROM trips ORDER BY id DESC")->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Invoices & Settlement</h3>
    <p><a href="/modules/finance/billing_runs.php">Billing Runs</a> | <a href="/modules/finance/settlement.php">Settlement Ledger</a> | <a href="/modules/finance/export.php?type=invoice_aging">Export Invoice Aging CSV</a> | <a href="/modules/finance/export.php?type=payments">Export Payments CSV</a></p>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <?php if (is_medessy_user($user)): ?>
    <form method="post" class="card p-3 mb-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="generate_trip_invoice">
        <h6>Generate Draft Invoices from Trip</h6>
        <div class="row g-2">
            <div class="col-md-4"><select name="trip_id" class="form-select"><?php foreach ($trips as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['trip_no']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><button class="btn btn-primary">Generate</button></div>
        </div>
    </form>
    <?php endif; ?>

    <table class="table table-sm table-hover">
        <tr><th>Invoice #</th><th>Company</th><th>Subtotal</th><th>Platform Fee</th><th>VAT</th><th>Total</th><th>Status</th><th>Action</th></tr>
        <?php foreach ($invoices as $inv): ?>
            <tr>
                <td><a href="/modules/finance/invoice_detail.php?id=<?= $inv['id'] ?>"><?= e($inv['invoice_no']) ?></a></td>
                <td><?= e($inv['company_name']) ?></td>
                <td><?= number_format((float) $inv['subtotal'], 2) ?></td>
                <td><?= number_format((float) $inv['platform_fee'], 2) ?></td>
                <td><?= number_format((float) $inv['vat_amount'], 2) ?></td>
                <td><?= number_format((float) $inv['total_amount'], 2) ?></td>
                <td><?= e($inv['status']) ?></td>
                <td>
                    <form method="post" class="d-flex gap-1">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="record_payment">
                        <input type="hidden" name="invoice_id" value="<?= $inv['id'] ?>">
                        <input class="form-control form-control-sm" name="amount" type="number" step="0.01" placeholder="Amount">
                        <select name="method" class="form-select form-select-sm"><option>bank_transfer</option><option>cash</option></select>
                        <input class="form-control form-control-sm" name="reference_no" placeholder="Ref">
                        <button class="btn btn-sm btn-outline-primary">Pay</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
