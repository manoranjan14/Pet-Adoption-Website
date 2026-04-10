<!-- Admin Login Modal -->
<div class="modal-overlay" id="loginModal">
    <div class="modal-content">
        <span class="modal-close" onclick="closeModal('loginModal')">&times;</span>
        <h2 style="text-align: center; color: var(--dark); margin-bottom: 1.5rem;"><i class="fa fa-lock"></i> Admin Portal</h2>
        <form method="POST" action="controllers/adminlogin_process.php">
            <div class="form-group">
                <label for="admin-username">Admin Username</label>
                <input type="text" class="form-control" id="admin-username" name="username" placeholder="Enter Username" required>
            </div>
            <div class="form-group">
                <label for="admin-password">Password</label>
                <input type="password" class="form-control" id="admin-password" name="password" placeholder="Enter Password" required>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary w-100" style="background-color: var(--dark);">Login as Admin</button>
            </div>
        </form>
    </div>
</div>