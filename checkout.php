
<?php
session_start();
if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit;
}
require 'db.php';

$customerId = (int)$_SESSION['customer_id'];

$stmt = $conn->prepare(
    "SELECT name, phone, address
     FROM Customers
     WHERE customer_id = ?"
);
$stmt->bind_param("i", $customerId);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();

if (!$customer) {
    exit("Customer account not found. Please log in again.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar">
    <a class="logo" href="index.php"> Vijay Medicos</a>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart </a>
         <a href="customer_register.php">Register</a>
<a href="customer_login.php">Customer Login</a>
        <a href="my_orders.php">My Orders</a>
    </nav>
</header>

<main class="page-container checkout">
    <p class="eyebrow">ALMOST THERE</p>
    <h1>Checkout</h1>
    <p class="muted">Enter your details to place your demonstration order.</p>

    <form class="checkout-form" action="place_order.php" method="post">
        <label for="name">Full Name</label>
        <input id="name" name="name" type="text"
               maxlength="100" required>
        
        <label for="name">Address</label>
        <input id="name" name="address" type="text"
               maxlength="100" required>       

        <label for="phone">Phone Number</label>
        <input id="phone" name="phone" type="tel"
               maxlength="15" required>

        <label for="payment_method">Payment Method</label>
        <select id="payment_method" name="payment_method" required>
            <option value="COD">Cash on Delivery</option>
            <option value="Demo Online">Demo Online Payment</option>
        </select>

        <p class="muted">
            Demo online payment does not process real payments.
        </p>

        <button class="btn" type="submit">Place Order</button>
    </form>
</main>

<footer><p>Vijay Medicos | Pharmacy Management System</p></footer>
</body>
</html>
