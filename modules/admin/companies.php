<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$user = require_auth();
require_role(['super_admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/admin/companies.php');
    }

    $companyId = (int) ($_POST['company_id'] ?? 0);
    $action = (string) ($_POST['action'] ?? '');

    if ($companyId > 0 && in_array($action, ['approve', 'suspend', 'activate'], true)) {
        $newStatus = $action === 'suspend' ? 'suspended' : 'active';
        $userStatus = $action === 'suspend' ? 'inactive' : 'active';

        db()->prepare('UPDATE companies SET status=:status WHERE id=:id')->execute([
            'status' => $newStatus,
            'id' => $companyId,
        ]);

        db()->prepare('UPDATE users SET status=:status WHERE company_id=:company_id')->execute([
            'status' => $userStatus,
            'company_id' => $companyId,
        ]);

        audit_log((int) $user['id'], 'company:' . $action, 'companies', $companyId, ['status' => $newStatus]);
        flash('success', 'Company updated successfully.');
    }

    redirect('/modules/admin/companies.php');
}

$companies = db()->query('SELECT c.*, (SELECT COUNT(*) FROM users u WHERE u.company_id=c.id) AS user_count FROM companies c ORDER BY c.id DESC')->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Super Admin: Companies</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <table class="table table-sm table-striped">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Status</th><th>Users</th><th>Action</th></tr>
        <?php foreach ($companies as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= e($c['name']) ?></td>
                <td><?= e((string) $c['email']) ?></td>
                <td><span class="badge bg-<?= $c['status'] === 'active' ? 'success' : ($c['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= e($c['status']) ?></span></td>
                <td><?= (int) $c['user_count'] ?></td>
                <td>
                    <form method="post" class="d-flex gap-1">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="company_id" value="<?= $c['id'] ?>">
                        <button class="btn btn-sm btn-outline-success" name="action" value="approve">Approve</button>
                        <button class="btn btn-sm btn-outline-primary" name="action" value="activate">Activate</button>
                        <button class="btn btn-sm btn-outline-danger" name="action" value="suspend">Suspend</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
