<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection without selecting database first
$conn = mysqli_connect($servername, $username, $password);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS smsdb";
if (mysqli_query($conn, $sql)) {
    echo "Database created successfully or already exists.<br>";
} else {
    echo "Error creating database: " . mysqli_error($conn) . "<br>";
}

// Select the database
mysqli_select_db($conn, "smsdb");

// Read and execute the SQL file
$sqlFile = file_get_contents('smsdb (2).sql');

// Split the SQL file into individual queries
$queries = array_filter(array_map('trim', explode(';', $sqlFile)));

foreach ($queries as $query) {
    if (!empty($query)) {
        if (mysqli_query($conn, $query)) {
            // Success - query executed
        } else {
            echo "Error executing query: " . mysqli_error($conn) . "<br>";
        }
    }
}

// ===== CHANGE PASSWORD HERE (LINE BELOW) =====
$adminPassword = "admin123";  // <-- CHANGE THIS PASSWORD
// ===== END OF PASSWORD SETTING =====

$hashedPassword = password_hash($adminPassword, PASSWORD_BCRYPT);

// Update or insert admin account
$checkAdmin = "SELECT * FROM users WHERE email = 'admin@mail.com' AND role = 'Admin'";
$result = mysqli_query($conn, $checkAdmin);

if (mysqli_num_rows($result) > 0) {
    // Update existing admin
    $updateSql = "UPDATE users SET password = '$hashedPassword' WHERE email = 'admin@mail.com' AND role = 'Admin'";
    mysqli_query($conn, $updateSql);
} else {
    // Insert new admin
    $insertSql = "INSERT INTO users (email, password, role, status) VALUES ('admin@mail.com', '$hashedPassword', 'Admin', 1)";
    mysqli_query($conn, $insertSql);
}

echo "<h2 style='color: green;'>✓ Database setup completed successfully!</h2>";
echo "<p><strong>✓ Admin account created/updated!</strong></p>";
echo "<p><strong>Admin Login Credentials:</strong></p>";
echo "<ul>";
echo "<li><strong>Email:</strong> admin@mail.com</li>";
echo "<li><strong>Password:</strong> " . htmlspecialchars($adminPassword) . "</li>";
echo "</ul>";
echo "<p><a href='index.php'>Go to Login Page</a></p>";

mysqli_close($conn);
?>
