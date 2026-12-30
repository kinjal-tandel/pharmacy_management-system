
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

require 'db.php';

$sql = "SELECT
            o.order_id,
            c.name AS customer_name,
            c.phone,
            o.order_date,
            o.total_amount,
            o.order_status,
            p.payment_method
        FROM Orders o
        LEFT JOIN Customers c
            ON o.customer_id = c.customer_id
        LEFT JOIN Payments p
            ON o.order_id = p.order_id
        ORDER BY o.order_id DESC";

$result = $conn->query($sql);

if (!$result) {
    die("Could not load orders: " . $conn->error);
}

$statuses = [
    'Pending',
    'Confirmed',
    'Shipped',
    'Delivered',
    'Cancelled'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Orders - Admin</title>
    <link rel="stylesheet" href="/pharmacy/style.css?v=20">
</head>

<body>

<header>
    <div class="container">
        <h2>Admin Dashboard</h2>
        <nav>
            <a href="admin.php">Inventory</a>
            <a href="admin_logout.php">Log Out</a>
        </nav>
    </div>
</header>

<main class="orders-container">

    <p>ORDER MANAGEMENT</p>
    <h1>Customer Orders</h1>
    <p>View orders and update their status.</p>

    <div class="orders-table-wrapper">
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Items</th>
                </tr>
            </thead>

            <tbody>
            <?php if ($result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            #<?php echo (int)$row['order_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['customer_name'] ?? 'Unknown'
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['phone'] ?? 'N/A'
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['order_date'] ?? ''
                            ); ?>
                        </td>

                        <td>
                            ₹<?php echo number_format(
                                (float)$row['total_amount'], 2
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $row['payment_method'] ?? 'N/A'
                            ); ?>
                        </td>

                        <td>
                            <form class="status-form"
                                  action="update_order_status.php"
                                  method="POST">

                                <input type="hidden"
                                       name="order_id"
                                       value="<?php echo (int)$row['order_id']; ?>">

                                <select name="order_status" required>
                                    <?php foreach ($statuses as $status): ?>
                                        <option
                                            value="<?php echo htmlspecialchars($status); ?>"
                                            <?php
                                            echo (
                                                ($row['order_status'] ?? 'Pending')
                                                === $status
                                            ) ? 'selected' : '';
                                            ?>>
                                            <?php echo htmlspecialchars($status); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <button type="submit" class="update-btn">
                                    Update
                                </button>
                            </form>
                        </td>

                        <td>
                            <a class="view-link"
                               href="admin_order_details.php?id=<?php
                                   echo (int)$row['order_id'];
                               ?>">
                                View Items
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>

            <?php else: ?>
                <tr>
                    <td colspan="8">No customer orders found.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <a class="back-link" href="admin.php">
        ← Back to Dashboard
    </a>

</main>

<footer>
    <p>Pharmacy Management System</p>
</footer>

</body>
</html>
