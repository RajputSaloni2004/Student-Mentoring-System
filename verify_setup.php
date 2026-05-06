<?php
/**
 * Quick Database Verification
 * Check if all professional features tables exist
 */

require "includes/conn.php";

echo "<h1>🔍 Professional Features Database Verification</h1>";
echo "<div style='font-family: monospace; background: #f8f9fa; padding: 20px; border-radius: 5px;'>";

// Tables to check
$tables_to_check = [
    'otp_verification', 'user_settings', 'chat_conversations', 'chat_messages',
    'resources', 'resource_access_log', 'faq', 'knowledge_base',
    'support_tickets', 'ticket_replies', 'audit_logs', 'analytics_logs',
    'badges', 'user_badges', 'announcements', 'meeting_attendance',
    'meeting_recordings', 'generated_reports', 'bulk_imports', 'bulk_import_details',
    'mentor_ratings', 'system_settings'
];

$existing_tables = 0;
$missing_tables = 0;

echo "<h3>📋 Table Status:</h3>";
foreach ($tables_to_check as $table) {
    $result = mysqli_query($conn, "SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'smsdb' AND TABLE_NAME = '$table'");
    if (mysqli_num_rows($result) > 0) {
        echo "✅ <strong>$table</strong> - EXISTS<br>";
        $existing_tables++;
    } else {
        echo "❌ <strong>$table</strong> - MISSING<br>";
        $missing_tables++;
    }
}

echo "<br><h3>📊 Summary:</h3>";
echo "✅ Tables found: <strong>$existing_tables</strong><br>";
echo "❌ Tables missing: <strong>$missing_tables</strong><br>";

// Check if helpers file exists
echo "<br><h3>📁 Helper Functions:</h3>";
if (file_exists("includes/helpers.php")) {
    echo "✅ <strong>includes/helpers.php</strong> - EXISTS<br>";
} else {
    echo "❌ <strong>includes/helpers.php</strong> - MISSING<br>";
}

// Check directories
echo "<br><h3>📂 Required Directories:</h3>";
$dirs = ['resources/uploads', 'reports', 'logs'];
foreach ($dirs as $dir) {
    if (is_dir($dir)) {
        echo "✅ <strong>$dir</strong> - EXISTS<br>";
    } else {
        echo "❌ <strong>$dir</strong> - MISSING<br>";
    }
}

echo "</div>";

if ($existing_tables == count($tables_to_check) && file_exists("includes/helpers.php")) {
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
    echo "<h4>🎉 SUCCESS! All Professional Features Ready!</h4>";
    echo "<p>You can now use all the new features:</p>";
    echo "<ul>";
    echo "<li>📊 <strong>Admin Dashboard:</strong> <a href='Admin/dashboard_analytics.php'>View Analytics</a></li>";
    echo "<li>💬 <strong>Messaging:</strong> Login as Student/Mentor to access</li>";
    echo "<li>📚 <strong>Knowledge Base:</strong> <a href='Student/knowledge_base.php'>Browse Articles</a></li>";
    echo "<li>❓ <strong>FAQ:</strong> <a href='Student/faq.php'>Search FAQs</a></li>";
    echo "<li>🆘 <strong>Support:</strong> <a href='Student/support.php'>Create Tickets</a></li>";
    echo "<li>📖 <strong>Resources:</strong> <a href='Student/resources.php'>Download Materials</a></li>";
    echo "<li>🔐 <strong>2FA:</strong> Enable in user settings</li>";
    echo "<li>📤 <strong>Bulk Import:</strong> <a href='Admin/bulk_import.php'>Import Users</a></li>";
    echo "</ul>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin-top: 20px;'>";
    echo "<h4>⚠️ Setup Incomplete</h4>";
    echo "<p>Please check the missing items above and run the setup again.</p>";
    echo "</div>";
}
?>