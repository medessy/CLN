<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();

if (current_user()) {
    redirect('/dashboard.php');
}

$registrationOpen = setting('allow_registration', '1') === '1';
if (!$registrationOpen) {
    http_response_code(403);
    echo 'Public registration is disabled.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/auth/register.php');
    }

    $companyName = trim((string) ($_POST['company_name'] ?? ''));
    $companyEmail = trim((string) ($_POST['company_email'] ?? ''));
    $adminName = trim((string) ($_POST['admin_name'] ?? ''));
    $adminEmail = trim((string) ($_POST['admin_email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($companyName === '' || $adminName === '' || $adminEmail === '' || strlen($password) < 8 || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
        flash('danger', 'Provide valid required fields and password of at least 8 chars.');
        redirect('/modules/auth/register.php');
    }

    $existsUser = db()->prepare('SELECT COUNT(*) FROM users WHERE email=:email');
    $existsUser->execute(['email' => $adminEmail]);
    if ((int) $existsUser->fetchColumn() > 0) {
        flash('danger', 'Admin email already exists.');
        redirect('/modules/auth/register.php');
    }

    if ($companyEmail !== '') {
        if (!filter_var($companyEmail, FILTER_VALIDATE_EMAIL)) {
            flash('danger', 'Company email format is invalid.');
            redirect('/modules/auth/register.php');
        }
        $existsCompany = db()->prepare('SELECT COUNT(*) FROM companies WHERE email=:email');
        $existsCompany->execute(['email' => $companyEmail]);
        if ((int) $existsCompany->fetchColumn() > 0) {
            flash('danger', 'Company email already exists.');
            redirect('/modules/auth/register.php');
        }
    }

    $companyStmt = db()->prepare('INSERT INTO companies (name, email, status) VALUES (:name,:email,\'pending\')');
    $companyStmt->execute(['name' => $companyName, 'email' => $companyEmail !== '' ? $companyEmail : null]);
    $companyId = (int) db()->lastInsertId();

    $roleId = (int) db()->query("SELECT id FROM roles WHERE name='company_admin' LIMIT 1")->fetchColumn();
    $userStmt = db()->prepare('INSERT INTO users (company_id, role_id, full_name, email, password_hash, status) VALUES (:company_id,:role_id,:full_name,:email,:hash,\'inactive\')');
    $userStmt->execute([
        'company_id' => $companyId,
        'role_id' => $roleId,
        'full_name' => $adminName,
        'email' => $adminEmail,
        'hash' => password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]),
    ]);

    flash('success', 'Registration submitted. Awaiting admin approval.');
    redirect('/login.php');
}

require __DIR__ . '/../../includes/header.php';
?>
<div class="container" style="max-width:720px;">
    <h3 class="mb-3">Company Registration</h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>
    <form method="post" class="card p-3">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <div class="row g-2">
            <div class="col-md-6"><label class="form-label">Company Name</label><input class="form-control" name="company_name" required></div>
            <div class="col-md-6"><label class="form-label">Company Email</label><input class="form-control" type="email" name="company_email"></div>
            <div class="col-md-6"><label class="form-label">Admin Full Name</label><input class="form-control" name="admin_name" required></div>
            <div class="col-md-6"><label class="form-label">Admin Email</label><input class="form-control" type="email" name="admin_email" required></div>
            <div class="col-md-6"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
        </div>
        <button class="btn btn-primary mt-3">Submit Registration</button>
    </form>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
