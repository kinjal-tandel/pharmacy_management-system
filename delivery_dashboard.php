
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['delivery_person_id'])) {
    header("Location: delivery_login.php");
    exit;
}

$personId = (int)$_SESSION['delivery_person_id'];

$stmt = $conn->prepare(
    "SELECT o.order_id, o.order_date, o.total_amount,
            o.order_status, c.name AS customer_name,
            c.phone AS customer_phone, c.address,
            pay.payment_method
     FROM Orders o
     JOIN Customers c ON o.customer_id = c.customer_id
     LEFT JOIN Payments pay ON o.order_id = pay.order_id
     JOIN Delivery_Persons d
       ON o.delivery_person_id = d.delivery_person_id
     WHERE o.delivery_person_id = ? AND d.is_active = 1
     ORDER BY o.order_id DESC"
);
$stmt->bind_param("i", $personId);
$stmt->execute();
$orders = $stmt->get_result();

$allowed = [
    'Confirmed',
    'Picked Up',
    'Out for Delivery',
    'Delivered',
    'Failed Delivery'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Deliveries | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .delivery-wrap {
            max-width: 1100px;
            margin: 30px auto;
            padding: 20px;
        }
        .delivery-card {
            background: white;
            padding: 18px;
            margin: 18px 0;
            border-radius: 10px;
            border: 1px solid #ddd;
        }
        .delivery-card input,
        .delivery-card select {
            padding: 10px;
            margin: 8px 0;
        }
    </style>
</head>
<body>
<header class="navbar">
    <a class="logo" href="delivery_dashboard.php">Vijay Medicos</a>
    <nav><a href="delivery_logout.php">Log Out</a></nav>
</header>

<main class="delivery-wrap">
    <h1>My Deliveries</h1>
    <p>Welcome, <?= htmlspecialchars($_SESSION['delivery_person_name']) ?>!</p>

    <?php if ($orders->num_rows === 0): ?>
        <p>No orders have been assigned to you yet.</p>
    <?php endif; ?>

    <?php while ($o = $orders->fetch_assoc()): ?>
        <section class="delivery-card">
            <h2>Order #<?= (int)$o['order_id'] ?></h2>
            <p><strong>Customer:</strong>
                <?= htmlspecialchars($o['customer_name']) ?></p>
            <p><strong>Phone:</strong>
                <?= htmlspecialchars($o['customer_phone']) ?></p>
            <p><strong>Delivery address:</strong>
                <?= htmlspecialchars($o['address'] ?? 'Not available') ?></p>
            <p><strong>Order date:</strong>
                <?= htmlspecialchars($o['order_date']) ?></p>
            <p><strong>Total:</strong>
                ₹<?= number_format((float)$o['total_amount'], 2) ?></p>
            <p><strong>Payment:</strong>
                <?= htmlspecialchars($o['payment_method'] ?? 'N/A') ?></p>
            <p><strong>Current status:</strong>
                <?= htmlspecialchars($o['order_status'] ?? 'Pending') ?></p>

            <?php if (!in_array($o['order_status'], ['Delivered', 'Cancelled'], true)): ?>
                <form action="delivery_update_status.php" method="post">
                    <input type="hidden" name="order_id"
                           value="<?= (int)$o['order_id'] ?>">

                    <label for="status-<?= (int)$o['order_id'] ?>">
                        Update status
                    </label>
                    <select id="status-<?= (int)$o['order_id'] ?>"
                            name="order_status" required>
                        <?php foreach ($allowed as $s): ?>
                            <option value="<?= htmlspecialchars($s) ?>"
                                <?= $o['order_status'] === $s ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button class="btn" type="submit">Update Delivery</button>
                </form>
            <?php endif; ?>
        </section>
    <?php endwhile; ?>
</main>
</body>
</html>
