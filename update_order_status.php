
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_orders.php");
    exit;
}

$order_id = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
$status = $_POST['order_status'] ?? '';

$allowed_statuses = [
    'Pending', 'Confirmed', 'Shipped',
    'Delivered', 'Cancelled'
];

if (!$order_id || !in_array($status, $allowed_statuses, true)) {
    exit("Invalid order ID or status.");
}

$stmt = $conn->prepare(
    "UPDATE Orders SET order_status = ? WHERE order_id = ?"
);
$stmt->bind_param("si", $status, $order_id);
$stmt->execute();
$stmt->close();

header("Location: admin_orders.php");
exit;
?>
