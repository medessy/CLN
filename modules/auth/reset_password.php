<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();

$token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/auth/reset_password.php?token=' . urlencode($token));
    }

    $password = (string) ($_POST['password'] ?? '');
    if (strlen($password) < 8) {
        flash('danger', 'Password must be at least 8 characters.');
        redirect('/modules/auth/reset_password.php?token=' . urlencode($token));
    }

    $stmt = db()->prepare('SELECT id, user_id FROM password_resets WHERE token=:token AND used_at IS NULL AND expires_at > NOW() ORDER BY id DESC LIMIT 1');
    $stmt->execute(['token' => $token]);
    $row = $stmt->fetch();

    if (!$row) {
        flash('danger', 'Invalid or expired token.');
        redirect('/modules/auth/forgot_password.php');
    }

    db()->prepare('UPDATE users SET password_hash=:hash WHERE id=:id')->execute([
        'hash' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
        'id' => (int) $row['user_id'],
    ]);
    db()->prepare('UPDATE password_resets SET used_at=NOW() WHERE id=:id')->execute(['id' => (int) $row['id']]);

    flash('success', 'Password reset successful. Please login.');
    redirect('/login.php');
}

require __DIR__ . '/../../includes/header.php';
?>
<div class="container" style="max-width:460px;">
    <h3>Reset Password</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>
    <form method="post" class="card p-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="token" value="<?= e($token) ?>">
        <label class="form-label">New Password</label>
        <input class="form-control mb-3" type="password" name="password" required>
        <button class="btn btn-primary">Reset Password</button>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
