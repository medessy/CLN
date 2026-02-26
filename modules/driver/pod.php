<?php
require_once __DIR__ . '/../../includes/functions.php';
start_secure_session();
$user = require_auth();

$tripId = (int) ($_GET['trip_id'] ?? $_POST['trip_id'] ?? 0);
$tripStmt = db()->prepare('SELECT * FROM trips WHERE id=:id LIMIT 1');
$tripStmt->execute(['id' => $tripId]);
$trip = $tripStmt->fetch();
if (!$trip) {
    http_response_code(404);
    echo 'Trip not found';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        flash('danger', 'Invalid request token.');
        redirect('/modules/driver/pod.php?trip_id=' . $tripId);
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'send_otp') {
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        db()->prepare('INSERT INTO pod_otps (trip_id, code, expires_at, verified_at, created_at) VALUES (:trip,:code,DATE_ADD(NOW(), INTERVAL 1 HOUR),NULL,NOW())')
            ->execute(['trip' => $tripId, 'code' => $code]);
        flash('success', 'OTP generated (demo): ' . $code);
        redirect('/modules/driver/pod.php?trip_id=' . $tripId);
    }

    if ($action === 'verify_otp') {
        $otp = trim((string) $_POST['otp_code']);
        $stmt = db()->prepare('SELECT id FROM pod_otps WHERE trip_id=:trip AND code=:code AND verified_at IS NULL AND expires_at > NOW() ORDER BY id DESC LIMIT 1');
        $stmt->execute(['trip' => $tripId, 'code' => $otp]);
        $otpId = (int) $stmt->fetchColumn();
        if ($otpId > 0) {
            db()->prepare('UPDATE pod_otps SET verified_at=NOW() WHERE id=:id')->execute(['id' => $otpId]);
            flash('success', 'OTP verified. You can upload POD images/signature.');
        } else {
            flash('danger', 'Invalid/expired OTP.');
        }
        redirect('/modules/driver/pod.php?trip_id=' . $tripId);
    }

    if ($action === 'upload_pod') {
        $check = db()->prepare('SELECT COUNT(*) FROM pod_otps WHERE trip_id=:trip AND verified_at IS NOT NULL');
        $check->execute(['trip' => $tripId]);
        if ((int) $check->fetchColumn() < 1) {
            flash('danger', 'Verify OTP before POD upload.');
            redirect('/modules/driver/pod.php?trip_id=' . $tripId);
        }

        try {
            $upload = upload_document($_FILES['pod_file'] ?? []);
            db()->prepare('INSERT INTO documents (company_id, trip_id, invoice_id, uploaded_by, document_type, original_name, stored_name, mime_type, file_size) VALUES (NULL,:trip,NULL,:user,\'pod\',:original,:stored,:mime,:size)')
                ->execute([
                    'trip' => $tripId,
                    'user' => (int) $user['id'],
                    'original' => $upload['original_name'],
                    'stored' => $upload['stored_name'],
                    'mime' => $upload['mime_type'],
                    'size' => $upload['file_size'],
                ]);
            db()->prepare("UPDATE trips SET status='completed', actual_arrival=COALESCE(actual_arrival,NOW()) WHERE id=:id")->execute(['id' => $tripId]);
            flash('success', 'POD uploaded and trip marked completed.');
        } catch (Throwable $e) {
            flash('danger', $e->getMessage());
        }
        redirect('/modules/driver/pod.php?trip_id=' . $tripId);
    }
}

$otpRows = db()->prepare('SELECT * FROM pod_otps WHERE trip_id=:trip ORDER BY id DESC LIMIT 5');
$otpRows->execute(['trip' => $tripId]);
$otps = $otpRows->fetchAll();

$pods = db()->prepare("SELECT * FROM documents WHERE trip_id=:trip AND document_type='pod' ORDER BY id DESC");
$pods->execute(['trip' => $tripId]);
$podDocs = $pods->fetchAll();

require __DIR__ . '/../../includes/header.php';
require __DIR__ . '/../../includes/nav.php';
?>
<div class="container" style="max-width:760px;">
    <h3>Digital POD Workflow: <?= e($trip['trip_no']) ?></h3>
    <?php foreach (get_flash() as $msg): ?><div class="alert alert-<?= e($msg['type']) ?>"><?= e($msg['message']) ?></div><?php endforeach; ?>

    <div class="card p-3 mb-3">
        <h6>Step 1: OTP</h6>
        <form method="post" class="d-inline-block me-2">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="trip_id" value="<?= $tripId ?>">
            <input type="hidden" name="action" value="send_otp">
            <button class="btn btn-outline-primary btn-sm">Generate OTP</button>
        </form>
        <form method="post" class="d-inline-block">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="trip_id" value="<?= $tripId ?>">
            <input type="hidden" name="action" value="verify_otp">
            <input class="form-control d-inline-block" style="width:200px" name="otp_code" placeholder="Enter OTP">
            <button class="btn btn-primary btn-sm">Verify OTP</button>
        </form>
    </div>

    <div class="card p-3 mb-3">
        <h6>Step 2-4: Upload POD File (signature/photo/receiver capture)</h6>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="trip_id" value="<?= $tripId ?>">
            <input type="hidden" name="action" value="upload_pod">
            <input class="form-control mb-2" type="file" name="pod_file" required>
            <button class="btn btn-success btn-sm">Upload POD</button>
        </form>
    </div>

    <div class="card p-3 mb-3">
        <h6>Recent OTPs</h6>
        <table class="table table-sm"><tr><th>Code</th><th>Expires</th><th>Verified</th></tr>
            <?php foreach ($otps as $o): ?><tr><td><?= e($o['code']) ?></td><td><?= e($o['expires_at']) ?></td><td><?= e((string) $o['verified_at']) ?></td></tr><?php endforeach; ?>
        </table>
    </div>

    <div class="card p-3">
        <h6>POD Documents</h6>
        <table class="table table-sm"><tr><th>File</th><th>MIME</th><th>Date</th></tr>
            <?php foreach ($podDocs as $d): ?><tr><td><?= e($d['original_name']) ?></td><td><?= e($d['mime_type']) ?></td><td><?= e($d['created_at']) ?></td></tr><?php endforeach; ?>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
