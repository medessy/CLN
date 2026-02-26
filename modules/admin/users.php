<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$actor = require_auth();
require_role(['super_admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/admin/users.php');
    }

    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'create') {
        $email = trim((string) $_POST['email']);
        $password = (string) $_POST['password'];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            flash('danger', 'Enter valid email and minimum 8-char password.');
            redirect('/modules/admin/users.php');
        }

        $exists = db()->prepare('SELECT COUNT(*) FROM users WHERE email=:email');
        $exists->execute(['email' => $email]);
        if ((int) $exists->fetchColumn() > 0) {
            flash('danger', 'Email already exists.');
            redirect('/modules/admin/users.php');
        }

        $roleId = (int) $_POST['role_id'];
        $companyId = !empty($_POST['company_id']) ? (int) $_POST['company_id'] : null;
        $stmt = db()->prepare('INSERT INTO users (company_id, role_id, full_name, email, password_hash, status) VALUES (:company_id,:role_id,:full_name,:email,:password_hash,\'active\')');
        $stmt->execute([
            'company_id' => $companyId,
            'role_id' => $roleId,
            'full_name' => trim((string) $_POST['full_name']),
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
        ]);
        $id = (int) db()->lastInsertId();
        audit_log((int) $actor['id'], 'user:create', 'users', $id, ['email' => $email]);
        flash('success', 'User created.');
    }

    if ($action === 'toggle') {
        $id = (int) $_POST['user_id'];
        $status = (string) $_POST['status'] === 'active' ? 'inactive' : 'active';
        db()->prepare('UPDATE users SET status=:status WHERE id=:id')->execute(['status' => $status, 'id' => $id]);
        audit_log((int) $actor['id'], 'user:toggle', 'users', $id, ['status' => $status]);
        flash('success', 'User status changed.');
    }

    redirect('/modules/admin/users.php');
}

$users = db()->query('SELECT u.*, c.name AS company_name, r.name AS role_name FROM users u LEFT JOIN companies c ON c.id=u.company_id JOIN roles r ON r.id=u.role_id ORDER BY u.id DESC')->fetchAll();
$companies = db()->query('SELECT id, name FROM companies ORDER BY name')->fetchAll();
$roles = db()->query('SELECT id, name FROM roles ORDER BY id')->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Super Admin: Users</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <form method="post" class="card p-3 mb-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="create">
        <div class="row g-2">
            <div class="col-md-3"><input class="form-control" name="full_name" placeholder="Full name" required></div>
            <div class="col-md-3"><input class="form-control" type="email" name="email" placeholder="Email" required></div>
            <div class="col-md-2"><input class="form-control" type="password" name="password" placeholder="Password" required></div>
            <div class="col-md-2"><select class="form-select" name="role_id"><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>"><?= e($r['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><select class="form-select" name="company_id"><option value="">No company</option><?php foreach ($companies as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><button class="btn btn-primary">Create User</button></div>
        </div>
    </form>

    <table class="table table-sm table-striped">
        <tr><th>Name</th><th>Email</th><th>Role</th><th>Company</th><th>Status</th><th>Action</th></tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= e($u['full_name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['role_name']) ?></td>
                <td><?= e((string) $u['company_name']) ?></td>
                <td><?= e($u['status']) ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                        <input type="hidden" name="status" value="<?= e($u['status']) ?>">
                        <button class="btn btn-sm btn-outline-secondary">Toggle</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
