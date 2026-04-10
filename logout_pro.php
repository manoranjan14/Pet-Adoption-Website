<?php
    include('includes/dbconn.php');
	session_start();
	unset($_SESSION['id']);
	unset($_SESSION['username']);
	unset($_SESSION['password']);
	unset($_SESSION['username1']);
		
	header('location:index.php');
?>