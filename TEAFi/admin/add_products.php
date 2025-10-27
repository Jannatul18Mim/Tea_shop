
<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../admin_login.php");
    exit();
}
include '../con_databse.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $conn->query("INSERT INTO products (name, description, price, image) VALUES ('$name', '$description', '$price', '$image')");
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="product.css">
</head>
<body>
<h2>Add Product</h2>
<form method="POST">
    <label>Name: <input type="text" name="name" required></label><br>
    <label>Description: <input type="text" name="description" required></label><br>
    <label>Price: <input type="number" name="price" step="0.01" required></label><br>
    <label>Image: <input type="text" name="image" placeholder="e.g., GreenTea.jpg" required></label><br>
    <input type="submit" value="Add Product">
</form>
</body>
</html>
