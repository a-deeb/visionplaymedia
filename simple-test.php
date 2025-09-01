<?php
// Start session
session_start();

// Simple CSRF token generation
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Simple CSRF Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .form-group { margin: 20px 0; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; }
        button { background: #6366f1; color: white; padding: 12px 24px; border: none; border-radius: 5px; cursor: pointer; position: relative; }
        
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
    <h1>Simple CSRF Test</h1>
    
    <p><strong>Session ID:</strong> <?php echo session_id(); ?></p>
    <p><strong>CSRF Token:</strong> <?php echo $csrf_token; ?></p>
    
    <form id="test-form" method="POST">
        <div class="form-group">
            <label>Name:</label>
            <input type="text" name="name" value="Test User" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="test@example.com" required>
        </div>
        
        <div class="form-group">
            <label>Message:</label>
            <textarea name="message" rows="4" required>Test message</textarea>
        </div>
        
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
        
        <button type="submit">Submit Test</button>
    </form>
    
    <script>
        document.getElementById('test-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            
            // Show loading state
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            
            // Remove any existing alerts
            removeExistingAlerts();
            
            const formData = new FormData(this);
            
            fetch('send-email-secure.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', '🎉 Success!', data.message);
                    this.reset(); // Clear the form
                } else {
                    showAlert('error', '❌ Error', data.message);
                }
            })
            .catch(error => {
                showAlert('error', '❌ Error', 'Failed to send message. Please try again.');
            })
            .finally(() => {
                // Reset button state
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
        
        function showAlert(type, title, message) {
            // Remove any existing alerts
            removeExistingAlerts();
            
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type}`;
            
            alertDiv.innerHTML = `
                <div class="alert-header">
                    <span class="alert-title">${title}</span>
                    <button class="alert-close" onclick="this.parentElement.parentElement.remove()">×</button>
                </div>
                <div class="alert-message">${message}</div>
            `;
            
            // Insert alert after the form
            const form = document.getElementById('test-form');
            form.parentNode.insertBefore(alertDiv, form.nextSibling);
            
            // Auto-remove success alerts after 5 seconds
            if (type === 'success') {
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.remove();
                    }
                }, 5000);
            }
        }
        
        function removeExistingAlerts() {
            const existingAlerts = document.querySelectorAll('.alert');
            existingAlerts.forEach(alert => alert.remove());
        }
    </script>
    
    <?php
    // Show POST data if form was submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        echo "<h2>Form Data Received:</h2>";
        echo "<p><strong>CSRF Token Received:</strong> " . htmlspecialchars($_POST['csrf_token'] ?? 'None', ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p><strong>CSRF Token in Session:</strong> " . htmlspecialchars($_SESSION['csrf_token'] ?? 'None', ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p><strong>Tokens Match:</strong> " . (($_POST['csrf_token'] ?? '') === ($_SESSION['csrf_token'] ?? '') ? 'YES' : 'NO') . "</p>";
        echo "<p><strong>Name:</strong> " . htmlspecialchars($_POST['name'] ?? 'None', ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p><strong>Email:</strong> " . htmlspecialchars($_POST['email'] ?? 'None', ENT_QUOTES, 'UTF-8') . "</p>";
        echo "<p><strong>Message:</strong> " . htmlspecialchars($_POST['message'] ?? 'None', ENT_QUOTES, 'UTF-8') . "</p>";
    }
    ?>
</body>
</html>
