<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();
require_role(['super_admin', 'finance_officer']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/pricing/index.php');
    }

    $stmt = db()->prepare('INSERT INTO vehicle_lease_schedules (vehicle_id, monthly_fixed_cost, cost_per_km, fuel_economy_kmpl, diesel_price_per_litre, dispatch_allowance, overhead_pct)
    VALUES (:vehicle_id,:fixed,:km,:fuel,:diesel,:allowance,:overhead)
    ON DUPLICATE KEY UPDATE monthly_fixed_cost=VALUES(monthly_fixed_cost), cost_per_km=VALUES(cost_per_km), fuel_economy_kmpl=VALUES(fuel_economy_kmpl), diesel_price_per_litre=VALUES(diesel_price_per_litre), dispatch_allowance=VALUES(dispatch_allowance), overhead_pct=VALUES(overhead_pct)');
    $stmt->execute([
        'vehicle_id' => (int) $_POST['vehicle_id'],
        'fixed' => (float) $_POST['monthly_fixed_cost'],
        'km' => (float) $_POST['cost_per_km'],
        'fuel' => (float) $_POST['fuel_economy_kmpl'],
        'diesel' => (float) $_POST['diesel_price_per_litre'],
        'allowance' => (float) $_POST['dispatch_allowance'],
        'overhead' => (float) $_POST['overhead_pct'],
    ]);

    flash('success', 'Lease schedule saved.');
    redirect('/modules/pricing/index.php');
}

$vehicles = db()->query('SELECT id, plate_no FROM vehicles ORDER BY plate_no')->fetchAll();
$schedules = db()->query('SELECT s.*, v.plate_no FROM vehicle_lease_schedules s JOIN vehicles v ON v.id=s.vehicle_id ORDER BY v.plate_no')->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Vehicle Pricing Module</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <form method="post" class="card p-3 mb-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="row g-2">
            <div class="col-md-2"><select class="form-select" name="vehicle_id"><?php foreach ($vehicles as $v): ?><option value="<?= $v['id'] ?>"><?= e($v['plate_no']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="monthly_fixed_cost" placeholder="Monthly fixed" required></div>
            <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="cost_per_km" placeholder="Cost/km" required></div>
            <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="fuel_economy_kmpl" placeholder="KM/L" required></div>
            <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="diesel_price_per_litre" placeholder="Diesel" required></div>
            <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="dispatch_allowance" placeholder="Allowance" required></div>
            <div class="col-md-2"><input class="form-control" type="number" step="0.01" name="overhead_pct" placeholder="Overhead %" required></div>
            <div class="col-md-2"><button class="btn btn-primary">Save</button></div>
        </div>
    </form>

    <table class="table table-sm table-striped">
        <tr><th>Vehicle</th><th>Fixed / month</th><th>Cost/km</th><th>Fuel KM/L</th><th>Diesel/L</th><th>Allowance</th><th>Overhead%</th><th>Fixed/km@6000km</th></tr>
        <?php foreach ($schedules as $s): $fixedPerKm = (float) $s['monthly_fixed_cost'] / 6000; ?>
            <tr>
                <td><?= e($s['plate_no']) ?></td>
                <td><?= number_format((float) $s['monthly_fixed_cost'], 2) ?></td>
                <td><?= number_format((float) $s['cost_per_km'], 2) ?></td>
                <td><?= e((string) $s['fuel_economy_kmpl']) ?></td>
                <td><?= number_format((float) $s['diesel_price_per_litre'], 2) ?></td>
                <td><?= number_format((float) $s['dispatch_allowance'], 2) ?></td>
                <td><?= e((string) $s['overhead_pct']) ?></td>
                <td><?= number_format($fixedPerKm, 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
