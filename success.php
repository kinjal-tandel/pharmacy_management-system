
<?php
session_start();

if (!isset($_SESSION['last_order_id'])) {
    header("Location: index.php");
    exit;
}

$orderId = (int)$_SESSION['last_order_id'];
$total = (float)$_SESSION['last_order_total'];

unset($_SESSION['last_order_id'], $_SESSION['last_order_total']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Placed | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar">
    <a class="logo" href="index.php">Vijay Medicos</a>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
    </nav>
</header>

<main class="page-container success">
    <div class="success-icon">✓</div>
    <h1>Order Placed Successfully!</h1>
    <p>Your demonstration order has been saved.</p>
    <div class="order-summary">
        <p>Order ID: <strong>#<?= $orderId ?></strong></p>
        <p>Total: <strong>₹<?= number_format($total, 2) ?></strong></p>
    </div>
    <a class="btn" href="products.php">Continue Shopping</a>
</main>

<footer><p>Vijay Medicos | Pharmacy Management System</p></footer>
</body>
</html>
