<?php
// Shared authentication and authorization helpers.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function ebuddy_redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}

function ebuddy_require_role(string $role): void {
    if (($_SESSION['user_role'] ?? '') !== $role) {
        $_SESSION['auth_error'] = 'Please sign in with an authorized account to continue.';
        ebuddy_redirect('logins.php');
    }
}

function ebuddy_current_role(): string {
    return (string)($_SESSION['user_role'] ?? 'guest');
}

function ebuddy_h(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
