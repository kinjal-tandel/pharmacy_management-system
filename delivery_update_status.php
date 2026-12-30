
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['delivery_person_id'])) {
    header("Location: delivery_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: delivery_dashboard.php");
    exit;
}

$personId = (int)$_SESSION['delivery_person_id'];
$orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
$status = $_POST['order_status'] ?? '';

$allowed = [
    'Confirmed',
    'Picked Up',
    'Out for Delivery',
    'Delivered',
    'Failed Delivery'
];

if (!$orderId || $orderId < 1 ||
    !in_array($status, $allowed, true)) {
    http_response_code(400);
    exit("Invalid order or status.");
}

$stmt = $conn->prepare(
    "UPDATE Orders
     SET order_status = ?
     WHERE order_id = ?
       AND delivery_person_id = ?
       AND order_status NOT IN ('Delivered', 'Cancelled')"
);
$stmt->bind_param("sii", $status, $orderId, $personId);
$stmt->execute();

if ($stmt->affected_rows === 0) {
    // An unchanged status can also affect zero rows.
    $check = $conn->prepare(
        "SELECT order_id FROM Orders
         WHERE order_id = ? AND delivery_person_id = ?"
    );
    $check->bind_param("ii", $orderId, $personId);
    $check->execute();

    if (!$check->get_result()->fetch_assoc()) {
        http_response_code(403);
        exit("This order is not assigned to you.");
    }
}

header("Location: delivery_dashboard.php");
exit;
?>
