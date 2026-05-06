<?php
// ===== EMAIL CONFIGURATION UPDATER =====

if (isset($_POST['update_email'])) {
    $gmail = trim($_POST['gmail_address']);
    $appPassword = trim($_POST['app_password']);

    if (empty($gmail) || empty($appPassword)) {
        $error = "Please fill in both Gmail address and app password";
    } elseif (!filter_var($gmail, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid Gmail address";
    } elseif (strlen($appPassword) !== 16 && strlen(str_replace('-', '', $appPassword)) !== 16) {
        $error = "App password should be 16 characters (with or without dashes)";
    } else {
        // Clean app password (remove dashes)
        $cleanPassword = str_replace('-', '', $appPassword);

        $configContent = "<?php\n" .
            "// Email settings for Student Mentoring System\n" .
            "define('EMAIL_HOST', 'smtp.gmail.com');\n" .
            "define('EMAIL_PORT', 587);\n" .
            "define('EMAIL_SECURE', 'tls');\n" .
            "define('EMAIL_USERNAME', '$gmail');\n" .
            "define('EMAIL_PASSWORD', '$cleanPassword');\n" .
            "define('EMAIL_FROM_NAME', 'Student Mentoring System');\n" .
            "define('EMAIL_FROM_ADDRESS', EMAIL_USERNAME);\n" .
            "?>\n";

        file_put_contents('email_settings.php', $configContent);

        $success = "Email configuration updated successfully! Test by adding a student.";
    }
}


echo "<h1>🔧 Email Configuration Updater</h1>";

if (isset($success)) {
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<strong>✅ Success!</strong> $success";
    echo "</div>";
}

if (isset($error)) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<strong>❌ Error:</strong> $error";
    echo "</div>";
}

echo "<div style='background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h2>📧 Configure Email Credentials</h2>";
echo "<p>Enter your Gmail credentials to enable automatic email sending:</p>";

echo "<form method='post' style='max-width: 500px;'>";
echo "<div style='margin-bottom: 15px;'>";
echo "<label style='display: block; margin-bottom: 5px;'><strong>Gmail Address:</strong></label>";
echo "<input type='email' name='gmail_address' placeholder='your-email@gmail.com' required ";
echo "style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;'>";
echo "</div>";

echo "<div style='margin-bottom: 15px;'>";
echo "<label style='display: block; margin-bottom: 5px;'><strong>Gmail App Password:</strong></label>";
echo "<input type='password' name='app_password' placeholder='abcd-efgh-ijkl-mnop' required ";
echo "style='width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;'>";
echo "<small style='color: #666; display: block; margin-top: 5px;'>";
echo "16-character password from <a href='https://myaccount.google.com/apppasswords' target='_blank'>Google App Passwords</a>";
echo "</small>";
echo "</div>";

echo "<button type='submit' name='update_email' style='background: #007bff; color: white; padding: 10px 20px; ";
echo "border: none; border-radius: 5px; cursor: pointer;'>Update Email Configuration</button>";
echo "</form>";
echo "</div>";

echo "<h2>📋 How to Get Gmail App Password</h2>";
echo "<ol>";
echo "<li>Go to <a href='https://myaccount.google.com/security' target='_blank'>Google Account Security</a></li>";
echo "<li>Enable <strong>2-Step Verification</strong> (if not already enabled)</li>";
echo "<li>Go to <a href='https://myaccount.google.com/apppasswords' target='_blank'>App Passwords</a></li>";
echo "<li>Select <strong>'Mail'</strong> and <strong>'Windows Computer'</strong></li>";
echo "<li>Click <strong>'Generate'</strong></li>";
echo "<li>Copy the <strong>16-character password</strong></li>";
echo "</ol>";

echo "<h2>🧪 Test Configuration</h2>";
echo "<p>After updating credentials:</p>";
echo "<ol>";
echo "<li>Go to Admin Panel → Students → Add New Student</li>";
echo "<li>Fill in student details and submit</li>";
echo "<li>Check if the student receives an email with login credentials</li>";
echo "</ol>";

echo "<div style='background: #e7f3ff; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
echo "<h4>📧 What the Student Will Receive:</h4>";
echo "<pre style='background: white; padding: 10px; border: 1px solid #ddd; border-radius: 3px;'>";
echo "Subject: Your Student Mentoring System Account Credentials

Dear [Student Name],

Welcome to the Student Mentoring System!

Your account has been successfully created by the administrator. Here are your login credentials:

Username/Email: student@example.com
Password: abc123xyz

Please login at: http://localhost/Student%20Mentoring%20System_Coding/Student%20Mentoring%20System/

Important:
- Change your password after first login for security
- Keep your credentials confidential
- Contact support if you have any issues

Best regards,
Student Mentoring System Team";
echo "</pre>";
echo "</div>";

echo "<hr>";
echo "<p><a href='index.php'>← Back to Login</a> | <a href='email_config.php'>Email Configuration Guide</a></p>";
?>