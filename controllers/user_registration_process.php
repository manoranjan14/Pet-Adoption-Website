<?php
session_start();
require_once __DIR__ . '/../config/env.php';
include(BASE_PATH . 'includes/dbconn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $pass = $_POST['password'];

    $stmt = $con->prepare("SELECT id FROM `userinfo` WHERE email = ? OR username = ?");
    $stmt->bind_param("ss", $email, $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->close();
        $_SESSION['toast_msg'] = "Username or Email already registered!";
        $_SESSION['toast_type'] = "error";
        header("Location: ../index.php");
        exit();
    } else {
        $stmt->close();
        $otp = rand(100000, 999999);
        
        $_SESSION['pending_reg'] = [
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => $pass,
            'otp' => $otp
        ];

        require_once BASE_PATH . 'includes/PHPMailer/Exception.php';
        require_once BASE_PATH . 'includes/PHPMailer/PHPMailer.php';
        require_once BASE_PATH . 'includes/PHPMailer/SMTP.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = env('SMTP_HOST', 'smtp.gmail.com');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('SMTP_USER');
            $mail->Password   = env('SMTP_PASS');
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS; 
            $mail->Port       = intval(env('SMTP_PORT', 587));

            $mail->setFrom($mail->Username, env('SMTP_FROM_NAME', 'Pet Adoption'));
            $mail->addAddress($email, $name);

            $mail->isHTML(true);
            $mail->Subject = 'Your Account Verification Code';
            $mail->Body    = '<h2>Welcome!</h2><p>Your Pet Adoption registration OTP code is: <b style="font-size:24px; color:#FF6B6B;">' . $otp . '</b></p><p>Please enter this code on the verification screen to activate your account.</p>';
            $mail->AltBody = 'Your Pet Adoption registration OTP code is: ' . $otp;

            $mail->send();
            
            $_SESSION['toast_msg'] = "Verification code sent to $email!";
            $_SESSION['toast_type'] = "success";
            header("Location: ../verify_otp.php");
            exit();

        } catch (Exception $e) {
            $_SESSION['toast_msg'] = "Error sending verify email: {$mail->ErrorInfo}";
            $_SESSION['toast_type'] = "error";
            header("Location: ../index.php");
            exit();
        }
    }
}
?>
