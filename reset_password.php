<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = mysqli_connect($servername, $username, $password, "smsdb");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// New password to set
$newPassword = "admin123";
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 10]);

// Update admin password
$sql = "UPDATE users SET password = '$hashedPassword' WHERE email = 'admin@mail.com' AND role = 'Admin'";

if (mysqli_query($conn, $sql)) {
    echo "<h2 style='color: green;'>✓ Password reset successfully!</h2>";
    echo "<p><strong>Admin Login Credentials:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Email:</strong> admin@mail.com</li>";
    echo "<li><strong>Password:</strong> admin123</li>";
    echo "</ul>";
    echo "<p><a href='index.php'>Go to Login Page</a></p>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
