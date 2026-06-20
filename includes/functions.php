<?php
// Secure session cookie flags
session_set_cookie_params([
    'lifetime' => 0,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_start();

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function sanitize(string $input): string {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Check if session has hit the rate limit (read-only)
function rate_limit_check(string $key, int $max, int $window): bool {
    $now = time();
    $log = array_filter($_SESSION['rl'][$key] ?? [], fn($t) => $now - $t < $window);
    return count($log) < $max;
}

// Record a successful submission toward the rate limit
function rate_limit_record(string $key): void {
    $_SESSION['rl'][$key][] = time();
}

function is_admin_logged_in(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function require_admin(): void {
    if (!is_admin_logged_in()) {
        header('Location: /kk/admin/login.php');
        exit;
    }
}

function format_date(string $date): string {
    return date('M j, Y \a\t g:i A', strtotime($date));
}

function redirect(string $url): void {
    header("Location: $url");
    exit;
}

function json_response(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
