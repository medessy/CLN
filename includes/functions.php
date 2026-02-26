<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    if (isset($_SESSION['last_seen']) && (time() - (int) $_SESSION['last_seen']) > SESSION_TIMEOUT_SECONDS) {
        session_unset();
        session_destroy();
        session_start();
    }
    $_SESSION['last_seen'] = time();
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ?? '';
}

function verify_csrf(string $token): bool
{
    return hash_equals($_SESSION['csrf'] ?? '', $token);
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_auth(): array
{
    $user = current_user();
    if ($user === null) {
        redirect('/login.php');
    }
    return $user;
}

function has_role(array $allowed): bool
{
    $user = current_user();
    return $user !== null && in_array($user['role_name'], $allowed, true);
}

function require_role(array $roles): void
{
    if (!has_role($roles)) {
        http_response_code(403);
        echo 'Access denied';
        exit;
    }
}

function is_medessy_user(array $user): bool
{
    return in_array($user['role_name'], ['super_admin', 'ops_manager', 'finance_officer', 'dispatcher', 'auditor'], true);
}

function company_scope_sql(string $column = 'company_id'): string
{
    $user = require_auth();
    if (is_medessy_user($user)) {
        return '1=1';
    }
    return sprintf('%s = %d', $column, (int) $user['company_id']);
}


function is_login_locked(string $ip, string $email): bool
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM login_attempts WHERE ip_address=:ip AND email=:email AND attempted_at > DATE_SUB(NOW(), INTERVAL 15 MINUTE)');
    $stmt->execute(['ip' => $ip, 'email' => $email]);
    return (int) $stmt->fetchColumn() >= 5;
}

function record_login_attempt(string $ip, string $email, bool $success): void
{
    $stmt = db()->prepare('INSERT INTO login_attempts (ip_address, email, was_successful, attempted_at) VALUES (:ip,:email,:success,NOW())');
    $stmt->execute(['ip' => $ip, 'email' => $email, 'success' => $success ? 1 : 0]);

    if ($success) {
        db()->prepare('DELETE FROM login_attempts WHERE ip_address=:ip AND email=:email')->execute(['ip' => $ip, 'email' => $email]);
    }
}

function setting(string $key, string $default = ''): string
{
    $stmt = db()->prepare('SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1');
    $stmt->execute(['key' => $key]);
    $value = $stmt->fetchColumn();
    return $value === false ? $default : (string) $value;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}


function audit_log(int $userId, string $action, string $entity, int $entityId, array $payload = []): void
{
    $stmt = db()->prepare('INSERT INTO audit_logs (user_id, action, entity, entity_id, payload_json, created_at) VALUES (:user_id,:action,:entity,:entity_id,:payload,NOW())');
    $stmt->execute([
        'user_id' => $userId,
        'action' => $action,
        'entity' => $entity,
        'entity_id' => $entityId,
        'payload' => json_encode($payload, JSON_UNESCAPED_UNICODE),
    ]);
}

function upload_document(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'application/pdf' => 'pdf',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Unsupported file type.');
    }

    $storedName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $destination = __DIR__ . '/../uploads/' . $storedName;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Could not save upload.');
    }

    return [
        'stored_name' => $storedName,
        'mime_type' => $mime,
        'file_size' => (int) $file['size'],
        'original_name' => (string) $file['name'],
    ];
}
