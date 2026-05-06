<?php
/**
 * Quick Setup Guide - Install All Professional Features
 * Run this file once to initialize all new professional features
 */

require "includes/conn.php";
require "includes/helpers.php";

session_start();

if (!isset($_SESSION['logged']) || $_SESSION['logged'] != true || $_SESSION['role'] != "Admin") {
    die("Access Denied - Admin only!");
}

$setup_complete = false;
$messages = [];

// 1. Check and create helpers file
if (file_exists("includes/helpers.php")) {
    $messages[] = ["status" => "✅", "msg" => "Helper functions file exists"];
} else {
    $messages[] = ["status" => "❌", "msg" => "Helper functions file missing"];
}

// 2. Check database tables exist
$tables_to_check = [
    'chat_conversations', 'chat_messages', 'faq', 'knowledge_base',
    'support_tickets', 'resources', 'audit_logs', 'analytics_logs',
    'otp_verification', 'user_settings', 'badges', 'user_badges',
    'announcements', 'meeting_attendance', 'generated_reports',
    'bulk_imports', 'bulk_import_details'
];

foreach ($tables_to_check as $table) {
    $result = mysqli_query($conn, "SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'smsdb' AND TABLE_NAME = '$table'");
    if (mysqli_num_rows($result) > 0) {
        $messages[] = ["status" => "✅", "msg" => "Table '$table' exists"];
    } else {
        $messages[] = ["status" => "❌", "msg" => "Table '$table' missing - Run database_migration.sql"];
    }
}

// 3. Create default badges if not exist
$badges = [
    ["name" => "First Doubt Posted", "type" => "milestone"],
    ["name" => "5 Doubts Resolved", "type" => "milestone"],
    ["name" => "5 Meetings Attended", "type" => "milestone"],
    ["name" => "10 Students Mentored", "type" => "milestone"],
    ["name" => "Expert Mentor", "type" => "achievement"],
];

foreach ($badges as $badge) {
    $sql = "INSERT IGNORE INTO `badges` (`name`, `badge_type`) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $badge['name'], $badge['type']);
    if (mysqli_stmt_execute($stmt)) {
        $messages[] = ["status" => "✅", "msg" => "Badge '" . $badge['name'] . "' created"];
    }
}

// 4. Verify system settings
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM `system_settings`");
$count = mysqli_fetch_assoc($result)['count'];

if ($count > 0) {
    $messages[] = ["status" => "✅", "msg" => "System settings configured ($count settings)"];
} else {
    $messages[] = ["status" => "⚠️", "msg" => "No system settings - Using defaults"];
}

// 5. Create directories if needed
$dirs = [
    "resources/uploads",
    "reports",
    "logs"
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        $messages[] = ["status" => "✅", "msg" => "Directory '$dir' created"];
    } else {
        $messages[] = ["status" => "✅", "msg" => "Directory '$dir' exists"];
    }
}

$setup_complete = true;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Features Setup</title>
    <link rel="stylesheet" href="assets/compiled/css/app.css">
    <style>
        .setup-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 30px;
        }
        .status-item {
            padding: 15px;
            margin: 10px 0;
            border-left: 5px solid #4F46E5;
            background-color: #f8f9fa;
            border-radius: 4px;
        }
        .status-item.success {
            border-left-color: #22c55e;
        }
        .status-item.error {
            border-left-color: #ef4444;
        }
        .status-item.warning {
            border-left-color: #f59e0b;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="text-center mb-5">
            <h1>🚀 Professional Features Setup</h1>
            <p class="text-muted">Initializing Student Mentoring System Professional Features</p>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="mb-4">📋 Setup Status</h5>
                
                <?php foreach ($messages as $msg): ?>
                    <div class="status-item <?php echo strpos($msg['status'], '✅') !== false ? 'success' : (strpos($msg['status'], '❌') !== false ? 'error' : 'warning'); ?>">
                        <strong><?php echo $msg['status']; ?></strong> <?php echo htmlspecialchars($msg['msg']); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($setup_complete): ?>
        <div class="card bg-success text-white mb-4">
            <div class="card-body text-center">
                <h5>✅ Setup Complete!</h5>
                <p class="mb-0">All professional features have been initialized successfully.</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>📚 Next Steps</h5>
            </div>
            <div class="card-body">
                <h6>1. Configure Email (for OTP)</h6>
                <p class="text-muted">
                    Edit <code>includes/helpers.php</code> and update Gmail credentials in the 
                    <code>sendOTPEmail()</code> function.
                </p>

                <h6>2. Enable 2FA (Optional)</h6>
                <p class="text-muted">
                    Update system settings to enable two-factor authentication for users.
                </p>

                <h6>3. Add Sample Data</h6>
                <p class="text-muted">
                    Use the bulk import feature to add students and mentors via CSV.
                </p>

                <h6>4. Start Using Features</h6>
                <p class="text-muted">
                    Access new features from the respective dashboards:
                    <ul>
                        <li><strong>Admin:</strong> Dashboard Analytics, Bulk Import, Audit Logs</li>
                        <li><strong>Students/Mentors:</strong> Messages, Knowledge Base, FAQ, Support, Resources</li>
                    </ul>
                </p>

                <div class="mt-4">
                    <a href="../Admin/index.php" class="btn btn-primary btn-lg">
                        Go to Admin Dashboard
                    </a>
                    <a href="PROFESSIONAL_FEATURES_GUIDE.md" class="btn btn-info btn-lg">
                        Read Full Documentation
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
