<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include('includes/dbconn.php');

$id = $_SESSION['proprietor_id'];
$stmt = $con->prepare("SELECT * FROM admininfo WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $name = $row['name'];
    $email = $row['email'];
    $phone = $row['contact'];
    $username = $row['username'];
}
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN | Account Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="css/main.css" rel="stylesheet">
    <script>
    function toggleAdminMenu() {
        const menu = document.getElementById('admin-dropdown');
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }
    </script>
</head>
<body>
    <nav class="navbar text-center">
        <a href="index.php" class="logo">
            <i class="fa fa-paw"></i> Admin Dashboard
        </a>
        <ul class="nav-links" style="align-items:center;">
            <li style="position:relative;">
                <a href="#" onclick="toggleAdminMenu()"><i class="fa fa-th"></i> Manage Pets <i class="fa fa-caret-down"></i></a>
                <ul id="admin-dropdown" style="display:none; position:absolute; top: 100%; left:0; background:white; padding:1rem; box-shadow:var(--shadow); list-style:none; border-radius:8px; min-width: 150px;">
                    <li style="margin-bottom:0.5rem;"><a href="addcnp.php">Add Pet</a></li>
                    <li><a href="update_cnp.php">Update/Delete Pet</a></li>
                </ul>
            </li>
            <li><a href="index.php"><i class="fa fa-calendar"></i> Orders</a></li>
            <li><a href="adminacc.php" style="color:var(--primary); font-weight:bold;"><i class="fa fa-user"></i> Admin Account</a></li>
            <li><a href="logout_process.php" class="btn btn-primary"><i class="fa fa-sign-out-alt"></i> Logout</a></li>                  
        </ul>
    </nav>

    <div class="container" style="min-height: 70vh; max-width: 800px;">
        <h2 style="margin-bottom: 2rem; color: var(--dark); text-align: center;"><i class="fa fa-user-cog"></i> Account Settings</h2>

        <div class="card" style="padding: 2.5rem;">
            <div style="text-align: center; margin-bottom: 2rem;">
                <img src="images/2.jpg" alt="Admin" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; margin-bottom: 1rem; border: 4px solid var(--primary);">
                <h3><?php echo htmlspecialchars($name); ?></h3>
                <p style="color: #666;"><?php echo htmlspecialchars($email); ?></p>
            </div>
            
            <form id="adminacc" method="POST" action="controllers/adminacc_process.php">
                <div class="grid" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Admin Name</label>
                        <input type="text" class="form-control" name="proprietor_name" value="<?php echo htmlspecialchars($name); ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Phone</label>
                        <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Email Address</label>
                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Username</label>
                        <input type="text" class="form-control" name="nuname" value="<?php echo htmlspecialchars($username); ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>New Password <span style="color:red">*</span></label>
                    <input type="password" class="form-control" name="npword" placeholder="Enter new or current password to confirm" required>
                </div>
                
                <div style="margin-top: 2rem; text-align: center;">
                    <button type="submit" name="update" class="btn btn-primary w-100">Save Changes</button>
                    <p style="margin-top: 1rem; color: #999; font-size: 0.9rem;">Note: You may be asked to log in again after updating your password.</p>
                </div>
            </form>  
        </div>
    </div>

    <?php include('includes/footer.php'); ?>