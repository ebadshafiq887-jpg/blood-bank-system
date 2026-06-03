<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function isLoggedIn(): bool      { return isset($_SESSION['donor_id']); }
function isAdminLoggedIn(): bool { return isset($_SESSION['admin_id']); }

function requireLogin(): void {
    if (!isLoggedIn()) { header("Location: login.php"); exit; }
}
function requireAdmin(): void {
    if (!isAdminLoggedIn()) { header("Location: login.php"); exit; }
}
function redirect(string $url): void { header("Location: $url"); exit; }

function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function csrfToken(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrfField(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}
function csrfCheck(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $sent = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(419);
        die('CSRF token mismatch. Please reload the page and try again.');
    }
}
