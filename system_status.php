<?php
// ===== SYSTEM CONFIGURATION STATUS =====

echo "<h2>🔧 System Configuration Status</h2>";

// Database Check
echo "<h3>📊 Database Status</h3>";
$conn = mysqli_connect("localhost", "root", "", "smsdb");
if ($conn) {
    echo "<p style='color: green;'>✅ Database connected successfully</p>";

    // Check tables
    $tables = ['users', 'student', 'mentor', 'doubts', 'meeting', 'notification'];
    foreach ($tables as $table) {
        $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
        if (mysqli_num_rows($result) > 0) {
            echo "<span style='color: green;'>✓</span> $table table exists<br>";
        } else {
            echo "<span style='color: red;'>✗</span> $table table missing<br>";
        }
    }

    // Check admin user
    $adminCheck = mysqli_query($conn, "SELECT * FROM users WHERE role = 'Admin'");
    if (mysqli_num_rows($adminCheck) > 0) {
        echo "<p style='color: green;'>✅ Admin account exists</p>";
    } else {
        echo "<p style='color: red;'>❌ Admin account missing</p>";
    }

    mysqli_close($conn);
} else {
    echo "<p style='color: red;'>❌ Database connection failed</p>";
}

// Email Configuration Check
echo "<h3>📧 Email Configuration</h3>";
$studentFile = 'Admin/api/api_student.php';
$mentorFile = 'Admin/api/api_mentor.php';

$studentContent = file_get_contents($studentFile);
$mentorContent = file_get_contents($mentorFile);

$studentConfigured = strpos($studentContent, 'your-email@gmail.com') === false;
$mentorConfigured = strpos($mentorContent, 'your-email@gmail.com') === false;

if ($studentConfigured && $mentorConfigured) {
    echo "<p style='color: green;'>✅ Email appears to be configured</p>";
    echo "<p><small>Student and mentor registration will send emails</small></p>";
} else {
    echo "<p style='color: orange;'>⚠️ Email not configured - using placeholder credentials</p>";
    echo "<p><small><a href='update_email.php'>Configure email now</a> or <a href='email_config.php'>view setup guide</a></small></p>";
}

// File Permissions
echo "<h3>📁 File Permissions</h3>";
$criticalFiles = [
    'includes/conn.php',
    'Admin/api/api_student.php',
    'Admin/api/api_mentor.php',
    'index.php'
];

foreach ($criticalFiles as $file) {
    if (file_exists($file)) {
        echo "<span style='color: green;'>✓</span> $file exists<br>";
    } else {
        echo "<span style='color: red;'>✗</span> $file missing<br>";
    }
}

echo "<hr>";
echo "<p><a href='index.php'>← Back to Login</a> | <a href='final_setup.php'>Run Setup Again</a></p>";
?>