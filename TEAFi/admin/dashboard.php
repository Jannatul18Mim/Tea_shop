<?php 
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

require '../con_databse.php';

// Get dynamic data
$users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
$orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders"))['total'];
$delivered = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='Delivered'"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <div class="dashboard">
        <h1>Welcome to Admin Panel</h1>

        <!-- Navigation -->
        <nav>
            <ul>
                <li><a href="products.php">Manage Products</a></li>
                <li><a href="admin_orders.php">View Orders</a></li>
                <li><a href="users.php">View Users</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>

        <!-- Dashboard Summary -->
        <div class="summary">
            <h2>Summary</h2>
            <ul>
                <li><strong>Total Users:</strong> <?= $users ?></li>
                <li><strong>Total Products:</strong> <?= $products ?></li>
                <li><strong>Total Orders:</strong> <?= $orders ?></li>
                <li><strong>Delivered Orders:</strong> <?= $delivered ?></li>
            </ul>
        </div>
    </div>
</body>
</html>
