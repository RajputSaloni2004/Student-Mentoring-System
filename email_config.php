<?php
// ===== EMAIL CONFIGURATION HELPER =====

echo "<h1>📧 Email Configuration Guide</h1>";
echo "<h2>Current Status: SMTP Authentication Failed</h2>";
echo "<p style='color: red;'>❌ The system is using placeholder email credentials</p>";

echo "<h2>🔧 How to Fix Email Sending</h2>";

// Option 1: Gmail (Recommended)
echo "<h3>Option 1: Gmail SMTP (Easiest)</h3>";
echo "<ol>";
echo "<li><strong>Enable 2-Step Verification:</strong></li>";
echo "<ul><li>Go to <a href='https://myaccount.google.com/security' target='_blank'>Google Account Security</a></li>";
echo "<li>Enable '2-Step Verification'</li></ul>";

echo "<li><strong>Generate App Password:</strong></li>";
echo "<ul><li>Go to <a href='https://myaccount.google.com/apppasswords' target='_blank'>App Passwords</a></li>";
echo "<li>Select 'Mail' → 'Windows Computer'</li>";
echo "<li>Click 'Generate' and copy the 16-character password</li></ul>";

echo "<li><strong>Update Code:</strong></li>";
echo "<ul><li>Edit <code>Admin/api/api_student.php</code> lines 97-98</li>";
echo "<li>Edit <code>Admin/api/api_mentor.php</code> lines 73-74</li>";
echo "<li>Replace placeholders with your real Gmail credentials</li></ul>";
echo "</ol>";

// Option 2: Alternative Email Services
echo "<h3>Option 2: Alternative Email Services</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Service</th><th>SMTP Host</th><th>Port</th><th>Notes</th></tr>";
echo "<tr><td>Outlook/Hotmail</td><td>smtp-mail.outlook.com</td><td>587</td><td>Requires app password</td></tr>";
echo "<tr><td>Yahoo Mail</td><td>smtp.mail.yahoo.com</td><td>587</td><td>Requires app password</td></tr>";
echo "<tr><td>Zoho Mail</td><td>smtp.zoho.com</td><td>587</td><td>Free SMTP service</td></tr>";
echo "<tr><td>SendGrid</td><td>smtp.sendgrid.net</td><td>587</td><td>API key required</td></tr>";
echo "</table>";

// Option 3: Local Email Testing
echo "<h3>Option 3: Local Email Testing (Development Only)</h3>";
echo "<p>Use <strong>MailHog</strong> or <strong>Papercut</strong> for local email testing:</p>";
echo "<ul>";
echo "<li><strong>MailHog:</strong> <code>go get github.com/mailhog/MailHog</code> then <code>MailHog</code></li>";
echo "<li><strong>Papercut:</strong> Download from papercut.codeplex.com</li>";
echo "<li>Configure SMTP to <code>localhost:1025</code></li>";
echo "</ul>";

// Current Configuration Display
echo "<h2>📋 Current Configuration</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
echo "<h4>Student Registration (api_student.php):</h4>";
echo "<pre style='background: white; padding: 10px; border: 1px solid #ddd;'>";
echo "Line 97: \$mail->Username = 'your-email@gmail.com';\n";
echo "Line 98: \$mail->Password = 'your-app-password';\n";
echo "Line 101: \$mail->setFrom('your-email@gmail.com', 'Student Mentoring System');";
echo "</pre>";

echo "<h4>Mentor Registration (api_mentor.php):</h4>";
echo "<pre style='background: white; padding: 10px; border: 1px solid #ddd;'>";
echo "Line 73: \$mail->Username = 'your-email@gmail.com';\n";
echo "Line 74: \$mail->Password = 'your-app-password';\n";
echo "Line 77: \$mail->setFrom('your-email@gmail.com', 'Student Mentoring System');";
echo "</pre>";
echo "</div>";

// Test Email Function
echo "<h2>🧪 Test Email Configuration</h2>";
echo "<form method='post' style='background: #e8f5e8; padding: 20px; border-radius: 10px;'>";
echo "<h4>Send Test Email:</h4>";
echo "<label>Test Email Address: <input type='email' name='test_email' placeholder='your-email@example.com' required></label><br><br>";
echo "<button type='submit' name='test_email_send' style='background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;'>Send Test Email</button>";
echo "</form>";

// Handle test email
if (isset($_POST['test_email_send']) && isset($_POST['test_email'])) {
    $testEmail = $_POST['test_email'];

    echo "<h3>Test Results:</h3>";
    echo "<div style='background: #fff3cd; padding: 15px; border-radius: 5px; border: 1px solid #ffeaa7;'>";

    // Check if credentials are configured
    if (strpos(file_get_contents('Admin/api/api_student.php'), 'your-email@gmail.com') !== false) {
        echo "<p style='color: orange;'>⚠️ Email not configured - still using placeholder credentials</p>";
        echo "<p>Please update the email configuration first, then test again.</p>";
    } else {
        echo "<p style='color: green;'>✓ Email appears to be configured</p>";
        echo "<p>Test email would be sent to: <strong>$testEmail</strong></p>";
        echo "<p><em>Note: Actual sending requires proper SMTP credentials</em></p>";
    }

    echo "</div>";
}

echo "<hr>";
echo "<p><a href='index.php'>← Back to Login</a> | <a href='system_status.php'>Check System Status</a></p>";
?>