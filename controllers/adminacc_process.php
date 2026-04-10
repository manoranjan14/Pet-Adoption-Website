<?php
session_start();
if (!isset($_SESSION['proprietor_id'])) {
    exit("Unauthorized");
}
require_once __DIR__ . '/../config/env.php';
include(BASE_PATH . 'includes/dbconn.php');

if(isset($_POST['update'])){
    $id = $_SESSION['proprietor_id'];

    $name = trim($_POST['proprietor_name']);
    $phone = trim($_POST['phone']);
    $mail = trim($_POST['email']);
    $nusername = trim($_POST['nuname']);
    $npassword = $_POST['npword'];

    if (empty($nusername) || empty($npassword)) {
        $_SESSION['toast_msg'] = "Please fill all fields";
        $_SESSION['toast_type'] = "error";
        header('Location: ../adminacc.php');
        exit;
    }

    $hashed_pass = password_hash($npassword, PASSWORD_DEFAULT);

    $stmt = $con->prepare("UPDATE admininfo SET name=?, contact=?, email=?, username=?, password=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $phone, $mail, $nusername, $hashed_pass, $id);
    
    if ($stmt->execute()) {
        $_SESSION['username'] = $nusername;
        $_SESSION['proprietor_name'] = $name;
        
        $_SESSION['toast_msg'] = "Saved Successfully! Relogin recommended.";
        $_SESSION['toast_type'] = "success";
        header('Location: ../adminacc.php');
    } else {
        $_SESSION['toast_msg'] = "Update failed.";
        $_SESSION['toast_type'] = "error";
        header('Location: ../adminacc.php');
    }
    $stmt->close();
}
mysqli_close($con);
?>