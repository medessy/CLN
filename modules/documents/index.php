<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$user = require_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/documents/index.php');
    }

    try {
        $upload = upload_document($_FILES['document'] ?? []);
        $stmt = db()->prepare('INSERT INTO documents (company_id, trip_id, invoice_id, uploaded_by, document_type, original_name, stored_name, mime_type, file_size) VALUES (:company_id,:trip_id,:invoice_id,:uploaded_by,:doc_type,:original,:stored,:mime,:size)');
        $stmt->execute([
            'company_id' => !empty($_POST['company_id']) ? (int) $_POST['company_id'] : null,
            'trip_id' => !empty($_POST['trip_id']) ? (int) $_POST['trip_id'] : null,
            'invoice_id' => !empty($_POST['invoice_id']) ? (int) $_POST['invoice_id'] : null,
            'uploaded_by' => (int) $user['id'],
            'doc_type' => (string) $_POST['document_type'],
            'original' => $upload['original_name'],
            'stored' => $upload['stored_name'],
            'mime' => $upload['mime_type'],
            'size' => $upload['file_size'],
        ]);
        flash('success', 'Document uploaded.');
    } catch (Throwable $e) {
        flash('danger', $e->getMessage());
    }

    redirect('/modules/documents/index.php');
}

$scope = company_scope_sql('d.company_id');
$docs = db()->query("SELECT d.*, c.name AS company_name, t.trip_no, i.invoice_no FROM documents d LEFT JOIN companies c ON c.id=d.company_id LEFT JOIN trips t ON t.id=d.trip_id LEFT JOIN invoices i ON i.id=d.invoice_id WHERE {$scope} OR d.company_id IS NULL ORDER BY d.id DESC")->fetchAll();
$companies = db()->query('SELECT id, name FROM companies ORDER BY name')->fetchAll();
$trips = db()->query('SELECT id, trip_no FROM trips ORDER BY id DESC')->fetchAll();
$invoices = db()->query('SELECT id, invoice_no FROM invoices ORDER BY id DESC')->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Document Management</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <form method="post" enctype="multipart/form-data" class="card p-3 mb-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="row g-2">
            <div class="col-md-2"><select name="document_type" class="form-select"><option value="pod">pod</option><option value="waybill">waybill</option><option value="contract">contract</option><option value="general">general</option></select></div>
            <div class="col-md-3"><select name="company_id" class="form-select"><option value="">No company</option><?php foreach ($companies as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><select name="trip_id" class="form-select"><option value="">No trip</option><?php foreach ($trips as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['trip_no']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><select name="invoice_id" class="form-select"><option value="">No invoice</option><?php foreach ($invoices as $i): ?><option value="<?= $i['id'] ?>"><?= e($i['invoice_no']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><input class="form-control" type="file" name="document" required></div>
            <div class="col-md-1"><button class="btn btn-primary w-100">Upload</button></div>
        </div>
    </form>

    <table class="table table-sm table-striped">
        <tr><th>Type</th><th>File</th><th>Company</th><th>Trip</th><th>Invoice</th><th>Date</th><th>Download</th></tr>
        <?php foreach ($docs as $d): ?>
            <tr>
                <td><?= e($d['document_type']) ?></td>
                <td><?= e($d['original_name']) ?></td>
                <td><?= e((string) $d['company_name']) ?></td>
                <td><?= e((string) $d['trip_no']) ?></td>
                <td><?= e((string) $d['invoice_no']) ?></td>
                <td><?= e($d['created_at']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="/modules/documents/download.php?id=<?= $d['id'] ?>">Download</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
