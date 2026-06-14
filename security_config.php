<?php
// Security Configuration & Utilities

/**
 * Generate CSRF Token
 */
function generateCSRFToken() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF Token
 */
function verifyCSRFToken($token) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (!isset($_SESSION['csrf_token'])) {
        return false;
    }
    
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize input
 */
function sanitizeInput($input) {
    $input = trim($input);
    $input = stripslashes($input);
    $input = htmlspecialchars($input);
    return $input;
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (basic)
 */
function validatePhone($phone) {
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return strlen($phone) >= 7;
}

/**
 * Validate date
 */
function validateDate($date) {
    $d = \DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

/**
 * Rate limiting - Check if user is attempting too many requests
 */
function checkRateLimit($identifier, $max_attempts = 10, $time_window = 3600) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $key = 'rate_limit_' . md5($identifier);
    
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = [];
    }
    
    $now = time();
    $_SESSION[$key] = array_filter($_SESSION[$key], function($timestamp) use ($now, $time_window) {
        return $now - $timestamp < $time_window;
    });
    
    if (count($_SESSION[$key]) >= $max_attempts) {
        return false;
    }
    
    $_SESSION[$key][] = $now;
    return true;
}

/**
 * Log security event
 */
function logSecurityEvent($event_type, $details, $severity = 'info') {
    $log_file = __DIR__ . '/logs/security.log';
    
    // Create logs directory if it doesn't exist
    if (!is_dir(__DIR__ . '/logs')) {
        mkdir(__DIR__ . '/logs', 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $log_entry = "[$timestamp] [$severity] [IP: $ip_address] $event_type: $details\n";
    
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

/**
 * Check for SQL injection attempts
 */
function detectSQLInjection($input) {
    $sql_keywords = ['union', 'select', 'insert', 'update', 'delete', 'drop', 'exec', 'script'];
    
    foreach ($sql_keywords as $keyword) {
        if (stripos($input, $keyword) !== false) {
            return true;
        }
    }
    
    return false;
}

/**
 * Secure headers
 */
function setSecureHeaders() {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    header('Content-Security-Policy: default-src \'self\'; script-src \'self\' \'unsafe-inline\' cdn.jsdelivr.net; style-src \'self\' \'unsafe-inline\' cdn.jsdelivr.net; img-src \'self\' data: https:;');
}

// Call this at the beginning of every page
setSecureHeaders();
?>
