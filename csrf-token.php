<?php
/**
 * CSRF Token Generator and Validator
 * This file provides CSRF protection for forms
 * 
 * Note: session_start() must be called in the main file before including this file
 */

/**
 * Generate a new CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate a CSRF token
 */
function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Get the current CSRF token (for forms)
 */
function getCSRFToken() {
    return generateCSRFToken();
}

/**
 * Output a hidden CSRF token field for forms
 */
function outputCSRFTokenField() {
    $token = getCSRFToken();
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}
?>
