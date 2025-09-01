<?php
// Start session first - BEFORE any HTML output
session_start();

// Include CSRF token functions
require_once 'csrf-token.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Session Debug - WebSolutionsDev</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; line-height: 1.6; }
        .form-group { margin: 20px 0; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #6366f1; color: white; padding: 12px 24px; border: none; border-radius: 5px; cursor: pointer; position: relative; }
        button:hover { background: #4f46e5; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto; }
        
        /* Beautiful Alert System */
        .alert {
            margin: 20px 0;
            padding: 0;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: slideInDown 0.4s ease-out;
            border: none;
            position: relative;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }
        
        .alert-error {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
        }
        
        .alert-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 20px 8px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .alert-title {
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .alert-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        
        .alert-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.1);
        }
        
        .alert-message {
            padding: 12px 20px 20px 20px;
            font-size: 16px;
            line-height: 1.5;
        }
        
        /* Alert Animations */
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideOutUp {
            from {
                opacity: 1;
                transform: translateY(0);
            }
            to {
                opacity: 0;
                transform: translateY(-20px);
            }
        }
        
        .alert.removing {
            animation: slideOutUp 0.3s ease-in forwards;
        }
        
        /* Enhanced Button States */
        button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
        }
        
        button:disabled:hover {
            background: #9ca3af;
            transform: none;
        }
        
        /* Loading Animation */
        button:disabled::after {
            content: '';
            position: absolute;
            width: 16px;
            height: 16px;
            margin: auto;
            border: 2px solid transparent;
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
<?php
// Debug information
echo "<h1>Session Debug Information</h1>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Session Status:</strong> " . (session_status() === PHP_SESSION_ACTIVE ? 'Active' : 'Inactive') . "</p>";
echo "<p><strong>Session Name:</strong> " . session_name() . "</p>";
echo "<p><strong>Session Save Path:</strong> " . session_save_path() . "</p>";

// Check if CSRF token exists
if (isset($_SESSION['csrf_token'])) {
    echo "<p><strong>CSRF Token in Session:</strong> " . $_SESSION['csrf_token'] . "</p>";
} else {
    echo "<p><strong>CSRF Token in Session:</strong> NOT SET</p>";
}

// Generate new token
$new_token = generateCSRFToken();
echo "<p><strong>New Generated Token:</strong> " . $new_token . "</p>";

// Check if tokens match
if (isset($_SESSION['csrf_token']) && $_SESSION['csrf_token'] === $new_token) {
    echo "<p><strong>Token Match:</strong> YES</p>";
} else {
    echo "<p><strong>Token Match:</strong> NO</p>";
}

// Show all session data
echo "<h2>All Session Data:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Test form
echo "<h2>Test Form</h2>";
echo "<form id='test-form' method='POST'>";
echo "<input type='hidden' name='csrf_token' value='" . htmlspecialchars($new_token, ENT_QUOTES, 'UTF-8') . "'>";
echo "<input type='text' name='test_input' value='test'>";
echo "<button type='submit'>Test Submit</button>";
echo "</form>";

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>Form Submission Result:</h2>";
    
    if (isset($_POST['csrf_token'])) {
        echo "<p><strong>CSRF Token Received:</strong> " . htmlspecialchars($_POST['csrf_token'], ENT_QUOTES, 'UTF-8') . "</p>";
        
        if (validateCSRFToken($_POST['csrf_token'])) {
            showAlert('success', '✅ CSRF Validation', 'SUCCESS - Token is valid!');
        } else {
            showAlert('error', '❌ CSRF Validation', 'FAILED - Token is invalid!');
        }
    } else {
        showAlert('error', '❌ CSRF Token', 'NOT RECEIVED');
    }
    
    echo "<p><strong>Test Input:</strong> " . htmlspecialchars($_POST['test_input'] ?? 'None', ENT_QUOTES, 'UTF-8') . "</p>";
}

function showAlert($type, $title, $message) {
    echo "<div class='alert alert-{$type}'>";
    echo "<div class='alert-header'>";
    echo "<span class='alert-title'>{$title}</span>";
    echo "</div>";
    echo "<div class='alert-message'>{$message}</div>";
    echo "</div>";
}
?>

<script>
    // Add JavaScript for better form handling
    document.getElementById('test-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        
        // Show loading state
        submitBtn.textContent = 'Processing...';
        submitBtn.disabled = true;
        
        // Submit form normally (will reload page with results)
        this.submit();
    });
</script>
</body>
</html>
