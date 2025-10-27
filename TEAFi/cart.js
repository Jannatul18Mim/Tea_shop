
function addToCart(name, price) {
    console.log("addToCart called with", name, price);
    const isLoggedIn = localStorage.getItem("isLoggedIn") === "true";
    console.log("isLoggedIn:", isLoggedIn);

    if (!isLoggedIn) {
        console.log("User not logged in, redirecting...");
        alert("Please log in to add items to your cart.");
        window.location.href = "login.php";
        return;
    }

    let cart = JSON.parse(localStorage.getItem("cart")) || [];
    console.log("Current cart:", cart);
    const existing = cart.find(item => item.name === name);
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({ name, price, quantity: 1 });
    }
    localStorage.setItem("cart", JSON.stringify(cart));
    console.log("Updated cart:", cart);
    alert(`${name} added to cart.`);
}
