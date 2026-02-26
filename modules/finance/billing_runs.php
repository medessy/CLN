<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$user = require_auth();
require_role(['super_admin', 'finance_officer']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/finance/billing_runs.php');
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'preview_run') {
        $start = (string) $_POST['period_start'];
        $end = (string) $_POST['period_end'];

        $sql = "SELECT s.company_id, SUM(ts.tkms) AS tkms
                FROM trip_shipments ts
                JOIN shipment_requests s ON s.id = ts.shipment_id
                JOIN trips t ON t.id = ts.trip_id
                WHERE DATE(t.created_at) BETWEEN :start AND :end
                GROUP BY s.company_id";
        $stmt = db()->prepare($sql);
        $stmt->execute(['start' => $start, 'end' => $end]);
        $rows = $stmt->fetchAll();

        if (count($rows) === 0) {
            flash('danger', 'No trip data found in selected period.');
            redirect('/modules/finance/billing_runs.php');
        }

        $runNo = 'BR-' . date('Ymd') . '-' . str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT);
        $insertRun = db()->prepare('INSERT INTO billing_runs (run_no, period_start, period_end, status, total_tkms, total_amount, created_by, created_at, approved_at, issued_at)
            VALUES (:run_no,:start,:end,\'draft\',0,0,:created_by,NOW(),NULL,NULL)');
        $insertRun->execute(['run_no' => $runNo, 'start' => $start, 'end' => $end, 'created_by' => (int) $user['id']]);
        $runId = (int) db()->lastInsertId();

        $vatRate = (float) setting('vat_rate', '7.5');
        $platform = (float) setting('platform_fee_pct', '12');
        $ratePerTkm = 50.0;

        $totalTkms = 0.0;
        $totalAmount = 0.0;
        $lineStmt = db()->prepare('INSERT INTO billing_run_lines (billing_run_id, company_id, tkms, subtotal, platform_fee, vat_amount, total_amount, approved)
            VALUES (:run,:company,:tkms,:subtotal,:pf,:vat,:total,1)');

        foreach ($rows as $r) {
            $tkms = (float) $r['tkms'];
            $subtotal = $tkms * $ratePerTkm;
            $pf = $subtotal * ($platform / 100);
            $vat = ($subtotal + $pf) * ($vatRate / 100);
            $total = $subtotal + $pf + $vat;
            $lineStmt->execute([
                'run' => $runId,
                'company' => (int) $r['company_id'],
                'tkms' => $tkms,
                'subtotal' => $subtotal,
                'pf' => $pf,
                'vat' => $vat,
                'total' => $total,
            ]);
            $totalTkms += $tkms;
            $totalAmount += $total;
        }

        db()->prepare('UPDATE billing_runs SET total_tkms=:tkms, total_amount=:total WHERE id=:id')
            ->execute(['tkms' => $totalTkms, 'total' => $totalAmount, 'id' => $runId]);

        flash('success', 'Billing run preview created: ' . $runNo);
    }

    if ($action === 'approve_line') {
        $lineId = (int) $_POST['line_id'];
        $approved = (int) $_POST['approved'] === 1 ? 0 : 1;
        db()->prepare('UPDATE billing_run_lines SET approved=:approved WHERE id=:id')->execute(['approved' => $approved, 'id' => $lineId]);
        flash('success', 'Line approval updated.');
    }

    if ($action === 'issue_run') {
        $runId = (int) $_POST['run_id'];
        $runStmt = db()->prepare("SELECT * FROM billing_runs WHERE id=:id AND status='draft' LIMIT 1");
        $runStmt->execute(['id' => $runId]);
        $run = $runStmt->fetch();

        if ($run) {
            $linesStmt = db()->prepare('SELECT * FROM billing_run_lines WHERE billing_run_id=:id AND approved=1');
            $linesStmt->execute(['id' => $runId]);
            $lines = $linesStmt->fetchAll();
            $dueDays = (int) setting('payment_terms_days', '30');

            foreach ($lines as $line) {
                db()->prepare('INSERT INTO invoices (company_id, trip_id, invoice_no, subtotal, platform_fee, vat_amount, total_amount, status, due_date)
                    VALUES (:company_id,NULL,:invoice_no,:subtotal,:pf,:vat,:total,\'draft\',DATE_ADD(CURDATE(), INTERVAL :due DAY))')
                    ->execute([
                        'company_id' => (int) $line['company_id'],
                        'invoice_no' => 'INV-' . date('Ymd') . '-' . str_pad((string) random_int(1, 999), 3, '0', STR_PAD_LEFT),
                        'subtotal' => (float) $line['subtotal'],
                        'pf' => (float) $line['platform_fee'],
                        'vat' => (float) $line['vat_amount'],
                        'total' => (float) $line['total_amount'],
                        'due' => $dueDays,
                    ]);
            }

            db()->prepare("UPDATE billing_runs SET status='issued', approved_at=NOW(), issued_at=NOW() WHERE id=:id")
                ->execute(['id' => $runId]);
            flash('success', 'Billing run issued to invoices.');
        }
    }

    redirect('/modules/finance/billing_runs.php');
}

$runs = db()->query('SELECT br.*, u.full_name AS creator FROM billing_runs br JOIN users u ON u.id=br.created_by ORDER BY br.id DESC LIMIT 20')->fetchAll();
$currentRunId = (int) ($_GET['run_id'] ?? ($runs[0]['id'] ?? 0));
$lines = [];
if ($currentRunId > 0) {
    $lineStmt = db()->prepare('SELECT l.*, c.name AS company_name FROM billing_run_lines l JOIN companies c ON c.id=l.company_id WHERE l.billing_run_id=:id ORDER BY c.name');
    $lineStmt->execute(['id' => $currentRunId]);
    $lines = $lineStmt->fetchAll();
}

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Billing Runs</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <form method="post" class="card p-3 mb-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="preview_run">
        <h6>Create Billing Preview</h6>
        <div class="row g-2">
            <div class="col-md-3"><input class="form-control" type="date" name="period_start" required></div>
            <div class="col-md-3"><input class="form-control" type="date" name="period_end" required></div>
            <div class="col-md-2"><button class="btn btn-primary">Generate Preview</button></div>
        </div>
    </form>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card p-3">
                <h6>Recent Runs</h6>
                <ul class="list-group">
                    <?php foreach ($runs as $r): ?>
                        <li class="list-group-item">
                            <a href="/modules/finance/billing_runs.php?run_id=<?= $r['id'] ?>"><strong><?= e($r['run_no']) ?></strong></a><br>
                            <small><?= e($r['period_start']) ?> to <?= e($r['period_end']) ?></small><br>
                            <small>Status: <?= e($r['status']) ?> | Total: ₦<?= number_format((float) $r['total_amount'], 2) ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card p-3">
                <h6>Run Lines</h6>
                <table class="table table-sm">
                    <tr><th>Company</th><th>T-km</th><th>Total</th><th>Approved</th><th>Toggle</th></tr>
                    <?php foreach ($lines as $l): ?>
                        <tr>
                            <td><?= e($l['company_name']) ?></td>
                            <td><?= number_format((float) $l['tkms'], 2) ?></td>
                            <td>₦<?= number_format((float) $l['total_amount'], 2) ?></td>
                            <td><?= (int) $l['approved'] === 1 ? 'Yes' : 'No' ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="approve_line">
                                    <input type="hidden" name="line_id" value="<?= $l['id'] ?>">
                                    <input type="hidden" name="approved" value="<?= (int) $l['approved'] ?>">
                                    <button class="btn btn-sm btn-outline-secondary">Toggle</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
                <?php if ($currentRunId > 0): ?>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="issue_run">
                    <input type="hidden" name="run_id" value="<?= $currentRunId ?>">
                    <button class="btn btn-success btn-sm">Issue Approved Lines to Invoices</button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
