<?php
/* Start session only if not already started */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Clean output to prevent XSS */
function clean($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/* Check login status */
function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

/* Check admin role */
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/* Force login */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

/* Force admin access */
function requireAdmin() {
    if (!isAdmin()) {
        $_SESSION['error'] = 'Access denied. Admin only.';
        header('Location: index.php');
        exit;
    }
}

/* Create CSRF token */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/* Check CSRF token */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) 
        && hash_equals($_SESSION['csrf_token'], $token);
}
