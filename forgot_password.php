<?php

require 'session.php';
include 'connect.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';


if(isset($_SESSION['user_id']))
{
    redirectDashboard($_SESSION['role']);
}

$error = "";
$success = "";

$step = $_SESSION['reset_step'] ?? 'request';
$email = $_SESSION['reset_email'] ?? "";

if (isset($_GET['reset']))
{   
    unset($_SESSION['reset_step']);
    unset($_SESSION['reset_email']);
    unset($_SESSION['reset_otp']);

    header("Location: forgot_password.php");
    exit;
}

if(isset($_POST['send_otp']))
{
    $email = $_POST['email'];
    if($email == "")
    {
        $error = "Please enter your email.";
    }
    else
    {

        $query = "SELECT id, full_name, is_active FROM users WHERE email = ?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if(!$user)
        {
            $error = "No account found with this email.";
        }
        elseif($user['is_active'] != 1)
        {
            $error = "Your account is deactivated.";
        }
        else
        {
            $otp = rand(100000, 999999);
            $mail = new PHPMailer(true);
            
            try
            {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;

                $mail->Username = 'meetm5266@gmail.com';
                $mail->Password = 'dwkjsvbxpntbksxf';

                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port = 465;

                $mail->setFrom('meetm5266@gmail.com', 'NeuroVault');
                $mail->addAddress($email, $user['full_name']);

                $mail->isHTML(true);
                $mail->Subject = 'NeuroVault Password Reset OTP';

                $mail->Body = "<h2>NeuroVault Password Reset</h2> 
                <p>Hello {$user['full_name']},</p>
                <p>Your password reset OTP is:</p>
                <h1>$otp</h1>
                <p>This OTP is valid for 10 minutes.</p>
                <p>If you did not request this password reset, please ignore this email.</p>
                <br>
                <p>Regards,<br>NeuroVault</p>";

                $mail->AltBody = "Your NeuroVault password reset OTP is: $otp";
                $mail->send();

                $_SESSION['reset_step'] = 'verify';
                $_SESSION['reset_email'] = $email;
                $_SESSION['reset_otp'] = $otp;

                $step = "verify";

                logActivity($user['id'],"Password Reset Requested","OTP sent to registered email.");
                $success = "OTP sent successfully to your email.";
            }
            catch(Exception $e)
            {
                $error = "Unable to send OTP: " . $mail->ErrorInfo;
            }
        }
    }
}
if(isset($_POST['reset_password']))
{

    $enteredOtp = $_POST['otp'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    $savedOtp = $_SESSION['reset_otp'] ?? ''; 
    $email = $_SESSION['reset_email'];

    if($enteredOtp == "" || $newPassword == "" || $confirmPassword == "")
    {
        $error = "Please fill all fields.";
    }
    elseif($enteredOtp != $savedOtp)
    {
        $error = "Invalid OTP.";
    }
    elseif(strlen($newPassword) < 8)
    {
        $error = "Password must be at least 8 characters.";
    }
    elseif($newPassword != $confirmPassword)
    {
        $error = "Passwords do not match.";
    }
    else
    {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $query = "UPDATE users SET password_hash = ? WHERE email = ?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "ss", $passwordHash, $email);

        if(mysqli_stmt_execute($stmt))
        {
            $result = mysqli_query($con,"SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($con, $email) . "'");
            $user = mysqli_fetch_assoc($result);

            if($user)
            {
                logActivity($user['id'],"Password Reset Completed","Password successfully changed.");
            }

            unset($_SESSION['reset_step']);
            unset($_SESSION['reset_email']);
            unset($_SESSION['reset_otp']);

            header("Location: login.php?reset=success");
            exit();
        }
        else
        {
            $error = "Unable to update password.";
        }
    }
    $step = "verify";
}
?>

<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NeuroVault - Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="forgot_style.css">
</head>
<body>

    <div class="sidebar-logo"  style="display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Neuro<span>Vault</span></span>
            </div>

<div class="forgot-container">
    <div class="forgot-box">
        <div class="text-center mb-4">
            <div class="forgot-icon">
                <i class="fa-solid fa-lock"></i>
            </div>

            <h4 class="fw-bold mb-1">Forgot Password</h4>
            <?php if ($step == 'request'): ?>
                <p class="text-muted small mb-0">Enter Your Registered Email</p>
            <?php else: ?>

                <p class="text-muted small mb-0">Enter the OTP and your new password.</p>
            <?php endif; ?>
        </div>


        <?php if ($error != ""): ?>
            <div class="alert alert-danger py-2 small">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>


        <?php if ($success != ""): ?>
            <div class="alert alert-success py-2 small">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>


        <?php if ($step == 'request'): ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter Registered Email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <button type="submit" name="send_otp" class="btn btn-primary w-100">Send OTP
                </button>
            </form>
        <?php else: ?>

            <div class="alert alert-info py-2 small">OTP sent to:
                <strong><?php echo htmlspecialchars($email); ?></strong>
            </div>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">OTP
                    </label>
                    <input type="text" name="otp" class="form-control" placeholder="Enter 6-digit OTP" maxlength="6" pattern="[0-9]{6}" required>
                </div>


                <div class="mb-3">
                    <label class="form-label">New Password
                    </label>
                    <input type="password" name="new_password" class="form-control" placeholder="Minimum 8 characters" minlength="6" required>
                </div>


                <div class="mb-3">
                    <label class="form-label">Confirm Password
                    </label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Enter password again" minlength="8" required>
                </div>

                <button type="submit" name="reset_password" class="btn btn-primary w-100">Reset Password</button>
            </form>

            <div class="text-center mt-3">
            <a href="forgot_password.php?reset=1" class="text-decoration-none small">Change Email</a>
        </div>
        <?php endif; ?>

        <div class="text-center mt-4 pt-3 border-top">
            <a href="login.php" class="text-decoration-none text-muted small">
                <i class="fa-solid fa-arrow-left me-1"></i>Back to Login
            </a>
        </div>
    </div>
</div>
</body>
</html>