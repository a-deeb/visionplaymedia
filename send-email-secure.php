<?php
header('Content-Type: application/json');
function returnJSON($ok, $msg, $details = []) { echo json_encode(['success'=>$ok,'message'=>$msg,'details'=>$details], JSON_UNESCAPED_UNICODE); exit; }

/**
 * Secure Contact Form Handler with Enhanced Security
 * Features: CSRF protection, rate limiting, input validation, XSS protection
 */

// PHPMailer classes (if available)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Start session for CSRF protection
session_start();

// Set JSON content type
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Prevent direct access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// CSRF Protection - Simplified for debugging
if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    http_response_code(403);
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid CSRF token',
        'debug' => [
            'post_token' => $_POST['csrf_token'] ?? 'NOT_SET',
            'session_token' => $_SESSION['csrf_token'] ?? 'NOT_SET',
            'session_id' => session_id(),
            'tokens_match' => ($_POST['csrf_token'] ?? '') === ($_SESSION['csrf_token'] ?? '')
        ]
    ]);
    exit();
}

// Rate Limiting (simple file-based implementation)
$rate_limit_file = 'rate_limit_' . md5($_SERVER['REMOTE_ADDR']) . '.txt';
$current_time = time();
$rate_limit_window = 3600; // 1 hour
$max_requests = 5; // Max 5 requests per hour

if (file_exists($rate_limit_file)) {
    $rate_data = json_decode(file_get_contents($rate_limit_file), true);
    if ($rate_data && ($current_time - $rate_data['timestamp']) < $rate_limit_window) {
        if ($rate_data['count'] >= $max_requests) {
            http_response_code(429);
            echo json_encode(['success' => false, 'message' => 'Rate limit exceeded. Please try again later.']);
            exit();
        }
        $rate_data['count']++;
    } else {
        $rate_data = ['timestamp' => $current_time, 'count' => 1];
    }
} else {
    $rate_data = ['timestamp' => $current_time, 'count' => 1];
}

file_put_contents($rate_limit_file, json_encode($rate_data), LOCK_EX);

// Input Validation and Sanitization
class InputValidator {
    private $errors = [];
    
    public function validateRequired($value, $field_name) {
        if (empty(trim($value))) {
            $this->errors[] = "$field_name is required";
            return false;
        }
        return true;
    }
    
    public function validateEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = "Invalid email format";
            return false;
        }
        return true;
    }
    
    public function validateLength($value, $field_name, $min, $max) {
        $length = strlen(trim($value));
        if ($length < $min || $length > $max) {
            $this->errors[] = "$field_name must be between $min and $max characters";
            return false;
        }
        return true;
    }
    
    public function sanitizeInput($input) {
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
    
    public function getErrors() {
        return $this->errors;
    }
    
    public function hasErrors() {
        return !empty($this->errors);
    }
}

// Initialize validator
$validator = new InputValidator();

// Get and validate form data
$name = $validator->sanitizeInput($_POST['name'] ?? '');
$email = $validator->sanitizeInput($_POST['email'] ?? '');
$company = $validator->sanitizeInput($_POST['company'] ?? '');
$service = $validator->sanitizeInput($_POST['service'] ?? '');
$budget = $validator->sanitizeInput($_POST['budget'] ?? '');
$timeline = $validator->sanitizeInput($_POST['timeline'] ?? '');
$message = $validator->sanitizeInput($_POST['message'] ?? '');

// Validate required fields
$validator->validateRequired($name, 'Name');
$validator->validateRequired($email, 'Email');
$validator->validateRequired($message, 'Message');

// Validate email format
$validator->validateEmail($email);

// Validate field lengths
$validator->validateLength($name, 'Name', 2, 100);
$validator->validateLength($company, 'Company', 0, 100);
$validator->validateLength($message, 'Message', 10, 2000);

// Check for validation errors
if ($validator->hasErrors()) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Validation errors', 'errors' => $validator->getErrors()]);
    exit();
}

