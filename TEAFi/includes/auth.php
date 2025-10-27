<?php
session_start();
include '../con_databse.php';

// Dummy admin credentials
$admin_username = "admin";
$admin_password = "admin123";

if ($_POST['username'] === $admin_username && $_POST['password'] === $admin_password) {
    $_SESSION['admin_id'] = 1;
    header("Location: ../admin/dashboard.php");
    exit();
} else {
    header("Location: ../admin/admin_login.php?error=1");
    exit();
}
?>
