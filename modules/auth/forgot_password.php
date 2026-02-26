<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/auth/forgot_password.php');
    }

    $email = trim((string) ($_POST['email'] ?? ''));
    $stmt = db()->prepare('SELECT id FROM users WHERE email=:email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $userId = (int) $stmt->fetchColumn();

    if ($userId > 0) {
        $token = bin2hex(random_bytes(32));
        db()->prepare('INSERT INTO password_resets (user_id, token, expires_at, used_at, created_at) VALUES (:user_id,:token,DATE_ADD(NOW(), INTERVAL 1 HOUR),NULL,NOW())')
            ->execute(['user_id' => $userId, 'token' => $token]);
        flash('success', 'Reset token generated (demo): ' . $token);
    } else {
        flash('success', 'If account exists, a reset token was created.');
    }

    redirect('/modules/auth/forgot_password.php');
}

require __DIR__ . '/../../includes/header.php';
?>
<div class="container" style="max-width:460px;">
    <h3>Forgot Password</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>
    <form method="post" class="card p-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label class="form-label">Email</label>
        <input class="form-control mb-3" type="email" name="email" required>
        <button class="btn btn-primary">Generate Reset Token</button>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
