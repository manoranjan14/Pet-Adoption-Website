<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
include('includes/dbconn.php');

$message = "";

// Handle Delete Operation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = intval($_POST['fdid']);
    $stmt = $con->prepare("DELETE FROM tblcnp WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Success: Pet deleted successfully.";
    } else {
        $message = "Error: Failed to delete pet.";
    }
    $stmt->close();
}

// Handle Update Operation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = intval($_POST['fdid']);
    $name = trim($_POST['name']);
    $des = trim($_POST['des']);
    $stat = $_POST['stat'];
    $price = trim($_POST['price']);

    // Check if new image was uploaded
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
        $filename = $_FILES["image"]["name"];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        if(!array_key_exists(strtolower($ext), $allowed)) {
            $message = "Error: Invalid image format.";
        } else {
            $new_filename = uniqid('pet_') . '.' . $ext;
            $location = "upload/" . $new_filename;
            move_uploaded_file($_FILES["image"]["tmp_name"], $location);
            
            $stmt = $con->prepare("UPDATE tblcnp SET name = ?, description = ?, status = ?, price = ?, image = ? WHERE id = ?");
            $stmt->bind_param("sssssi", $name, $des, $stat, $price, $location, $id);
            if ($stmt->execute()) {
                $message = "Success: Pet updated successfully!";
            } else {
                $message = "Error: Database update failed.";
            }
            $stmt->close();
        }
    } else {
        // Update without changing image
        $stmt = $con->prepare("UPDATE tblcnp SET name = ?, description = ?, status = ?, price = ? WHERE id = ?");
        $stmt->bind_param("ssssi", $name, $des, $stat, $price, $id);
        if ($stmt->execute()) {
            $message = "Success: Pet updated successfully!";
        } else {
            $message = "Error: Database update failed.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN | Manage Pets</title>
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
                    <li style="margin-bottom:0.5rem;"><a href="addcnp.php">Add Pet</a></li>
                    <li><a href="update_cnp.php" style="color:var(--primary);">Update/Delete Pet</a></li>
                </ul>
            </li>
            <li><a href="index.php"><i class="fa fa-calendar"></i> Orders</a></li>
            <li><a href="adminacc.php"><i class="fa fa-user"></i> Admin Account</a></li>
            <li><a href="logout_process.php" class="btn btn-primary"><i class="fa fa-sign-out-alt"></i> Logout</a></li>                  
        </ul>
    </nav>

    <div class="container" style="min-height: 70vh;">
        <h2 style="margin-bottom: 2rem; color: var(--dark);"><i class="fa fa-edit"></i> Manage Available Pets</h2>

        <?php if($message): ?>
            <div style="padding: 1rem; margin-bottom: 1rem; border-radius: 8px; background: <?php echo strpos($message, 'Success') !== false ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo strpos($message, 'Success') !== false ? '#155724' : '#721c24'; ?>;">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <div class="grid">
            <?php
            $sql = "SELECT * FROM tblcnp ORDER BY id DESC";
            $result = mysqli_query($con, $sql);
            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $id = $row['id'];
                    $name = $row['name'];
                    $price = $row['price'];
                    $des = $row['description'];
                    $stat = $row['status'];
                    $image = htmlspecialchars($row['image']);
            ?>
            <div class="card">
                <div class="card-img-wrapper" style="height: 200px;">
                    <img src="<?php echo $image; ?>" alt="<?php echo htmlspecialchars($name); ?>" onerror="this.src='images/logo.jpg'">
                </div>
                <div class="card-content" style="padding: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <h3 style="margin-bottom:0; font-size: 1.2rem;"><?php echo htmlspecialchars($name); ?></h3>
                        <span class="badge" style="background: <?php echo strtolower($stat) === 'available' ? 'rgba(2, 195, 154, 0.1)' : 'rgba(255, 126, 103, 0.1)'; ?>; color: <?php echo strtolower($stat) === 'available' ? 'var(--secondary)' : 'var(--primary)'; ?>;"><?php echo htmlspecialchars($stat); ?></span>
                    </div>
                    <p style="font-size: 0.9rem; color: #666; margin-bottom: 1rem; flex-grow: 1;">
                        <?php echo htmlspecialchars(substr($des, 0, 80)) . '...'; ?>
                    </p>
                    <p style="font-weight: 600; color: var(--dark); margin-bottom: 1rem;">Fees: Rs. <?php echo htmlspecialchars($price); ?></p>
                    
                    <div style="display: flex; gap: 0.5rem;">
                        <button onclick="openModal('updateModal<?php echo $id; ?>')" class="btn btn-secondary w-100" style="padding: 0.5rem;"><i class="fa fa-edit"></i> Edit</button>
                        <button onclick="openModal('deleteModal<?php echo $id; ?>')" class="btn" style="background: #dc3545; color: white; width: 100%; padding: 0.5rem;"><i class="fa fa-trash"></i> Drop</button>
                    </div>
                </div>
            </div>

            <!-- Update Modal -->
            <div class="modal-overlay" id="updateModal<?php echo $id; ?>">
                <div class="modal-content" style="max-width: 500px; text-align: left;">
                    <span class="modal-close" onclick="closeModal('updateModal<?php echo $id; ?>')">&times;</span>
                    <h2 style="color: var(--secondary); margin-bottom: 1.5rem;"><i class="fa fa-edit"></i> Update Pet Details</h2>
                    <form method="post" action="" enctype="multipart/form-data">
                        <input type="hidden" name="fdid" value="<?php echo $id; ?>">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="des" class="form-control" rows="3" required><?php echo htmlspecialchars($des); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label>Adoption Fee (Rs)</label>
                            <input type="number" step="any" name="price" class="form-control" value="<?php echo htmlspecialchars($price); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="stat" class="form-control" required>
                                <option value="Available" <?php if($stat == 'Available') echo 'selected'; ?>>Available</option>
                                <option value="Adopted" <?php if($stat != 'Available') echo 'selected'; ?>>Adopted</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Update Image (Optional)</label>
                            <div style="margin-bottom: 0.5rem;">
                                <img src="<?php echo $image; ?>" width="80" style="border-radius: 8px;">
                            </div>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>
                        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                            <button type="submit" name="update" class="btn btn-secondary w-100">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Delete Modal -->
            <div class="modal-overlay" id="deleteModal<?php echo $id; ?>">
                <div class="modal-content text-center">
                    <span class="modal-close" onclick="closeModal('deleteModal<?php echo $id; ?>')">&times;</span>
                    <h2 style="color: #dc3545; margin-bottom: 1.5rem;"><i class="fa fa-exclamation-triangle"></i> Confirm Deletion</h2>
                    <p style="margin-bottom: 2rem;">Are you sure you want to permanently remove <strong><?php echo htmlspecialchars($name); ?></strong> from the adoption lists?</p>
                    <form method="post" action="">
                        <input type="hidden" name="fdid" value="<?php echo $id; ?>">
                        <div style="display: flex; gap: 1rem;">
                            <button type="button" class="btn btn-secondary w-100" style="background:#6c757d;" onclick="closeModal('deleteModal<?php echo $id; ?>')">Cancel</button>
                            <button type="submit" name="delete" class="btn w-100" style="background: #dc3545; color: white;">Yes, Delete!</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <?php 
                }
            } else {
                echo "<p style='grid-column: 1 / -1; text-align:center;'>No inventory found.</p>";
            }
            ?>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>