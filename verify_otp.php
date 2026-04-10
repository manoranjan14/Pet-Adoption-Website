<?php
session_start();
include('includes/dbconn.php');

if (!isset($_SESSION['pending_reg'])) {
    header("Location: index.php");
    exit();
}

$error = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // combine the 6 OTP inputs into a single string
    $user_otp = implode('', $_POST['otp_input']);
    
    if ($user_otp == $_SESSION['pending_reg']['otp']) {
        // Correct OTP -> Save to Database
        $name = $_SESSION['pending_reg']['name'];
        $email = $_SESSION['pending_reg']['email'];
        $username = $_SESSION['pending_reg']['username'];
        $pass = $_SESSION['pending_reg']['password'];
        $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
        
        $insert_stmt = $con->prepare("INSERT INTO `userinfo` (name, username, email, password) VALUES (?, ?, ?, ?)");
        $insert_stmt->bind_param("ssss", $name, $username, $email, $hashed_pass);
        
        if ($insert_stmt->execute()) {
            // Auto-login the new user
            $_SESSION['id'] = $insert_stmt->insert_id;
            $_SESSION['username1'] = $username;
            $_SESSION['name'] = $name;
            
            $_SESSION['toast_msg'] = "Email verified! Welcome to Pet Adoption, $name!";
            $_SESSION['toast_type'] = "success";
            // Clean up session
            unset($_SESSION['pending_reg']);
            header("Location: index.php");
            exit();
        } else {
            $error = "System error during finalization.";
        }
    } else {
        $error = "Invalid or incorrect OTP. Please try again.";
    }
}
?>
<?php include('includes/header.php'); ?>

<section class="hero" style="min-height: 20vh; padding: 2rem 1rem;">
    <h1>Verify <span>Account</span></h1>
    <p>Please check your email for the 6-digit confirmation code.</p>
</section>

<div class="container" style="max-width: 600px; margin-top: 2rem; margin-bottom: 4rem;">
    <div class="card" style="padding: 2.5rem; text-align: center;">
        <h2 style="color: var(--dark);"><i class="fa fa-envelope-open" style="color:var(--primary);"></i> Check Your Inbox</h2>
        <p style="margin-bottom: 1.5rem; color: #666;">We sent a code to <strong><?php echo htmlspecialchars($_SESSION['pending_reg']['email']); ?></strong></p>
        
        <?php if($error): ?>
            <div style="background: rgba(255,107,107,0.1); color: var(--primary); padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-weight:bold;">
                <i class="fa fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="otp-inputs">
                <input type="text" name="otp_input[]" maxlength="1" required autocomplete="off" autofocus oninput="this.nextElementSibling ? this.nextElementSibling.focus() : this.blur()">
                <input type="text" name="otp_input[]" maxlength="1" required autocomplete="off" oninput="this.nextElementSibling ? this.nextElementSibling.focus() : this.blur()">
                <input type="text" name="otp_input[]" maxlength="1" required autocomplete="off" oninput="this.nextElementSibling ? this.nextElementSibling.focus() : this.blur()">
                <input type="text" name="otp_input[]" maxlength="1" required autocomplete="off" oninput="this.nextElementSibling ? this.nextElementSibling.focus() : this.blur()">
                <input type="text" name="otp_input[]" maxlength="1" required autocomplete="off" oninput="this.nextElementSibling ? this.nextElementSibling.focus() : this.blur()">
                <input type="text" name="otp_input[]" maxlength="1" required autocomplete="off">
            </div>
            <button type="submit" class="btn btn-secondary w-100" style="margin-top: 1rem;"><i class="fa fa-check-circle"></i> Verify Code</button>
            <br><br>
            <a href="index.php" style="font-size: 0.9rem; color: #999;">Cancel Registration</a>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>
