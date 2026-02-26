<?php
require_once __DIR__ . '/includes/functions.php';
start_secure_session();
require_auth();

$stats = [
    'shipments' => (int) db()->query('SELECT COUNT(*) FROM shipment_requests')->fetchColumn(),
    'trips' => (int) db()->query('SELECT COUNT(*) FROM trips')->fetchColumn(),
    'open_invoices' => (int) db()->query("SELECT COUNT(*) FROM invoices WHERE status IN ('sent', 'partially_paid', 'overdue','draft')")->fetchColumn(),
    'active_vehicles' => (int) db()->query("SELECT COUNT(*) FROM vehicles WHERE status='active'")->fetchColumn(),
    'documents' => (int) db()->query('SELECT COUNT(*) FROM documents')->fetchColumn(),
    'notifications' => (int) db()->query('SELECT COUNT(*) FROM notifications WHERE is_read=0')->fetchColumn(),
    'speed_violations' => (int) db()->query('SELECT COALESCE(SUM(speed_violations),0) FROM trips')->fetchColumn(),
    'offline_on_trip' => (int) db()->query("SELECT COUNT(*) FROM vehicles v JOIN trips t ON t.vehicle_id=v.id WHERE t.status IN ('dispatched','in_transit') AND (v.last_ping_at IS NULL OR v.last_ping_at < DATE_SUB(NOW(), INTERVAL 30 MINUTE))")->fetchColumn(),
];

require __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/nav.php';
?>
<div class="container">
    <?php foreach (get_flash() as $msg): ?>
        <div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div>
    <?php endforeach; ?>
    <h2 class="mb-3">Operations Dashboard</h2>
    <div class="row g-3 mb-4">
        <div class="col-md-2"><div class="card p-3"><h6>Shipment Requests</h6><h3><?= $stats['shipments'] ?></h3></div></div>
        <div class="col-md-2"><div class="card p-3"><h6>Trips</h6><h3><?= $stats['trips'] ?></h3></div></div>
        <div class="col-md-2"><div class="card p-3"><h6>Open Invoices</h6><h3><?= $stats['open_invoices'] ?></h3></div></div>
        <div class="col-md-2"><div class="card p-3"><h6>Active Vehicles</h6><h3><?= $stats['active_vehicles'] ?></h3></div></div>
        <div class="col-md-2"><div class="card p-3"><h6>Documents</h6><h3><?= $stats['documents'] ?></h3></div></div>
        <div class="col-md-2"><div class="card p-3"><h6>Unread Alerts</h6><h3><?= $stats['notifications'] ?></h3></div></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card p-3 border-danger"><h6>Total Speed Violations</h6><h3><?= $stats['speed_violations'] ?></h3></div></div>
        <div class="col-md-3"><div class="card p-3 border-warning"><h6>Offline On-Trip Vehicles</h6><h3><?= $stats['offline_on_trip'] ?></h3></div></div>
    </div>

    <div class="list-group">
        <a class="list-group-item" href="/modules/operations/shipments.php">Shipment Requests</a>
        <a class="list-group-item" href="/modules/operations/matching.php">Load Matching</a>
        <a class="list-group-item" href="/modules/operations/trips.php">Trip Management</a>
        <a class="list-group-item" href="/modules/fleet/index.php">Fleet & Drivers</a>
        <a class="list-group-item" href="/modules/finance/invoices.php">Finance & Settlement</a>
        <a class="list-group-item" href="/modules/pricing/index.php">Vehicle Pricing</a>
        <a class="list-group-item" href="/modules/company/index.php">Company Portal</a>
        <a class="list-group-item" href="/modules/documents/index.php">Documents</a>
        <a class="list-group-item" href="/modules/notifications/index.php">Notifications</a>
        <a class="list-group-item" href="/modules/reports/index.php">Reports</a>
        <a class="list-group-item" href="/modules/driver/index.php">Driver Portal</a>
        <a class="list-group-item" href="/modules/tracker/index.php">Live Tracker</a>
        <a class="list-group-item" href="/modules/admin/settings.php">Platform Settings</a>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
