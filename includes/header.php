<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Adoption Website</title>
    
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main Custom CSS -->
    <link href="css/main.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="logo">
            <i class="fa-solid fa-paw"></i> Pet Adoption
        </a>
        <ul class="nav-links">
            <li><a href="index.php"><i class="fa fa-home"></i> Home</a></li>
            <li><a href="about-us.php">About Us</a></li>
            <li><a href="available1.php">Available Pets</a></li>
            <li><a href="contacts.php">Contacts</a></li>
            <?php if (!isset($_SESSION['username1']) && !isset($_SESSION['username'])) { ?>
                <li><a href="#" onclick="openModal('userlogin')"><i class="fa fa-user"></i> Login / Register</a></li>
                <li><a href="#" onclick="openModal('loginModal')"><i class="fa fa-lock"></i> Admin</a></li>
            <?php } else { ?>
                <li><a href="logout_process.php" class="btn btn-logout"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
            <?php } ?>
        </ul>
    </nav>
