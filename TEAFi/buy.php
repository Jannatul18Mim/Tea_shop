
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Tea Shop</title>
    <link rel="stylesheet" href="buy.css">
</head>
<body>
    <header>
        <h1>Buy Tea</h1>
        <p>Select your favorite tea and place an order.</p>
        <a href="cart.php" class="cart-link">View Cart</a>
    </header>
    <div>
 <input type="text" id="searchInput" placeholder="Search for a tea...">
 </div>
    <div class="tea-container">

        <!-- Search Form -->

        <?php
        require 'con_databse.php';

        $sql = "SELECT * FROM products";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '<div class="tea-item">';
                echo '<img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['name']) . '" width="100" height="100">';
                echo '<h4>' . htmlspecialchars($row['name']) . '</h4>';
                echo '<p>' . htmlspecialchars($row['description']) . '</p>';
                echo '<p class="price">$' . htmlspecialchars($row['price']) . '</p>';
                echo '<button onclick="addToCart(\'' . addslashes($row['name']) . '\', ' . $row['price'] . ')">Add to Cart</button>';
                echo '</div>';
            }
        } else {
            echo '<p>No tea products available.</p>';
        }

        $conn->close();
        ?>
    </div>

    <footer>
        <a href="index.php" class="back-link">Back to Home</a>
        <p>© 2025 Tea Shop. All rights reserved.</p>
    </footer>

    <script src="cart.js"></script>
    <script>
        const searchInput = document.getElementById('searchInput');
        const items = document.querySelectorAll('.tea-item');

        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase();
            items.forEach(item => {
                const text = item.innerText.toLowerCase();
                item.style.display = text.includes(query) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
