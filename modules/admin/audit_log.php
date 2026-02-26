<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
require_auth();
require_role(['super_admin', 'auditor']);

$where = '1=1';
$params = [];
if (!empty($_GET['user_id'])) {
    $where .= ' AND al.user_id = :user_id';
    $params['user_id'] = (int) $_GET['user_id'];
}
if (!empty($_GET['action'])) {
    $where .= ' AND al.action LIKE :action';
    $params['action'] = '%' . trim((string) $_GET['action']) . '%';
}

$sql = "SELECT al.*, u.full_name FROM audit_logs al LEFT JOIN users u ON u.id=al.user_id WHERE {$where} ORDER BY al.id DESC LIMIT 300";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();
$users = db()->query('SELECT id, full_name FROM users ORDER BY full_name')->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Audit Log</h3>

    <form method="get" class="row g-2 mb-3">
        <div class="col-md-3">
            <select class="form-select" name="user_id">
                <option value="">All users</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?= $u['id'] ?>" <?= ((string) ($u['id']) === (string) ($_GET['user_id'] ?? '')) ? 'selected' : '' ?>><?= e($u['full_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3"><input class="form-control" name="action" value="<?= e((string) ($_GET['action'] ?? '')) ?>" placeholder="Action contains"></div>
        <div class="col-md-2"><button class="btn btn-primary">Filter</button></div>
    </form>

    <table class="table table-sm table-striped">
        <tr><th>Date</th><th>User</th><th>Action</th><th>Entity</th><th>ID</th><th>Payload</th></tr>
        <?php foreach ($logs as $l): ?>
            <tr>
                <td><?= e($l['created_at']) ?></td>
                <td><?= e((string) $l['full_name']) ?></td>
                <td><?= e($l['action']) ?></td>
                <td><?= e($l['entity']) ?></td>
                <td><?= (int) $l['entity_id'] ?></td>
                <td><code><?= e((string) $l['payload_json']) ?></code></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
