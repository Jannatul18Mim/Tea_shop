
<?php
session_start();

include '../con_databse.php';

$id = $_GET['id'];
$conn->query("DELETE FROM products WHERE id = $id");

header("Location: products.php");
?>
