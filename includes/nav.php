<?php $user = current_user(); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="/dashboard.php">CLN v2</a>
        <div class="collapse navbar-collapse">
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="/modules/operations/shipments.php">Shipments</a>
                <a class="nav-link" href="/modules/operations/matching.php">Matching</a>
                <a class="nav-link" href="/modules/operations/trips.php">Trips</a>
                <a class="nav-link" href="/modules/fleet/index.php">Fleet</a>
                <a class="nav-link" href="/modules/finance/invoices.php">Finance</a>
                <a class="nav-link" href="/modules/company/index.php">Company</a>
                <a class="nav-link" href="/modules/documents/index.php">Documents</a>
                <a class="nav-link" href="/modules/reports/index.php">Reports</a>
                <a class="nav-link" href="/modules/notifications/index.php">Notifications</a>
                <a class="nav-link" href="/modules/driver/index.php">Driver Portal</a>
                <a class="nav-link" href="/modules/tracker/index.php">Tracker</a>
                <?php if ($user && $user['role_name'] === 'super_admin'): ?>
                    <a class="nav-link" href="/modules/admin/companies.php">Admin Companies</a>
                    <a class="nav-link" href="/modules/admin/users.php">Admin Users</a>
                    <a class="nav-link" href="/modules/admin/audit_log.php">Audit Log</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 text-white">
            <?php if ($user): ?>
                <span><?= e($user['full_name']) ?> (<?= e($user['role_name']) ?>)</span>
                <a class="btn btn-sm btn-outline-light" href="/modules/auth/logout.php">Logout</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
