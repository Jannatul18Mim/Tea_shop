<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "Please log in to order. <a href='login.php'>Go to Login</a>";
    exit;
}

require 'con_databse.php'; // Ensure this file exists

if ($conn->connect_error) {
    echo "Database connection failed: " . $conn->connect_error;
    exit;
}

$user_id = $_SESSION['user_id'];
$name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User_' . $user_id;
$email = isset($_SESSION['email']) ? $_SESSION['email'] : 'user' . $user_id . '@example.com';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $payment_method = isset($_POST['payment_method']) ? trim($_POST['payment_method']) : '';
    $mobile_number = isset($_POST['mobile_number']) ? trim($_POST['mobile_number']) : '';
    $transaction_id = isset($_POST['transaction_id']) ? trim($_POST['transaction_id']) : '';
    $cart_items = isset($_POST['cart_items']) ? json_decode($_POST['cart_items'], true) : [];
    $order_date = date('Y-m-d H:i:s');
    $status = 'Pending';

    // Validation
    if (!$address || !$payment_method || empty($cart_items)) {
        echo "Error: Please fill in all required fields and ensure your cart is not empty.";
        exit;
    }

    if (in_array($payment_method, ['Bkash', 'Nagad', 'Rocket'])) {
        if (!$mobile_number || !$transaction_id) {
            echo "Error: Mobile number and transaction ID are required for $payment_method payments.";
            exit;
        }
    }

    // Calculate totals
    $total_quantity = array_sum(array_column($cart_items, 'quantity'));
    $total_price = array_sum(array_map(function($item) { return $item['price'] * $item['quantity']; }, $cart_items));
    $item_json = json_encode($cart_items); // Store all cart items as JSON

    // Prepare and execute a single insert
    $stmt = $conn->prepare("INSERT INTO orders (name, email, address, item, quantity, price, payment_method, order_date, mobile_number, transaction_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        echo "Error: Prepare failed: " . $conn->error;
        exit;
    }

    // Bind parameters: s (string), i (int), d (double)
    $stmt->bind_param("sssdissss", $name, $email, $address, $item_json, $total_quantity, $total_price, $payment_method, $order_date, $mobile_number, $transaction_id, $status);

    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();

        // Clear cart and show confirmation
        echo "<script>localStorage.removeItem('cart');</script>";
        echo "<h2>Order placed successfully!</h2>";
        echo "<p>Total Price: <strong>$$total_price</strong></p>";
        echo "<p><a href='order.php'>Back to Order</a></p>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>