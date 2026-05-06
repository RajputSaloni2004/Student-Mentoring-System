<?php
require "includes/conn.php";
require "includes/helpers.php";

session_start();

// If not waiting for 2FA, redirect to login
if (!isset($_SESSION['2fa_user_id']) || !isset($_SESSION['2fa_pending'])) {
    header("Location: index.php");
    exit;
}

$message = '';
$messageType = '';
$user_id = $_SESSION['2fa_user_id'];

// Handle OTP verification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify_otp'])) {
    $otp = sanitizeInput($_POST['otp'] ?? '');
    
    if (!empty($otp)) {
        if (verifyOTP($user_id, $otp)) {
            // Get user info and complete login
            $userSQL = "SELECT * FROM `users` WHERE `id` = ?";
            $stmt = mysqli_prepare($conn, $userSQL);
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            $userResult = mysqli_stmt_get_result($stmt);
            $user = mysqli_fetch_assoc($userResult);
            
            // Set session
            $_SESSION['logged'] = true;
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            // Get user details based on role
            if ($user['role'] === 'Student') {
                $detailSQL = "SELECT * FROM `student` WHERE `user_id` = ?";
            } elseif ($user['role'] === 'Mentor') {
                $detailSQL = "SELECT * FROM `mentor` WHERE `user_id` = ?";
            }
            
            if (isset($detailSQL)) {
                $stmt = mysqli_prepare($conn, $detailSQL);
                mysqli_stmt_bind_param($stmt, "i", $user_id);
                mysqli_stmt_execute($stmt);
                $detailResult = mysqli_stmt_get_result($stmt);
                $details = mysqli_fetch_assoc($detailResult);
                
                if ($user['role'] === 'Student') {
                    $_SESSION['student_id'] = $details['student_id'];
                    $_SESSION['name'] = $details['name'];
                    $_SESSION['mentor_id'] = $details['mentor_id'];
                } elseif ($user['role'] === 'Mentor') {
                    $_SESSION['mentor_id'] = $details['mentor_id'];
                    $_SESSION['name'] = $details['name'];
                }
            }
            
            $_SESSION['user_id'] = $user_id;
            $_SESSION['2fa_pending'] = false;
            unset($_SESSION['2fa_user_id']);
            
            // Log audit
            logAuditAction($user_id, "LOGIN_2FA_SUCCESS", "authentication", "Successful login with 2FA", "", "");
            
            // Redirect to appropriate dashboard
            $redirectURL = $user['role'] === 'Admin' ? 'Admin/index.php' : 
                          ($user['role'] === 'Mentor' ? 'Mentor/index.php' : 'Student/index.php');
            
            header("Location: " . $redirectURL);
            exit;
        } else {
            $message = "Invalid OTP. Please try again.";
            $messageType = "danger";
        }
    } else {
        $message = "Please enter the OTP.";
        $messageType = "warning";
    }
}

// Handle resend OTP
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resend_otp'])) {
    // Get user email
    $userSQL = "SELECT email FROM `users` WHERE `id` = ?";
    $stmt = mysqli_prepare($conn, $userSQL);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $userResult = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($userResult);
    
    if ($user) {
        $otp = createOTPEntry($user_id);
        // Send OTP email
        if (sendOTPEmail($user['email'], $otp)) {
            $message = "OTP has been sent to your email.";
            $messageType = "success";
        } else {
            $message = "Error sending OTP. Please try again.";
            $messageType = "danger";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - Student Mentoring System</title>
    <link rel="stylesheet" href="assets/compiled/css/app.css">
    <link rel="stylesheet" href="assets/compiled/css/app-dark.css">
    <link rel="stylesheet" href="assets/compiled/css/iconly.css">
</head>
<body>
    <script src="assets/static/js/initTheme.js"></script>
    <div id="app">
        <div class="container-lg">
            <div class="row h-screen-fullpage">
                <div class="col-12 d-flex align-items-center justify-content-center">
                    <div class="auth-form w-400">
                        <div class="text-center mb-5">
                            <h1 class="mb-1">🔐 Two-Factor Authentication</h1>
                            <p class="text-muted">Enter the OTP sent to your email</p>
                        </div>

                        <?php if(!empty($message)): ?>
                        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                            <?php echo $message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="form-group mb-3">
                                <label for="otp" class="form-label">Enter OTP Code</label>
                                <input type="text" id="otp" name="otp" class="form-control form-control-lg" 
                                       placeholder="000000" maxlength="6" pattern="[0-9]{6}" required 
                                       autocomplete="off">
                                <small class="text-muted">6-digit code from your email</small>
                            </div>

                            <button type="submit" name="verify_otp" class="btn btn-primary btn-block btn-lg shadow-lg mb-3">
                                Verify OTP
                            </button>
                        </form>

                        <hr>

                        <form method="POST" class="text-center">
                            <p class="text-muted mb-3">Didn't receive the code?</p>
                            <button type="submit" name="resend_otp" class="btn btn-link">
                                Resend OTP
                            </button>
                        </form>

                        <div class="text-center mt-5">
                            <p class="text-muted">
                                <a href="index.php" class="font-bold">Back to Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
