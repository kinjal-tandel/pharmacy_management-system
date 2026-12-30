
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit("Invalid order ID.");
}

$stmt = $conn->prepare(
    "SELECT p.product_name, oi.quantity, p.price,
            (oi.quantity * p.price) AS subtotal
     FROM Order_Items oi
     JOIN Products p ON oi.product_id = p.product_id
     WHERE oi.order_id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order Items | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar">
    <a class="logo" href="admin.php">Admin Dashboard</a>
    <nav><a href="admin_orders.php">All Orders</a></nav>
</header>

<main class="page-container">
    <p class="eyebrow">ORDER DETAILS</p>
    <h1>Order #<?= (int)$id ?></h1>

    <div style="overflow-x:auto; margin-top:25px;">
        <table style="width:100%; background:white; border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="padding:12px; text-align:left;">Product</th>
                    <th style="padding:12px; text-align:left;">Quantity</th>
                    <th style="padding:12px; text-align:left;">Current Unit Price</th>
                    <th style="padding:12px; text-align:left;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($item = $result->fetch_assoc()): ?>
                    <tr>
                        <td style="padding:12px;">
                            <?= htmlspecialchars($item['product_name']) ?>
                        </td>
                        <td style="padding:12px;">
                            <?= (int)$item['quantity'] ?>
                        </td>
                        <td style="padding:12px;">
                            ₹<?= number_format((float)$item['price'], 2) ?>
                        </td>
                        <td style="padding:12px;">
                            ₹<?= number_format((float)$item['subtotal'], 2) ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="padding:12px;">No items found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p style="margin-top:20px;">
        <a class="btn" href="admin_orders.php">Back to Orders</a>
    </p>
</main>

<footer><p>Vijay Medicos | Order Management</p></footer>
</body>
</html>
