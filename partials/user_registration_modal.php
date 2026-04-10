<!-- User Registration Modal -->
<div class="modal-overlay" id="registermodal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('registermodal')">&times;</span>
        <h2 style="text-align: center; color: var(--primary); margin-bottom: 1.5rem;"><i class="fa fa-user-plus"></i> Register</h2>
        <form method="POST" action="controllers/user_registration_process.php" onsubmit="return validatePassword()">
            <div class="form-group">
                <label for="reg-name">Full Name</label>
                <input type="text" class="form-control" id="reg-name" name="name" placeholder="Enter Full Name" required>
            </div>
            <div class="form-group">
                <label for="reg-email">Email Address</label>
                <input type="email" class="form-control" id="reg-email" name="email" placeholder="Enter Email" required>
            </div>
            <div class="form-group">
                <label for="reg-username">Username</label>
                <input type="text" class="form-control" id="reg-username" name="username" placeholder="Choose a Username" required>
            </div>
            <div class="form-group">
                <label for="reg-password">Password</label>
                <input type="password" class="form-control" id="reg-password" name="password" placeholder="Create Password" required>
            </div>
            <div class="form-group">
                <label for="reg-cpassword">Confirm Password</label>
                <input type="password" class="form-control" id="reg-cpassword" name="cpassword" placeholder="Confirm Password" required>
                <small id="password-error" style="color: red; display: none;">Passwords do not match!</small>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary w-100">Register</button>
            </div>
            <a href="google_oauth.php" class="btn btn-google w-100" style="margin-top:1rem; text-decoration:none;">
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" width="20" alt="Google"> 
                Sign up with Google
            </a>
        </form>
        <div style="text-align: center; margin-top: 1.5rem;">
            <p>Already have an account? <br>
                <a href="#" onclick="closeModal('registermodal'); openModal('userlogin');" style="font-weight: 600;">Login Here</a>
            </p>
        </div>
    </div>
</div>

<script>
function validatePassword() {
    var pass = document.getElementById("reg-password").value;
    var cpass = document.getElementById("reg-cpassword").value;
    if (pass !== cpass) {
        document.getElementById("password-error").style.display = "block";
        return false;
    }
    return true;
}
</script>