<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Your Cart - Tea Shop</title>
    <link rel="stylesheet" href="cart.css">
</head>
<body>
    <header>
        <h1>Your Cart</h1>
    </header>

    <div class="container">
        <div id="cart-items"></div>
        <div id="cart-total"></div>
        <div id="cart-actions"></div>
    </div>

    <script>
        let cart = JSON.parse(localStorage.getItem("cart")) || [];
        const cartItemsDiv = document.getElementById("cart-items");
        const cartTotalDiv = document.getElementById("cart-total");
        const cartActionsDiv = document.getElementById("cart-actions");

        function renderCart() {
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = "<p>Your cart is empty.</p>";
                cartTotalDiv.innerHTML = "";
                cartActionsDiv.innerHTML = `<a href="buy.php" class="back-link">Back to Shop</a>`;
                return;
            }

            let total = 0;
            let html = "<ul>";
            cart.forEach((item, index) => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                html += `
                    <li>
                        ${item.name} — $${item.price} × 
                        <input 
                            type="number" 
                            min="1" 
                            value="${item.quantity}" 
                            class="quantity-input" 
                            data-index="${index}"
                        />
                        <span class="subtotal">= $${subtotal.toFixed(2)}</span>
                        <button class="remove-btn" data-index="${index}">×</button>
                    </li>
                `;
            });
            html += "</ul>";
            cartItemsDiv.innerHTML = html;
            cartTotalDiv.innerHTML = `<h3>Total: $${total.toFixed(2)}</h3>`;

            cartActionsDiv.innerHTML = `
                <button onclick="goToOrder()" class="order-button">Order Now</button>
                <br /><br />
                <a href="index.php" class="back-link">Back to Home</a>
            `;

            document.querySelectorAll(".quantity-input").forEach(input => {
                input.addEventListener("change", updateQuantity);
            });

            document.querySelectorAll(".remove-btn").forEach(button => {
                button.addEventListener("click", removeItem);
            });
        }

        function updateQuantity(e) {
            const index = e.target.getAttribute("data-index");
            let newQty = parseInt(e.target.value);
            if (isNaN(newQty) || newQty < 1) {
                newQty = 1;
                e.target.value = 1;
            }

            cart[index].quantity = newQty;
            localStorage.setItem("cart", JSON.stringify(cart));
            renderCart();
        }

        function removeItem(e) {
            const index = e.target.getAttribute("data-index");
            cart.splice(index, 1);
            localStorage.setItem("cart", JSON.stringify(cart));
            renderCart();
        }

        function goToOrder() {
            if (cart.length === 0) {
                alert("Your cart is empty. Please add items before proceeding.");
                return;
            }
            window.location.href = "order.php";
        }

        renderCart();
    </script>
</body>
</html>