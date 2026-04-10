<?php
session_start();
require_once __DIR__ . '/../config/env.php';
include(BASE_PATH . 'includes/dbconn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $myuser = trim($_POST['username1']);
    $mypass = $_POST['password'];

    $stmt = $con->prepare("SELECT id, name, email, username, password FROM userinfo WHERE username = ?");
    $stmt->bind_param("s", $myuser);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($mypass, $row['password'])) {
            $_SESSION['id'] = $row['id'];
            $_SESSION['username1'] = $row['username'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $row['email'];
            
            $stmt->close();
            mysqli_close($con);
            header("Location: ../index.php");
            exit();
        } else {
            $_SESSION['toast_msg'] = "Invalid password!";
            $_SESSION['toast_type'] = "error";
            $stmt->close();
            mysqli_close($con);
            header("Location: ../index.php");
            exit();
        }
    } else {
        $_SESSION['toast_msg'] = "User not found!";
        $_SESSION['toast_type'] = "error";
        $stmt->close();
        mysqli_close($con);
        header("Location: ../index.php");
        exit();
    }
}
?>