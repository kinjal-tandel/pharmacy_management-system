
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: customer_login.php");
    exit;
}

$customerId = (int)$_SESSION['customer_id'];

$stmt = $conn->prepare(
    "SELECT o.order_id, o.order_date, o.total_amount,
            o.order_status, c.address,
            pay.payment_method,
            d.name AS delivery_name,
            d.phone AS delivery_phone,
            GROUP_CONCAT(
                CONCAT(p.product_name, ' x ', oi.quantity)
                SEPARATOR ', '
            ) AS items
     FROM Orders o
     JOIN Customers c ON o.customer_id = c.customer_id
     LEFT JOIN Payments pay ON o.order_id = pay.order_id
     LEFT JOIN Order_Items oi ON o.order_id = oi.order_id
     LEFT JOIN Products p ON oi.product_id = p.product_id
     LEFT JOIN Delivery_Persons d
       ON o.delivery_person_id = d.delivery_person_id
     WHERE o.customer_id = ?
     GROUP BY o.order_id, o.order_date, o.total_amount,
              o.order_status, c.address, pay.payment_method,
              d.name, d.phone
     ORDER BY o.order_id DESC"
);
$stmt->bind_param("i", $customerId);
$stmt->execute();
$orders = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Orders | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .orders-wrap {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }
        .order-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 18px;
            margin: 18px 0;
        }
    </style>
</head>
<body>
<header class="navbar">
    <a class="logo" href="index.php">Vijay Medicos</a>
    <nav>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="customer_logout.php">Logout</a>
    </nav>
</header>

<main class="orders-wrap">
    <h1>My Orders</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['customer_name'] ?? 'Customer') ?>!</p>

    <?php if ($orders->num_rows === 0): ?>
        <p>You haven't placed any orders yet.</p>
        <a href="products.php">Shop Now</a>
    <?php endif; ?>

    <?php while ($o = $orders->fetch_assoc()): ?>
        <section class="order-card">
            <h2>Order #<?= (int)$o['order_id'] ?></h2>
            <p><strong>Date:</strong>
                <?= htmlspecialchars($o['order_date']) ?></p>
            <p><strong>Items:</strong>
                <?= htmlspecialchars($o['items'] ?? 'N/A') ?></p>
            <p><strong>Total:</strong>
                ₹<?= number_format((float)$o['total_amount'], 2) ?></p>
            <p><strong>Delivery address:</strong>
                <?= htmlspecialchars($o['address'] ?? 'N/A') ?></p>
            <p><strong>Payment:</strong>
                <?= htmlspecialchars($o['payment_method'] ?? 'N/A') ?></p>
            <p><strong>Delivery status:</strong>
                <?= htmlspecialchars($o['order_status'] ?? 'Pending') ?></p>

            <?php if (!empty($o['delivery_name'])): ?>
                <p><strong>Delivery person:</strong>
                    <?= htmlspecialchars($o['delivery_name']) ?></p>
                <p><strong>Delivery contact:</strong>
                    <?= htmlspecialchars($o['delivery_phone']) ?></p>
            <?php else: ?>
                <p>Your delivery person has not been assigned yet.</p>
            <?php endif; ?>
        </section>
    <?php endwhile; ?>

    <p><a href="products.php">Continue Shopping</a></p>
</main>
</body>
</html>
