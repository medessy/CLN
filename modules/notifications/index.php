<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$user = require_auth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid token.');
        redirect('/modules/notifications/index.php');
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'mark_all') {
        db()->prepare('UPDATE notifications SET is_read=1 WHERE user_id=:id')->execute(['id' => $user['id']]);
        flash('success', 'All notifications marked as read.');
    }

    if ($action === 'mark_selected') {
        $ids = array_map('intval', $_POST['notification_ids'] ?? []);
        if (count($ids) > 0) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $params = $ids;
            $params[] = (int) $user['id'];
            $sql = "UPDATE notifications SET is_read=1 WHERE id IN ({$placeholders}) AND user_id=?";
            db()->prepare($sql)->execute($params);
            flash('success', 'Selected notifications marked as read.');
        }
    }

    if ($action === 'broadcast' && is_medessy_user($user)) {
        $title = trim((string) $_POST['title']);
        $body = trim((string) $_POST['body']);
        $users = db()->query("SELECT id FROM users WHERE status='active'")->fetchAll();
        $stmt = db()->prepare('INSERT INTO notifications (user_id, title, body, is_read) VALUES (:user_id,:title,:body,0)');
        foreach ($users as $u) {
            $stmt->execute(['user_id' => $u['id'], 'title' => $title, 'body' => $body]);
        }
        flash('success', 'Broadcast sent.');
    }

    redirect('/modules/notifications/index.php');
}

$filter = (string) ($_GET['filter'] ?? 'all');
$search = trim((string) ($_GET['q'] ?? ''));
$where = 'user_id=:id';
$params = ['id' => $user['id']];

if ($filter === 'unread') {
    $where .= ' AND is_read=0';
}
if ($filter === 'read') {
    $where .= ' AND is_read=1';
}
if ($search !== '') {
    $where .= ' AND (title LIKE :q OR body LIKE :q)';
    $params['q'] = '%' . $search . '%';
}

$stmt = db()->prepare("SELECT * FROM notifications WHERE {$where} ORDER BY id DESC LIMIT 200");
$stmt->execute($params);
$notifications = $stmt->fetchAll();

if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="notifications.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Title', 'Body', 'Read', 'Created At']);
    foreach ($notifications as $n) {
        fputcsv($out, [$n['id'], $n['title'], $n['body'], (int) $n['is_read'] === 1 ? 'Yes' : 'No', $n['created_at']]);
    }
    fclose($out);
    exit;
}

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container">
    <h3>Notifications Centre</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <form method="get" class="row g-2 mb-3">
        <div class="col-md-2">
            <select class="form-select" name="filter">
                <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>All</option>
                <option value="unread" <?= $filter === 'unread' ? 'selected' : '' ?>>Unread</option>
                <option value="read" <?= $filter === 'read' ? 'selected' : '' ?>>Read</option>
            </select>
        </div>
        <div class="col-md-4"><input class="form-control" name="q" value="<?= e($search) ?>" placeholder="Search title/body"></div>
        <div class="col-md-2"><button class="btn btn-primary w-100">Apply</button></div>
        <div class="col-md-2"><a class="btn btn-outline-secondary w-100" href="?filter=<?= e($filter) ?>&q=<?= urlencode($search) ?>&export=csv">Export CSV</a></div>
    </form>

    <form method="post" class="mb-3 d-flex gap-2">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="mark_all">
        <button class="btn btn-outline-primary btn-sm">Mark all read</button>
    </form>

    <?php if (is_medessy_user($user)): ?>
    <form method="post" class="card p-3 mb-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="broadcast">
        <h6>Broadcast</h6>
        <input class="form-control mb-2" name="title" placeholder="Title" required>
        <textarea class="form-control mb-2" name="body" rows="2" placeholder="Message" required></textarea>
        <button class="btn btn-primary btn-sm">Send</button>
    </form>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="mark_selected">
        <div class="mb-2"><button class="btn btn-sm btn-outline-success">Mark selected read</button></div>
        <div class="list-group">
            <?php foreach ($notifications as $n): ?>
                <label class="list-group-item <?= (int) $n['is_read'] === 0 ? 'list-group-item-warning' : '' ?>">
                    <div class="d-flex gap-2">
                        <input type="checkbox" name="notification_ids[]" value="<?= $n['id'] ?>">
                        <div>
                            <strong><?= e($n['title']) ?></strong>
                            <p class="mb-1"><?= e($n['body']) ?></p>
                            <small><?= e($n['created_at']) ?> | <?= (int) $n['is_read'] === 1 ? 'Read' : 'Unread' ?></small>
                        </div>
                    </div>
                </label>
            <?php endforeach; ?>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
