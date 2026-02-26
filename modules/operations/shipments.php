<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$user = require_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid token.');
        redirect('/modules/operations/shipments.php');
    }

    $companyId = is_medessy_user($user) ? (int) $_POST['company_id'] : (int) $user['company_id'];
    $weight = (float) $_POST['cargo_weight_tonnes'];
    $requestedDate = (string) $_POST['requested_date'];
    if ($weight <= 0 || strtotime($requestedDate) === false) {
        flash('danger', 'Enter valid weight and requested date.');
        redirect('/modules/operations/shipments.php');
    }
    $sql = 'INSERT INTO shipment_requests (company_id, reference_no, cargo_type, direction, origin_route_id, destination_route_id, cargo_weight_tonnes, requested_date, status, notes)
            VALUES (:company_id,:reference_no,:cargo_type,:direction,:origin_route_id,:destination_route_id,:cargo_weight_tonnes,:requested_date,\'pending\',:notes)';
    $stmt = db()->prepare($sql);
    $stmt->execute([
        'company_id' => $companyId,
        'reference_no' => trim((string) $_POST['reference_no']),
        'cargo_type' => (string) $_POST['cargo_type'],
        'direction' => (string) $_POST['direction'],
        'origin_route_id' => (int) $_POST['origin_route_id'],
        'destination_route_id' => (int) $_POST['destination_route_id'],
        'cargo_weight_tonnes' => $weight,
        'requested_date' => $requestedDate,
        'notes' => trim((string) $_POST['notes']),
    ]);
    flash('success', 'Shipment request added.');
    redirect('/modules/operations/shipments.php');
}

$shipments = db()->query('SELECT s.*, c.name AS company_name FROM shipment_requests s JOIN companies c ON c.id=s.company_id WHERE ' . company_scope_sql('s.company_id') . ' ORDER BY s.id DESC LIMIT 100')->fetchAll();
$companies = db()->query('SELECT id, name FROM companies ORDER BY name')->fetchAll();
$routes = db()->query('SELECT id, route_name FROM routes WHERE is_active=1 ORDER BY route_name')->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Shipment Requests</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>
    <form method="post" class="card p-3 mb-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="row g-2">
            <div class="col-md-2"><input class="form-control" name="reference_no" placeholder="Reference" required></div>
            <?php if (is_medessy_user($user)): ?>
                <div class="col-md-2"><select class="form-select" name="company_id" required><?php foreach ($companies as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
            <?php endif; ?>
            <div class="col-md-2"><select class="form-select" name="cargo_type"><option>finished_goods</option><option>raw_materials</option><option>general</option></select></div>
            <div class="col-md-1"><select class="form-select" name="direction"><option value="southbound">southbound</option><option value="northbound">northbound</option></select></div>
            <div class="col-md-2"><select class="form-select" name="origin_route_id"><?php foreach ($routes as $r): ?><option value="<?= $r['id'] ?>"><?= e($r['route_name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><select class="form-select" name="destination_route_id"><?php foreach ($routes as $r): ?><option value="<?= $r['id'] ?>"><?= e($r['route_name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-1"><input class="form-control" type="number" step="0.01" name="cargo_weight_tonnes" placeholder="Tons" required></div>
            <div class="col-md-2"><input class="form-control" type="date" name="requested_date" required></div>
            <div class="col-md-12"><textarea class="form-control" name="notes" rows="2" placeholder="Notes"></textarea></div>
            <div class="col-md-2"><button class="btn btn-primary w-100">Create</button></div>
        </div>
    </form>
    <table class="table table-striped table-sm">
        <tr><th>ID</th><th>Reference</th><th>Company</th><th>Direction</th><th>Weight</th><th>Status</th><th>Notes</th></tr>
        <?php foreach ($shipments as $s): ?>
            <tr><td><?= $s['id'] ?></td><td><?= e($s['reference_no']) ?></td><td><?= e($s['company_name']) ?></td><td><?= e($s['direction']) ?></td><td><?= e((string) $s['cargo_weight_tonnes']) ?>t</td><td><?= e($s['status']) ?></td><td><?= e((string) $s['notes']) ?></td></tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
