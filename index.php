<?php
require_once __DIR__ . '/includes/functions.php';
start_secure_session();
if (current_user()) {
    redirect('/dashboard.php');
}
require __DIR__ . '/includes/header.php';
?>
<div class="container py-5">
    <h1>Collaborative Logistics Network (CLN) Platform v2</h1>
    <p>Simple PHP logistics coordination platform with multi-tenant operations, matching, and finance.</p>
    <div class="d-flex gap-2">
        <a class="btn btn-primary" href="/login.php">Login</a>
        <a class="btn btn-outline-primary" href="/modules/auth/register.php">Register Company</a>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
