<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();
require_role(['super_admin', 'ops_manager', 'dispatcher']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/fleet/index.php');
    }

    if (($_POST['form_type'] ?? '') === 'vehicle') {
        $stmt = db()->prepare('INSERT INTO vehicles (plate_no, type, capacity_tonnes, cbm, status, assigned_company_id) VALUES (:plate_no,:type,:capacity,:cbm,:status,:company_id)');
        $stmt->execute([
            'plate_no' => strtoupper(trim((string) $_POST['plate_no'])),
            'type' => trim((string) $_POST['type']),
            'capacity' => (float) $_POST['capacity_tonnes'],
            'cbm' => (float) $_POST['cbm'],
            'status' => (string) $_POST['status'],
            'company_id' => !empty($_POST['assigned_company_id']) ? (int) $_POST['assigned_company_id'] : null,
        ]);
        flash('success', 'Vehicle added.');
    }

    if (($_POST['form_type'] ?? '') === 'driver') {
        $stmt = db()->prepare('INSERT INTO drivers (full_name, phone, license_no, status, kpi_star_rating) VALUES (:name,:phone,:license,:status,:rating)');
        $stmt->execute([
            'name' => trim((string) $_POST['full_name']),
            'phone' => trim((string) $_POST['phone']),
            'license' => trim((string) $_POST['license_no']),
            'status' => (string) $_POST['status'],
            'rating' => (float) $_POST['kpi_star_rating'],
        ]);
        flash('success', 'Driver added.');
    }

    redirect('/modules/fleet/index.php');
}

$vehicles = db()->query('SELECT v.*, c.name AS company_name FROM vehicles v LEFT JOIN companies c ON c.id=v.assigned_company_id ORDER BY v.id DESC')->fetchAll();
$drivers = db()->query('SELECT * FROM drivers ORDER BY id DESC')->fetchAll();
$companies = db()->query('SELECT id, name FROM companies ORDER BY name')->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Fleet & Driver Management</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <div class="row g-3">
        <div class="col-md-7">
            <div class="card p-3 mb-3">
                <h5>Vehicles</h5>
                <table class="table table-sm">
                    <tr><th>Plate</th><th>Type</th><th>Capacity</th><th>CBM</th><th>Status</th><th>Company</th></tr>
                    <?php foreach ($vehicles as $v): ?>
                        <tr><td><?= e($v['plate_no']) ?></td><td><?= e($v['type']) ?></td><td><?= e((string) $v['capacity_tonnes']) ?></td><td><?= e((string) $v['cbm']) ?></td><td><?= e($v['status']) ?></td><td><?= e((string) $v['company_name']) ?></td></tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <div class="card p-3">
                <h5>Drivers</h5>
                <table class="table table-sm">
                    <tr><th>Name</th><th>Phone</th><th>License</th><th>Status</th><th>KPI</th></tr>
                    <?php foreach ($drivers as $d): ?>
                        <tr><td><?= e($d['full_name']) ?></td><td><?= e($d['phone']) ?></td><td><?= e((string) $d['license_no']) ?></td><td><?= e($d['status']) ?></td><td><?= e((string) $d['kpi_star_rating']) ?></td></tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <div class="col-md-5">
            <form method="post" class="card p-3 mb-3">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="form_type" value="vehicle">
                <h5>Add Vehicle</h5>
                <input class="form-control mb-2" name="plate_no" placeholder="Plate number" required>
                <input class="form-control mb-2" name="type" placeholder="Vehicle type" required>
                <input class="form-control mb-2" type="number" step="0.01" name="capacity_tonnes" placeholder="Capacity (t)" required>
                <input class="form-control mb-2" type="number" step="0.01" name="cbm" placeholder="CBM" required>
                <select class="form-select mb-2" name="status"><option value="active">active</option><option value="maintenance">maintenance</option><option value="inactive">inactive</option></select>
                <select class="form-select mb-2" name="assigned_company_id"><option value="">Unassigned</option><?php foreach ($companies as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select>
                <button class="btn btn-primary">Add Vehicle</button>
            </form>

            <form method="post" class="card p-3">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="form_type" value="driver">
                <h5>Add Driver</h5>
                <input class="form-control mb-2" name="full_name" placeholder="Driver name" required>
                <input class="form-control mb-2" name="phone" placeholder="Phone" required>
                <input class="form-control mb-2" name="license_no" placeholder="License number">
                <select class="form-select mb-2" name="status"><option value="active">active</option><option value="inactive">inactive</option></select>
                <input class="form-control mb-2" type="number" step="0.1" max="5" min="1" name="kpi_star_rating" value="3.5" required>
                <button class="btn btn-primary">Add Driver</button>
            </form>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
