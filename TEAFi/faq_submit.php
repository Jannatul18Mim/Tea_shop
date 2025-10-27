<?php
require 'con_databse.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $question = trim($_POST['question']);
    $date = date('Y-m-d');

    if (empty($question)) {
        echo "<p style='color:red; font-weight:bold;'>Error: Question cannot be empty.</p>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO faqs (question, submitted_date) VALUES (?, ?)");

    if ($stmt) {
        $stmt->bind_param("ss", $question, $date);

        if ($stmt->execute()) {
            echo "<p>Your question has been submitted successfully!</p>";
            echo '<a href="index.html"> Back To Home</a>';
        } else {
            echo "<p>Error: Could not submit your question. Please try again.</p>";
        }

        $stmt->close();
    } else {
        echo "<p>Database error: Unable to prepare statement.</p>";
    }

    $conn->close();
} else {
    echo "<p>Invalid request method.</p>";
}
?>
