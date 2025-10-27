<?php
require 'con_databse.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $review = trim($_POST['review']);
    $stars = isset($_POST['stars']) ? (int)$_POST['stars'] : 0;
    $date = date('Y-m-d H:i:s'); // Store date and time (e.g., 2025-06-13 13:13:00)

    // Validate inputs
    if (empty($name) || empty($review) || $stars < 1 || $stars > 5) {
        echo "Error: All fields are required, and stars must be between 1 and 5.";
        exit();
    }

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO reviews (name, review_text, stars, review_date) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        echo "Error preparing query: " . $conn->error;
        exit();
    }

    $stmt->bind_param("ssis", $name, $review, $stars, $date);

    // Execute and handle result
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header("Location: review.php");
        exit();
    } else {
        echo "Error executing query: " . $stmt->error;
        $stmt->close();
        $conn->close();
        exit();
    }
}

$conn->close();
?>