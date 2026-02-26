<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$user = require_auth();

$companyId = is_medessy_user($user) ? (int) ($_GET['company_id'] ?? $user['company_id']) : (int) $user['company_id'];
if ($companyId <= 0) {
    $companyId = (int) db()->query('SELECT id FROM companies ORDER BY id LIMIT 1')->fetchColumn();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid CSRF token.');
        redirect('/modules/company/index.php');
    }

    $stmt = db()->prepare('UPDATE companies SET name=:name, email=:email, phone=:phone, address=:address WHERE id=:id');
    $stmt->execute([
        'name' => trim((string) $_POST['name']),
        'email' => trim((string) $_POST['email']),
        'phone' => trim((string) $_POST['phone']),
        'address' => trim((string) $_POST['address']),
        'id' => $companyId,
    ]);
    flash('success', 'Company profile updated.');
    redirect('/modules/company/index.php?company_id=' . $companyId);
}

$companies = db()->query('SELECT id, name FROM companies ORDER BY name')->fetchAll();
$profileStmt = db()->prepare('SELECT * FROM companies WHERE id=:id LIMIT 1');
$profileStmt->execute(['id' => $companyId]);
$company = $profileStmt->fetch();

$usersStmt = db()->prepare('SELECT u.full_name, u.email, u.status, r.name AS role_name FROM users u JOIN roles r ON r.id=u.role_id WHERE u.company_id=:id ORDER BY u.id DESC');
$usersStmt->execute(['id' => $companyId]);
$users = $usersStmt->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Company Portal</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <?php if (is_medessy_user($user)): ?>
    <form method="get" class="mb-3">
        <label class="form-label">Switch Company</label>
        <select class="form-select" name="company_id" onchange="this.form.submit()">
            <?php foreach ($companies as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $c['id'] == $companyId ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <?php endif; ?>

    <?php if ($company): ?>
    <form method="post" class="card p-3 mb-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="row g-2">
            <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($company['name']) ?>"></div>
            <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" name="email" value="<?= e((string) $company['email']) ?>"></div>
            <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e((string) $company['phone']) ?>"></div>
            <div class="col-md-6"><label class="form-label">Address</label><input class="form-control" name="address" value="<?= e((string) $company['address']) ?>"></div>
        </div>
        <button class="btn btn-primary mt-3">Save Profile</button>
    </form>

    <div class="card p-3">
        <h5>Company Users</h5>
        <table class="table table-sm">
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr>
            <?php foreach ($users as $u): ?>
                <tr><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role_name']) ?></td><td><?= e($u['status']) ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