// Additional security checks
if (preg_match('/<script|javascript:|vbscript:|onload=|onerror=/i', $message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid content detected']);
    exit();
}

// Initialize response variables
$response = [
    'success' => false,
    'message' => '',
    'details' => [
        'method' => '',
        'security_features' => [
            'csrf_protection' => 'enabled',
            'rate_limiting' => 'enabled',
            'input_validation' => 'enabled',
            'xss_protection' => 'enabled'
        ]
    ]
];

// Check if PHPMailer is available
$phpmailer_available = false;

if (file_exists('vendor/autoload.php')) {
    try {
        require 'vendor/autoload.php';
        $phpmailer_available = true;
    } catch (Exception $e) {
        $phpmailer_available = false;
    }
}

// If PHPMailer is not available, use secure fallback
if (!$phpmailer_available) {
    // Secure fallback using mail() function
    $to_email = 'info@websolutionsdev.com';
    $subject = "New Contact Form Submission - " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    
    $email_body = "
    New Contact Form Submission from websolutionsdev.com
    
    CONTACT INFORMATION:
    Name: " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "
    Email: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "
    Company: " . htmlspecialchars($company ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "
    
    PROJECT DETAILS:
    Service Interest: " . htmlspecialchars($service ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "
    Budget Range: " . htmlspecialchars($budget ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "
    Project Timeline: " . htmlspecialchars($timeline ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "
    
    MESSAGE:
    " . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . "
    
    ---
    Sent from: websolutionsdev.com
    Date: " . date('F j, Y \a\t g:i A T') . "
    IP: " . htmlspecialchars($_SERVER['REMOTE_ADDR'], ENT_QUOTES, 'UTF-8') . "
    User Agent: " . htmlspecialchars($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') . "
    ";
    
    $headers = [
        'From: noreply@websolutionsdev.com',
        'Reply-To: ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . phpversion()
    ];
    
    $mail_sent = mail($to_email, $subject, $email_body, implode("\r\n", $headers));
    
    // Log the submission securely
    $log_entry = date('Y-m-d H:i:s') . " | " . 
                 htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . " | " . 
                 htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . " | " . 
                 htmlspecialchars($service, ENT_QUOTES, 'UTF-8') . " | " . 
                 htmlspecialchars($budget, ENT_QUOTES, 'UTF-8') . " | " . 
                 htmlspecialchars($timeline, ENT_QUOTES, 'UTF-8') . " | " . 
                 "Fallback Mail: " . ($mail_sent ? 'Yes' : 'No') . "\n";
    
    file_put_contents('form-submissions.log', $log_entry, FILE_APPEND | LOCK_EX);
    
    // Set response for fallback method
    if ($mail_sent) {
        $response['success'] = true;
        $response['message'] = 'Message sent successfully using secure fallback method';
        $response['details']['method'] = 'fallback_mail';
    } else {
        $response['success'] = false;
        $response['message'] = 'Failed to send message using fallback method';
        $response['details']['method'] = 'fallback_mail';
    }
} else {
    // PHPMailer is available, use the full SMTP solution

    // Email configuration for Titan Email
    $smtp_config = [
        'host' => 'smtp.titan.email',
        'port' => 465,
        'username' => 'noreply@websolutionsdev.com',
        'password' => 'Vegeta000$',
        'encryption' => 'ssl'
    ];

    try {
        // Create PHPMailer instance
        $mail = new PHPMailer(true);
        
        // Server settings
        $mail->isSMTP();
        $mail->Host = $smtp_config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $smtp_config['username'];
        $mail->Password = $smtp_config['password'];
        $mail->SMTPSecure = $smtp_config['encryption'];
        $mail->Port = $smtp_config['port'];
        
        // Security settings
        $mail->SMTPDebug = 0;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
                'allow_self_signed' => false
            ]
        ];
        
        // Recipients
        $mail->setFrom($smtp_config['username'], 'WebSolutionsDev Contact Form');
        $mail->addAddress('info@websolutionsdev.com', 'WebSolutionsDev Admin');
        $mail->addReplyTo($email, $name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = "New Contact Form Submission - " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
        
        // Create beautiful HTML email with proper escaping
        $email_body = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #6366f1; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background: #f9fafb; padding: 20px; border-radius: 0 0 8px 8px; }
                .section { margin: 20px 0; }
                .section h3 { color: #6366f1; border-bottom: 2px solid #6366f1; padding-bottom: 5px; }
                .field { margin: 10px 0; }
                .field strong { color: #374151; }
                .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 12px; color: #6b7280; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>New Contact Form Submission</h1>
                    <p>WebSolutionsDev Website</p>
                </div>
                
                <div class='content'>
                    <div class='section'>
                        <h3>Contact Information</h3>
                        <div class='field'><strong>Name:</strong> " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</div>
                        <div class='field'><strong>Email:</strong> " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</div>
                        <div class='field'><strong>Company:</strong> " . htmlspecialchars($company ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "</div>
                    </div>
                    
                    <div class='section'>
                        <h3>Project Details</h3>
                        <div class='field'><strong>Service Interest:</strong> " . htmlspecialchars($service ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "</div>
                        <div class='field'><strong>Budget Range:</strong> " . htmlspecialchars($budget ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "</div>
                        <div class='field'><strong>Project Timeline:</strong> " . htmlspecialchars($timeline ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "</div>
                    </div>
                    
                    <div class='section'>
                        <h3>Message</h3>
                        <div style='background: white; padding: 15px; border-radius: 5px; border-left: 4px solid #6366f1;'>
                            " . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . "
                        </div>
                    </div>
                    
                    <div class='footer'>
                        <p><strong>Sent from:</strong> websolutionsdev.com</p>
                        <p><strong>Date:</strong> " . date('F j, Y \a\t g:i A T') . "</p>
                        <p><strong>IP Address:</strong> " . htmlspecialchars($_SERVER['REMOTE_ADDR'], ENT_QUOTES, 'UTF-8') . "</p>
                        <p><strong>User Agent:</strong> " . htmlspecialchars($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', ENT_QUOTES, 'UTF-8') . "</p>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ";
        
        $mail->Body = $email_body;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $email_body));
        
        // Send admin notification
        $mail_sent = $mail->send();
        
        // Send confirmation email to user
        $user_confirmation_sent = false;
        try {
            $user_mail = new PHPMailer(true);
            
            // Server settings for user email
            $user_mail->isSMTP();
            $user_mail->Host = $smtp_config['host'];
            $user_mail->SMTPAuth = true;
            $user_mail->Username = $smtp_config['username'];
            $user_mail->Password = $smtp_config['password'];
            $user_mail->SMTPSecure = $smtp_config['encryption'];
            $user_mail->Port = $smtp_config['port'];
            
            // Security settings
            $user_mail->SMTPDebug = 0;
            $user_mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => true,
                    'verify_peer_name' => true,
                    'allow_self_signed' => false
                ]
            ];
            
            // Recipients
            $user_mail->setFrom($smtp_config['username'], 'WebSolutionsDev');
            $user_mail->addAddress($email, $name);
            
            // Content
            $user_mail->isHTML(true);
            $user_mail->Subject = "Thank you for contacting WebSolutionsDev";
            
            $user_email_body = "
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset='UTF-8'>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: #10b981; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                    .content { background: #f0fdf4; padding: 20px; border-radius: 0 0 8px 8px; }
                    .summary { background: white; padding: 15px; border-radius: 5px; margin: 20px 0; }
                    .cta { text-align: center; margin: 30px 0; }
                    .cta a { background: #6366f1; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>Thank You!</h1>
                        <p>We've received your message</p>
                    </div>
                    
                    <div class='content'>
                        <h2>Dear " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ",</h2>
                        
                        <p>Thank you for contacting <strong>WebSolutionsDev</strong>! We have received your inquiry and will get back to you within <strong>24-48 hours</strong>.</p>
                        
                        <div class='summary'>
                            <h3>Your Submission Summary:</h3>
                            <p><strong>Service Interest:</strong> " . htmlspecialchars($service ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "</p>
                            <p><strong>Budget Range:</strong> " . htmlspecialchars($budget ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "</p>
                            <p><strong>Project Timeline:</strong> " . htmlspecialchars($timeline ?: 'Not specified', ENT_QUOTES, 'UTF-8') . "</p>
                        </div>
                        
                        <p>If you have any urgent questions, please don't hesitate to reach out directly.</p>
                        
                        <div class='cta'>
                            <a href='https://websolutionsdev.com'>Visit Our Website</a>
                        </div>
                        
                        <p>Best regards,<br>
                        <strong>The WebSolutionsDev Team</strong><br>
                        <a href='https://websolutionsdev.com'>websolutionsdev.com</a></p>
                        
                        <hr style='margin: 30px 0; border: none; border-top: 1px solid #e5e7eb;'>
                        <p style='font-size: 12px; color: #6b7280;'>This is an automated confirmation email. Please do not reply to this email.</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            $user_mail->Body = $user_email_body;
            $user_mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $user_email_body));
            
            $user_confirmation_sent = $user_mail->send();
            
            if ($user_confirmation_sent) {
                // Log successful user confirmation
                $log_entry = date('Y-m-d H:i:s') . " | User confirmation sent to: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "\n";
                file_put_contents('user-confirmations.log', $log_entry, FILE_APPEND | LOCK_EX);
            }
            
        } catch (Exception $e) {
            // Log user confirmation failure (but don't fail the whole process)
            $error_log = date('Y-m-d H:i:s') . " | User confirmation failed for " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . " - " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "\n";
            file_put_contents('user-confirmation-errors.log', $error_log, FILE_APPEND | LOCK_EX);
        }
        
        // Log successful submission securely
        $log_entry = date('Y-m-d H:i:s') . " | " . 
                     htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . " | " . 
                     htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . " | " . 
                     htmlspecialchars($service, ENT_QUOTES, 'UTF-8') . " | " . 
                     htmlspecialchars($budget, ENT_QUOTES, 'UTF-8') . " | " . 
                     htmlspecialchars($timeline, ENT_QUOTES, 'UTF-8') . " | " . 
                     "SMTP Mail: Yes\n";
        
        file_put_contents('form-submissions.log', $log_entry, FILE_APPEND | LOCK_EX);
        
        // Log successful admin notification
        $admin_log = date('Y-m-d H:i:s') . " | Admin notification sent to: info@websolutionsdev.com\n";
        file_put_contents('admin-notifications.log', $admin_log, FILE_APPEND | LOCK_EX);
        
        // Set response for SMTP method
        $response['success'] = true;
        $response['message'] = 'Message sent successfully! Thank you for contacting us.';
        $response['details']['method'] = 'smtp';
        $response['details']['admin_email_sent'] = $mail_sent;
        $response['details']['user_confirmation_sent'] = $user_confirmation_sent;
        
    } catch (Exception $e) {
        // Log error securely
        $error_log = date('Y-m-d H:i:s') . " | ERROR: SMTP failed for " . 
                     htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . " (" . 
                     htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . ") - " . 
                     htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "\n";
        file_put_contents('smtp-errors.log', $error_log, FILE_APPEND | LOCK_EX);
        
        // Set response for SMTP error
        $response['success'] = false;
        $response['message'] = 'Failed to send message. Please try again later.';
        $response['details']['method'] = 'smtp_error';
    }
}

// Send single JSON response
echo json_encode($response);
exit();
?>
