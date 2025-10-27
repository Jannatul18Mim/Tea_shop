

<?php
require 'con_databse.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    $date = date("Y-m-d");

  
    $stmt = $conn->prepare("INSERT INTO contacts (name, email, message, contact_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $message, $date);

    if ($stmt->execute()) {
        echo "<h2>Thank you for contacting us, $name!</h2>";
        echo "<p><a href='contact.html'>Back to Contact Page</a></p>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
