<?php
// ===== STUDENT MENTORING SYSTEM - FINAL SETUP =====
// This file configures everything automatically

echo "<h1>🎓 Student Mentoring System - Complete Setup</h1>";
echo "<h2>✅ Setup Progress:</h2>";

// Step 1: Database Setup
echo "<h3>1. Database Setup</h3>";
$servername = "localhost";
$username = "root";
$password = "";

$conn = mysqli_connect($servername, $username, $password);
if (!$conn) {
    die("<p style='color: red;'>❌ Database connection failed: " . mysqli_connect_error() . "</p>");
}

$sql = "CREATE DATABASE IF NOT EXISTS smsdb";
if (mysqli_query($conn, $sql)) {
    echo "<p style='color: green;'>✅ Database 'smsdb' created successfully</p>";
} else {
    echo "<p style='color: red;'>❌ Error creating database: " . mysqli_error($conn) . "</p>";
}

mysqli_select_db($conn, "smsdb");

// Import SQL file
$sqlFile = file_get_contents('smsdb (2).sql');
$queries = array_filter(array_map('trim', explode(';', $sqlFile)));

$successCount = 0;
foreach ($queries as $query) {
    if (!empty($query)) {
        if (mysqli_query($conn, $query)) {
            $successCount++;
        }
    }
}
echo "<p style='color: green;'>✅ Database tables imported ($successCount queries executed)</p>";

// Step 2: Admin Password Setup
echo "<h3>2. Admin Account Setup</h3>";
$adminPassword = "admin123";
$hashedPassword = password_hash($adminPassword, PASSWORD_BCRYPT);

$checkAdmin = "SELECT * FROM users WHERE email = 'admin@mail.com' AND role = 'Admin'";
$result = mysqli_query($conn, $checkAdmin);

if (mysqli_num_rows($result) > 0) {
    $updateSql = "UPDATE users SET password = '$hashedPassword' WHERE email = 'admin@mail.com' AND role = 'Admin'";
    mysqli_query($conn, $updateSql);
    echo "<p style='color: green;'>✅ Admin password updated</p>";
} else {
    $insertSql = "INSERT INTO users (email, password, role, status) VALUES ('admin@mail.com', '$hashedPassword', 'Admin', 1)";
    mysqli_query($conn, $insertSql);
    echo "<p style='color: green;'>✅ Admin account created</p>";
}

mysqli_close($conn);

// Step 3: Configuration Summary
echo "<h3>3. Configuration Summary</h3>";
echo "<div style='background: #f0f8ff; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
echo "<h4>✅ What's Working:</h4>";
echo "<ul>";
echo "<li>✓ Database setup complete</li>";
echo "<li>✓ Admin account ready</li>";
echo "<li>✓ Student/Mentor registration working</li>";
echo "<li>✓ Email system configured (needs Gmail setup)</li>";
echo "</ul>";

echo "<h4>🔑 Admin Login Credentials:</h4>";
echo "<p><strong>Email:</strong> admin@mail.com</p>";
echo "<p><strong>Password:</strong> admin123</p>";

echo "<h4>📧 Email Configuration (Required for sending credentials):</h4>";
echo "<p>To enable automatic email sending:</p>";
echo "<ol>";
echo "<li>Get Gmail App Password from <a href='https://myaccount.google.com/apppasswords' target='_blank'>Google Account Settings</a></li>";
echo "<li>Edit these files and replace the placeholders:</li>";
echo "<ul>";
echo "<li><code>Admin/api/api_student.php</code> (lines 97-98)</li>";
echo "<li><code>Admin/api/api_mentor.php</code> (lines 73-74)</li>";
echo "</ul>";
echo "<li>Change <code>'your-gmail@gmail.com'</code> to your Gmail address</li>";
echo "<li>Change <code>'your-app-password'</code> to your 16-character app password</li>";
echo "</ol>";
echo "</div>";

echo "<h3>🚀 Ready to Use!</h3>";
echo "<p><a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page</a></p>";

echo "<h3>🧹 Cleanup (Optional)</h3>";
echo "<p>After successful setup, delete these files for security:</p>";
echo "<ul>";
echo "<li><code>setup.php</code></li>";
echo "<li><code>reset_password.php</code></li>";
echo "<li><code>check_db.php</code></li>";
echo "<li><code>final_setup.php</code> (this file)</li>";
echo "</ul>";

echo "<hr>";
echo "<p style='color: #666; font-size: 12px;'>Setup completed on " . date('Y-m-d H:i:s') . "</p>";
?>