<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();
require_role(['super_admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/admin/settings.php');
    }

    $keys = ['vat_rate', 'platform_fee_pct', 'speed_limit_kmh', 'geofence_radius_m', 'payment_terms_days'];
    $stmt = db()->prepare('UPDATE settings SET setting_value=:value WHERE setting_key=:key');
    foreach ($keys as $k) {
        $stmt->execute(['value' => trim((string) ($_POST[$k] ?? '')), 'key' => $k]);
    }
    flash('success', 'Settings updated.');
    redirect('/modules/admin/settings.php');
}

$keys = ['vat_rate', 'platform_fee_pct', 'speed_limit_kmh', 'geofence_radius_m', 'payment_terms_days'];
$data = [];
foreach ($keys as $k) {
    $data[$k] = setting($k);
}

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container" style="max-width:720px">
    <h3>Platform Settings</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>
    <form method="post" class="card p-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <?php foreach ($data as $k => $v): ?>
        <div class="mb-3">
            <label class="form-label"><?= e($k) ?></label>
            <input class="form-control" name="<?= e($k) ?>" value="<?= e($v) ?>">
        </div>
        <?php endforeach; ?>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
