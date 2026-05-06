<?php
require('includes/conn.php');
require('includes/helpers.php');

if (isset($_POST['email'])) {
    session_start();
    
    $username = mysqli_escape_string($conn, $_POST['email']);
    $password = mysqli_escape_string($conn, $_POST['password']);

    $fetchDataSql = "SELECT * FROM users WHERE email= '$username' ";
    $fdresult = mysqli_query($conn, $fetchDataSql);
    $row = mysqli_fetch_array($fdresult);
    if ($row == null) {
        $_SESSION['msg'] = '<div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>Warning!</strong> Invalid Credentials.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>';
        header('location: index.php');
        exit;
    } else {
        if (password_verify($password, $row['password'])) {
            // Check if 2FA table exists and if 2FA is enabled for user
            $twoFASettings = null;
            $tableExistsQuery = "SELECT 1 FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA='smsdb' AND TABLE_NAME='user_settings'";
            $tableCheckResult = mysqli_query($conn, $tableExistsQuery);
            
            if (mysqli_num_rows($tableCheckResult) > 0) {
                // Table exists, check 2FA setting
                $twoFASQL = "SELECT `two_factor_enabled` FROM `user_settings` WHERE `user_id` = ?";
                $stmt = mysqli_prepare($conn, $twoFASQL);
                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "i", $row['id']);
                    mysqli_stmt_execute($stmt);
                    $twoFAResult = mysqli_stmt_get_result($stmt);
                    $twoFASettings = mysqli_fetch_assoc($twoFAResult);
                }
            }
            
            // If 2FA enabled, send OTP and redirect
            if ($twoFASettings && $twoFASettings['two_factor_enabled']) {
                if (function_exists('logAuditAction')) {
                    logAuditAction($row['id'], "LOGIN_2FA_INITIATED", "authentication", "2FA login initiated", "", "");
                }
                
                // Create OTP entry
                if (function_exists('createOTPEntry') && function_exists('sendOTPEmail')) {
                    $otp = createOTPEntry($row['id']);
                    sendOTPEmail($row['email'], $otp);
                    
                    // Set session for 2FA verification
                    $_SESSION['2fa_user_id'] = $row['id'];
                    $_SESSION['2fa_pending'] = true;
                    
                    header('location: verify_otp.php');
                    exit;
                }
            }
            
            // Normal login flow (2FA not enabled)
            $_SESSION['role'] = $row['role'];
            if ($row['role'] == 'Admin') {
                $_SESSION['logged'] = true;
                $_SESSION['email'] = $row['email'];
                $_SESSION['id'] = $row['id'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['user_id'] = $row['id'];
                
                if (function_exists('logAuditAction')) {
                    logAuditAction($row['id'], "LOGIN_SUCCESS", "authentication", "Admin login successful", "", "");
                }
                header('location: Admin/index.php');
                exit;
            } elseif ($row['role'] == 'Mentor') {
                $_SESSION['logged'] = true;
                $fetchDataSql = "SELECT * FROM mentor where user_id =".$row['id'];
                $fdresult = mysqli_query($conn, $fetchDataSql);
                $menntorrow = mysqli_fetch_array($fdresult);
                $_SESSION['role'] = $row['role'];
                $_SESSION['mentor_id'] = $menntorrow['mentor_id'];
                $_SESSION['name'] = $menntorrow['name'];
                $_SESSION['email'] = $menntorrow['email'];
                $_SESSION['mobile'] = $menntorrow['mobile'];
                $_SESSION['dob'] = $menntorrow['dob'];
                $_SESSION['gender'] = $menntorrow['gender'];
                $_SESSION['department'] = $menntorrow['department'];
                $_SESSION['photo'] = $menntorrow['photo'];
                $_SESSION['user_id'] = $menntorrow['user_id'];
                
                if (function_exists('logAuditAction')) {
                    logAuditAction($row['id'], "LOGIN_SUCCESS", "authentication", "Mentor login successful", "", "");
                }
                header('location: Mentor/index.php');
                exit;
            } elseif($row['role'] == 'Student') {
                $_SESSION['role'] = $row['role'];
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['logged'] = true;
                $sfetchDataSql = "SELECT * FROM student where user_id =".$row['id'];
                $sfdresult = mysqli_query($conn, $sfetchDataSql);
                $studenttorrow = mysqli_fetch_array($sfdresult);
                $_SESSION['student_id'] = $studenttorrow['student_id'];
                $_SESSION['name'] = $studenttorrow['name'];
                $_SESSION['email'] = $studenttorrow['email'];
                $_SESSION['mobile'] = $studenttorrow['mobile'];
                $_SESSION['dob'] = $studenttorrow['dob'];
                $_SESSION['gender'] = $studenttorrow['gender'];
                $_SESSION['department'] = $studenttorrow['department'];
                $_SESSION['photo'] = $studenttorrow['photo'];
                
                if (function_exists('logAuditAction')) {
                    logAuditAction($row['id'], "LOGIN_SUCCESS", "authentication", "Student login successful", "", "");
                }
                header('location: Student/index.php');
                exit;
            }else{
                $_SESSION['msg'] = '<div class="alert alert-warning alert-dismissible fade show" role="alert">
            <strong>Warning!</strong> Invalid Credentials.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
                header('location: index.php');
                exit;
            }

        } else {
            if (function_exists('logAuditAction')) {
                logAuditAction($row['id'], "LOGIN_FAILED", "authentication", "Invalid password attempt", "", "");
            }
            $_SESSION['msg'] = '<div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>Warning!</strong> Invalid Credentials.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>';
            header('location: index.php');
            exit;
        }
    }
}