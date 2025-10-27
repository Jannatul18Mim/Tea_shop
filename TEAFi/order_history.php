<?php
session_start();
include 'con_databse.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch orders from database
$sql = "SELECT * FROM `orders` WHERE id = ? ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order History</title>
    <link rel="stylesheet" href="order_history.css">
</head>
<body>
    <div class="container">
        <h1>Your Order History</h1>
        
        <?php
if ($result->num_rows > 0) {
    echo '<table>
            <tr>
                <th>Order ID</th>
                <th>Items</th>
                <th>Total Price</th>
                <th>Date</th>
            </tr>';
    while ($row = $result->fetch_assoc()) {
        echo '<tr>
                <td>' . htmlspecialchars($row['id']) . '</td>
                <td>' . nl2br(htmlspecialchars($row['item'])) . '</td>
                <td>$' . htmlspecialchars($row['price']) . '</td>
                <td>' . htmlspecialchars($row['order_date']) . '</td>
              </tr>';
    }
    echo '</table>';
} else {
    echo '<p>You have not placed any orders yet.</p>';
}
?>

    </div>
</body>
</html>
