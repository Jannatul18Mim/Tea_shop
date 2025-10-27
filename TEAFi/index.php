<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">    
<head> 
    <title>Tea Shop</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <header>
        <h1>Welcome to our Tea Shop</h1>
    </header>
    
    <nav>
        <a href="index.php" class="active" style="color:rgb(53, 225, 87);"><b>Home</b></a>
        <a href="buy.php">Buy</a>
        <a href="review.php">Review</a>       
        <a href="contact.html">Contact</a>
        <a href="order.php">Order</a>
        <a href="about.html">About</a>
        <a href="faq.html">FAQ</a>
        <a href="blog.php">Blog</a>
        <?php
        if (!isset($_SESSION['user_id'])) {
            echo '<a href="login.php">Login</a>';
            echo '<a href="register.php">Register</a>';
        } else {
            echo '<a href="logout.php">Logout</a>';
        }
        ?>
        <a href="order_history.php">Order History</a>
        <a href="cart.php" class="cart-icon" id="cart-icon" title="View Cart">🛒</a>
    </nav>
    <div class="container">
        <p style="font-size:30px;">Explore our different pages for more information.</p>
        <img src="images.jpg" alt="A cup of tea" width="100" height="60">
        <h2><i>Our Teas</i></h2>
        <ul>
            <li>Green Tea</li>
            <li>Lemon Tea</li>
            <li>Blueberry Flavored Tea</li>
            <li>Apple Flavored Tea</li>
            <li>Peace Tea</li>
            <li>Red VelVet Tea</li>
        </ul>
    </div>
    <footer>
        <p>© 2025 Tea Shop. All rights reserved.</p>
    </footer>

    <script>
        // Function to update cart item count
        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem("cart")) || [];
            const itemCount = cart.reduce((sum, item) => sum + item.quantity, 0);
            const cartIcon = document.getElementById("cart-icon");
            const countBadge = cartIcon.querySelector(".cart-count");
            
            console.log("Cart items:", cart); // Debug cart contents
            console.log("Item count:", itemCount); // Debug item count
            
            if (itemCount > 0) {
                if (!countBadge) {
                    const badge = document.createElement("span");
                    badge.className = "cart-count";
                    badge.textContent = itemCount;
                    cartIcon.appendChild(badge);
                } 
             countBadge.textContent = itemCount;
        } else {
            // Remove badge if count is 0 and badge exists
            if (countBadge) {
                countBadge.remove();
            }
        }
    }

    // Run the function when the page loads
    window.onload = updateCartCount;
</script>