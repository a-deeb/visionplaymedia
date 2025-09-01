<?php
/**
 * Security Configuration File
 * Provides comprehensive security headers and settings
 */

// Security Headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

// Content Security Policy
$csp = "default-src 'self'; " .
        "script-src 'self' 'unsafe-inline' https://fonts.googleapis.com; " .
        "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; " .
        "font-src 'self' https://fonts.gstatic.com; " .
        "img-src 'self' data: https:; " .
        "connect-src 'self'; " .
        "frame-ancestors 'none';";

header("Content-Security-Policy: $csp");

// TEMPORARILY DISABLED - Prevent access to sensitive files
/*
$blocked_extensions = ['.log', '.txt', '.md', '.sql', '.env', '.ini', '.conf'];
$requested_file = $_SERVER['REQUEST_URI'] ?? '';

foreach ($blocked_extensions as $ext) {
    if (substr($requested_file, -strlen($ext)) === $ext) {
        http_response_code(403);
        exit('Access denied');
    }
}
*/

// Rate limiting function
function checkRateLimit($identifier, $max_requests = 5, $window = 3600) {
    $rate_limit_file = 'rate_limit_' . md5($identifier) . '.txt';
    $current_time = time();
    
    if (file_exists($rate_limit_file)) {
        $rate_data = json_decode(file_get_contents($rate_limit_file), true);
        if ($rate_data && ($current_time - $rate_data['timestamp']) < $window) {
            if ($rate_data['count'] >= $max_requests) {
                return false; // Rate limit exceeded
            }
            $rate_data['count']++;
        } else {
            $rate_data = ['timestamp' => $current_time, 'count' => 1];
        }
    } else {
        $rate_data = ['timestamp' => $current_time, 'count' => 1];
    }
    
    file_put_contents($rate_limit_file, json_encode($rate_data), LOCK_EX);
    return true;
}

// Input sanitization function
function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    
    // Remove null bytes and control characters
    $input = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $input);
    
    // Convert to UTF-8 if not already
    if (!mb_check_encoding($input, 'UTF-8')) {
        $input = mb_convert_encoding($input, 'UTF-8', 'auto');
    }
    
    // Trim whitespace
    $input = trim($input);
    
    return $input;
}

// Log security events
function logSecurityEvent($event, $details = '') {
    $log_entry = date('Y-m-d H:i:s') . " | SECURITY: $event | $details | IP: " . 
                 ($_SERVER['REMOTE_ADDR'] ?? 'Unknown') . " | UA: " . 
                 ($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown') . "\n";
    
    file_put_contents('security-events.log', $log_entry, FILE_APPEND | LOCK_EX);
}

// TEMPORARILY DISABLED - Check for suspicious requests
/*
$suspicious_patterns = [
    '/<script/i',
    '/javascript:/i',
    '/vbscript:/i',
    '/onload=/i',
    '/onerror=/i',
    '/union\s+select/i',
    '/drop\s+table/i',
    '/insert\s+into/i',
    '/delete\s+from/i',
    '/update\s+set/i'
];

$request_data = $_GET + $_POST;
foreach ($request_data as $key => $value) {
    if (is_string($value)) {
        foreach ($suspicious_patterns as $pattern) {
            if (preg_match($pattern, $value)) {
                logSecurityEvent('Suspicious input detected', "Pattern: $pattern, Value: " . substr($value, 0, 100));
                http_response_code(400);
                exit('Invalid input detected');
            }
        }
    }
}
*/
?>
