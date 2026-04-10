<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include('includes/dbconn.php');

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    $name = trim($_POST['cnpname']);
    $price = trim($_POST['price']);
    $des = trim($_POST['des']);
    $stat = $_POST['stat'];
    
    // Secure image upload handling
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
        $filename = $_FILES["image"]["name"];
        $filetype = $_FILES["image"]["type"];
        $filesize = $_FILES["image"]["size"];
        
        // Verify extension
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if(!array_key_exists(strtolower($ext), $allowed)) {
            $message = "Error: Please select a valid file format.";
        } else {
            // Generate unique name to prevent collision
            $new_filename = uniqid('pet_') . '.' . $ext;
            $location = "upload/" . $new_filename;
            
            // Create folder if it doesn't exist
            if (!file_exists('upload')) {
                mkdir('upload', 0777, true);
            }
            
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $location)) {
                $stmt = $con->prepare("INSERT INTO tblcnp (name, price, description, image, status) VALUES (?, ?, ?, ?, ?)");
                // Assuming price could be a string or decimal, let's treat it as string or pass double.
                // price logic usually string in original logic. So sssss.
                $stmt->bind_param("sssss", $name, $price, $des, $location, $stat);
                
                if ($stmt->execute()) {
                    $message = "Success: Pet added successfully!";
                } else {
                    $message = "Error: Could not save to database.";
                }
                $stmt->close();
            } else {
                $message = "Error: Failed to upload file.";
            }
        }
    } else {
        $message = "Error: Please upload an image.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN | Add Pet</title>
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
                <a href="#" onclick="toggleAdminMenu()" style="color:var(--primary); font-weight:bold;"><i class="fa fa-th"></i> Manage Pets <i class="fa fa-caret-down"></i></a>
                <ul id="admin-dropdown" style="display:none; position:absolute; top: 100%; left:0; background:white; padding:1rem; box-shadow:var(--shadow); list-style:none; border-radius:8px; min-width: 150px;">
                    <li style="margin-bottom:0.5rem;"><a href="addcnp.php" style="color:var(--primary);">Add Pet</a></li>
                    <li><a href="update_cnp.php">Update/Delete Pet</a></li>
                </ul>
            </li>
            <li><a href="index.php"><i class="fa fa-calendar"></i> Orders</a></li>
            <li><a href="adminacc.php"><i class="fa fa-user"></i> Admin Account</a></li>
            <li><a href="logout_process.php" class="btn btn-primary"><i class="fa fa-sign-out-alt"></i> Logout</a></li>                  
        </ul>
    </nav>

    <div class="container" style="min-height: 70vh; max-width: 800px;">
        <h2 style="margin-bottom: 2rem; color: var(--dark);"><i class="fa fa-plus-circle"></i> Add New Pet</h2>
        
        <?php if($message): ?>
            <div style="padding: 1rem; margin-bottom: 1rem; border-radius: 8px; background: <?php echo strpos($message, 'Success') !== false ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo strpos($message, 'Success') !== false ? '#155724' : '#721c24'; ?>;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="card" style="padding: 2.5rem;">
            <form action="" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Pet Name <span style="color:red;">*</span></label>
                    <input type="text" class="form-control" name="cnpname" required>
                </div>
                
                <div class="form-group">
                    <label>Adoption Amount/Fee (Rs) <span style="color:red;">*</span></label>
                    <input type="number" step="any" class="form-control" name="price" placeholder="0.00" required>
                </div>
                
                <div class="form-group">
                    <label>Description <span style="color:red;">*</span></label>
                    <textarea class="form-control" name="des" rows="4" required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Image <span style="color:red;">*</span></label>
                    <input type="file" class="form-control" name="image" required accept="image/*">
                </div>
                
                <div class="form-group">
                    <label>Status <span style="color:red;">*</span></label>
                    <select name="stat" class="form-control" required>
                        <option value="">Select Status</option>
                        <option value="Available">Available</option>
                    </select>
                </div>
                
                <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                    <button type="reset" class="btn btn-secondary w-100" style="background:#6c757d;">Clear Forms</button>
                    <button type="submit" name="save" class="btn btn-primary w-100">Save Pet</button>
                </div>
            </form>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>