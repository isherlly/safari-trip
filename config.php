<?php
// Admin Configuration

// Start session
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "safari_booking");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Admin credentials (In production, store these encrypted in database)
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'smartzone123'); // Change this!

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Redirect to login if not logged in
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header("Location: login.php");
        exit;
    }
}

// Generate CSRF token
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
