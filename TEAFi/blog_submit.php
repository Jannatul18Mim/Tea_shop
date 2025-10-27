
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'con_databse.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $content = trim($_POST['upload']);
    $date = date('Y-m-d');

    if (empty($content)) {
        echo "Error: Blog content cannot be empty.";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO blog_posts (content, published_date) VALUES (?, ?)");
    if (!$stmt) {
        echo "Error preparing query: " . $conn->error;
        exit();
    }

    $stmt->bind_param("ss", $content, $date);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: blog_show.php");
        exit();
    } else {
        echo "Error executing query: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
