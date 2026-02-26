<?php
require_once __DIR__ . '/includes/functions.php';
start_secure_session();

if (current_user()) {
    redirect('/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid CSRF token.');
        redirect('/login.php');
    }

    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    if (is_login_locked($ip, $email)) {
        flash('danger', 'Too many failed attempts. Try again in 15 minutes.');
        redirect('/login.php');
    }

    $stmt = db()->prepare(
        'SELECT u.id, u.company_id, u.full_name, u.email, u.password_hash, u.status, r.name AS role_name
         FROM users u
         JOIN roles r ON r.id = u.role_id
         WHERE u.email = :email
         LIMIT 1'
    );
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if (!$user || $user['status'] !== 'active' || !password_verify($password, $user['password_hash'])) {
        record_login_attempt($ip, $email, false);
        flash('danger', 'Invalid login credentials.');
        redirect('/login.php');
    }

    record_login_attempt($ip, $email, true);
    unset($user['password_hash']);
    $_SESSION['user'] = $user;
    redirect('/dashboard.php');
}

require __DIR__ . '/includes/header.php';
?>
<div class="container" style="max-width:460px;">
    <h3 class="mb-3">Sign in</h3>
    <?php foreach (get_flash() as $msg): ?>
        <div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div>
    <?php endforeach; ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
        <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
        <button class="btn btn-primary w-100">Login</button>
    </form>
    <div class="d-flex justify-content-between mt-3">
        <a href="/modules/auth/forgot_password.php">Forgot password?</a>
        <a href="/modules/auth/register.php">Register company</a>
    </div>
    <p class="text-muted mt-3">Demo: admin@medessy.local / password123</p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
