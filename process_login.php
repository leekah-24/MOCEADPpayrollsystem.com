<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// NEW LOGIN CREDENTIALS
$correct_username = "Admin";
$correct_password = "m0c3Adp_26";

if ($username === $correct_username && $password === $correct_password) {
    $_SESSION['user'] = $username;
    header("Location: ../admin/dashboard.php");
    exit();
} else {
    echo "<script>alert('Invalid username or password!'); window.location='login.php';</script>";
}
