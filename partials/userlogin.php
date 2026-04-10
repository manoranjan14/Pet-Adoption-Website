<!-- User Login Modal -->
<div class="modal-overlay" id="userlogin">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('userlogin')">&times;</span>
        <h2 style="text-align: center; color: var(--primary); margin-bottom: 1.5rem;"><i class="fa fa-user"></i> User Login</h2>
        <form method="POST" action="controllers/userlogin_process.php">
            <div class="form-group">
                <label for="user-username">Username</label>
                <input type="text" class="form-control" id="user-username" name="username1" placeholder="Enter Username" required>
            </div>
            <div class="form-group">
                <label for="user-password">Password</label>
                <input type="password" class="form-control" id="user-password" name="password" placeholder="Enter Password" required>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </div>
            <a href="google_oauth.php" class="btn btn-google w-100" style="margin-top:1rem; text-decoration:none;">
                <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" width="20" alt="Google"> 
                Sign in with Google
            </a>
        </form>
        <div style="text-align: center; margin-top: 1.5rem;">
            <p>Don't have an account? <br>
                <a href="#" onclick="closeModal('userlogin'); openModal('registermodal');" style="font-weight: 600;">Register Here</a>
            </p>
        </div>
    </div>
</div>

<?php include('partials/user_registration_modal.php'); ?>