
<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
    empty($_SESSION['cart'])) {
    header("Location: products.php");
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$method = $_POST['payment_method'] ?? '';

if ($name === '' || strlen($name) > 100 ||
    $phone === '' || strlen($phone) > 15 ||
    !in_array($method, ['COD', 'Demo Online'], true)) {
    exit("Invalid details. Please go back and try again.");
}

$cart = $_SESSION['cart'];
$conn->begin_transaction();

try {
    $total = 0;
    $verified = [];

    // Lock products and check current stock and prices.
    foreach ($cart as $id => $qty) {
        $id = (int)$id;
        $qty = (int)$qty;

        if ($id <= 0 || $qty <= 0) {
            throw new Exception("Invalid cart quantity.");
        }

        $stmt = $conn->prepare(
            "SELECT product_name, price, stock
             FROM Products WHERE product_id = ? FOR UPDATE"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $p = $stmt->get_result()->fetch_assoc();

        if (!$p || $qty > (int)$p['stock']) {
            throw new Exception(
                "A product is unavailable or has insufficient stock."
            );
        }

        $p['id'] = $id;
        $p['quantity'] = $qty;
        $p['subtotal'] = (float)$p['price'] * $qty;
        $total += $p['subtotal'];
        $verified[] = $p;
    }

  // Create customer record.

$customerId = (int)$_SESSION['customer_id'];

$stmt = $conn->prepare(
    "UPDATE Customers
     SET name = ?, phone = ?, address = ?
     WHERE customer_id = ?"
);

$stmt->bind_param("sssi", $name, $phone, $address, $customerId);
$stmt->execute();


    // Create order.
    $stmt = $conn->prepare(
        "INSERT INTO Orders (customer_id, order_date, total_amount)
         VALUES (?, CURDATE(), ?)"
    );
    $stmt->bind_param("id", $customerId, $total);
    $stmt->execute();
    $orderId = $conn->insert_id;

    // Save order items and reduce stock.
    foreach ($verified as $p) {
        $stmt = $conn->prepare(
            "INSERT INTO Order_Items (order_id, product_id, quantity)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param(
            "iii", $orderId, $p['id'], $p['quantity']
        );
        $stmt->execute();

        $stmt = $conn->prepare(
            "UPDATE Products SET stock = stock - ?
             WHERE product_id = ? AND stock >= ?"
        );
        $stmt->bind_param(
            "iii", $p['quantity'], $p['id'], $p['quantity']
        );
        $stmt->execute();

        if ($stmt->affected_rows !== 1) {
            throw new Exception("Stock changed. Please try again.");
        }
    }

    // Save the selected payment method.
    $stmt = $conn->prepare(
        "INSERT INTO Payments (order_id, payment_method, amount)
         VALUES (?, ?, ?)"
    );
    $stmt->bind_param("isd", $orderId, $method, $total);
    $stmt->execute();

    $conn->commit();

    $_SESSION['last_order_id'] = $orderId;
    $_SESSION['last_order_total'] = $total;
    unset($_SESSION['cart']);

    header("Location: success.php");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    http_response_code(400);
    echo "Order could not be placed: "
        . htmlspecialchars($e->getMessage())
        . '<p><a href="cart.php">Return to cart</a></p>';
}
?>
