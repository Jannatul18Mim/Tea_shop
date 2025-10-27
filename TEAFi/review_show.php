<?php
require 'con_databse.php';

$stmt = $conn->prepare("SELECT name, review_text, stars, review_date FROM reviews ORDER BY review_date DESC");
if (!$stmt) {
    echo "<p>Error preparing query: " . $conn->error . "</p>";
    exit();
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $name = htmlspecialchars($row['name']);
        $content = htmlspecialchars($row['review_text']);
        $stars = (int)$row['stars'];
        $starDisplay = str_repeat("⭐", $stars); // Display stars as emojis
        // Format date-time for display (e.g., "June 13, 2025, 1:35 PM")
        $date = date('F j, Y, g:i A', strtotime($row['review_date']));

        echo "<div class='review-post'>";
        echo "<h3>🌟 Customer Review</h3>";
         echo "<p class='date'> $date</p>";
        echo "<p><strong>Name:</strong> $name</p>";
        
        echo "<p class='rating'><strong>Rating:</strong> $starDisplay</p>";
       
        echo "<p><b>Review:</b> $content</p>";
        echo "</div>";
    }
} else {
    echo "<div class='review-post'><p>No reviews yet.</p></div>";
}

$stmt->close();
$conn->close();
?>