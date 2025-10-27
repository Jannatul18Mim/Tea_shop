
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require 'con_databse.php';

echo "<!-- Debug: Starting blog_show.php -->";

$stmt = $conn->prepare("SELECT content, published_date FROM blog_posts ORDER BY published_date DESC");
if (!$stmt) {
    echo "<p>Error preparing query: " . $conn->error . "</p>";
    exit();
}

$stmt->execute();
$result = $stmt->get_result();

echo "<!-- Debug: Found " . $result->num_rows . " rows -->";

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $content = htmlspecialchars($row['content']);
        $date = $row['published_date'];
        echo "<div class='blog-post'>";
        echo "<h2>📝 User-Submitted Post</h2>";
        echo "<p>Published: $date</p>";
        echo "<p>$content</p>";
        echo "</div>";
    }
} else {
    echo "<div class='blog-post'>";
    echo "<p>No user-submitted posts found.</p>";
    echo "</div>";
}

$stmt->close();
$conn->close();
?>
