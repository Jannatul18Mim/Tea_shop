
<?php
session_start();

// Debugging: Log session status and contents
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() !== PHP_SESSION_ACTIVE) {
    echo "Error: Session is not active.<br>";
    exit;
}

error_log("Session ID: " . session_id());
error_log("Session Contents: " . print_r($_SESSION, true));

// Check if user is logged in (require user_id, warn about missing name/email)
if (!isset($_SESSION['user_id'])) {
echo "<p style='font-size: 30px; font-weight: bold;'>You must be logged in to place an order.</p>";
    echo "<p style='font-size: 30px; font-weight: bold;'><a href='login.php'>Go to Login</a></p>";
        echo "<p style='font-size: 20px; font-weight: bold;'><a href='index.php'>Back To Home</a></p>";

    exit;
}

$user_id = $_SESSION['user_id'];
$name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'User_' . $user_id;
$email = isset($_SESSION['email']) ? $_SESSION['email'] : 'user' . $user_id . '@example.com';
if (!isset($_SESSION['user_name']) || !isset($_SESSION['email'])) {
    error_log("Warning: user_name or email not set for user_id $user_id");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tea Shop - Place Order</title>
    <link rel="stylesheet" href="order.css">
</head>
<body>
    <header>
        <h1>Place Your Order</h1>
    </header>

    <div class="container">
        <div class="form">
            <form id="orderForm" action="order_process.php" method="POST" novalidate>
                <div class="form-group">
                    <label for="user_id">User ID</label>
                    <input type="text" id="user_id" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" placeholder="Enter your address" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>Cart Items</label>
                    <div id="cart_items_display"></div>
                    <input type="hidden" id="cart_items" name="cart_items">
                </div>
                <div class="form-group">
                    <label for="payment_method">Payment Method</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="" disabled selected>Select Payment Method</option>
                        <option value="Bkash">Bkash</option>
                        <option value="Nagad">Nagad</option>
                        <option value="Rocket">Rocket</option>
                        <option value="Credit Card">Credit Card</option>
                        <option value="Cash">Cash on Delivery</option>
                    </select>
                </div>
                <div class="form-group" id="mobile_payment_details" style="display: none;">
                    <label id="mobile_label"></label>
                    <input type="text" id="mobile_number" name="mobile_number" placeholder="Enter your mobile number">
                    <label for="transaction_id">Transaction ID</label>
                    <input type="text" id="transaction_id" name="transaction_id" placeholder="Enter transaction ID">
                </div>
                <button type="submit">Place Order</button>
            </form>
        </div>
    </div>

    <footer>
        <a href="index.php" class="back-link">Back to Home</a>
    </footer>

    <script>
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const cartItemsDisplay = document.getElementById('cart_items_display');
        const cartItemsInput = document.getElementById('cart_items');
        const paymentSelect = document.getElementById('payment_method');
        const mobileDetails = document.getElementById('mobile_payment_details');
        const mobileLabel = document.getElementById('mobile_label');
        const mobileInput = document.getElementById('mobile_number');
        const transactionInput = document.getElementById('transaction_id');
        const form = document.getElementById('orderForm');

        function displayCartItems() {
            if (cart.length === 0) {
                cartItemsDisplay.innerHTML = '<p>No items in cart.</p>';
                cartItemsInput.value = '';
                return;
            }

            let html = '<ul>';
            let total = 0;
            cart.forEach(item => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                html += `<li>${item.name} — $${item.price} × ${item.quantity} = $${subtotal.toFixed(2)}</li>`;
            });
            html += `</ul><p><strong>Total: $${total.toFixed(2)}</strong></p>`;
            cartItemsDisplay.innerHTML = html;
            cartItemsInput.value = JSON.stringify(cart);
        }

        paymentSelect.addEventListener('change', function () {
            const value = this.value;
            if (['Bkash', 'Nagad', 'Rocket'].includes(value)) {
                mobileDetails.style.display = 'block';
                mobileLabel.textContent = `${value} Mobile Number:`;
                mobileInput.required = true;
                transactionInput.required = true;
            } else {
                mobileDetails.style.display = 'none';
                mobileInput.required = false;
                transactionInput.required = false;
            }
        });

        form.addEventListener('submit', function (event) {
            if (cart.length === 0) {
                alert('Your cart is empty. Please add items before placing an order.');
                event.preventDefault();
                return;
            }

            if (['Bkash', 'Nagad', 'Rocket'].includes(paymentSelect.value)) {
                if (mobileInput.value.trim() === '' || transaction_id.value.trim() === '') {
                    alert('Please enter your mobile number and transaction ID for ' + paymentSelect.value);
                    event.preventDefault();
                }
            }
        });

        window.onload = displayCartItems;
    </script>
</body>
</html>
