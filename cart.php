
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $qty = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    if ($action === 'remove' && $id) {
        unset($_SESSION['cart'][$id]);
        $message = 'Product removed from cart.';
    } elseif ($action === 'update' && $id) {
        if ($qty && $qty > 0) {
            $_SESSION['cart'][$id] = $qty;
            $message = 'Cart updated.';
        } else {
            $message = 'Enter a valid quantity.';
        }
    } elseif ($action === 'add' && $id && $qty && $qty > 0) {
        $stmt = $conn->prepare(
            "SELECT stock FROM Products WHERE product_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $product = $stmt->get_result()->fetch_assoc();

        if ($product && $product['stock'] > 0) {
            $current = $_SESSION['cart'][$id] ?? 0;
            $newQty = $current + $qty;

            if ($newQty <= (int)$product['stock']) {
                $_SESSION['cart'][$id] = $newQty;
                $message = 'Product added to cart!';
            } else {
                $message = 'Quantity exceeds available stock.';
            }
        } else {
            $message = 'This product is unavailable.';
        }
    }
}

$items = [];
$total = 0;

foreach ($_SESSION['cart'] as $id => $qty) {
    $stmt = $conn->prepare(
        "SELECT product_id, product_name, price, stock
         FROM Products WHERE product_id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();

    if (!$p || $qty > (int)$p['stock']) {
        unset($_SESSION['cart'][$id]);
        continue;
    }

    $p['quantity'] = $qty;
    $p['subtotal'] = (float)$p['price'] * $qty;
    $total += $p['subtotal'];
    $items[] = $p;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Cart | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar">
    <a class="logo" href="index.php">Vijay Medicos</a>
    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Products</a>
        <a href="cart.php">Cart</a>
        <a href="customer_register.php">Register</a>
        <a href="customer_login.php">Login</a>
        <a href="my_orders.php">My Orders</a>
    </nav>
</header>

<main class="page-container">
    <p class="eyebrow">YOUR SELECTION</p>
    <h1>Shopping Cart</h1>

    <?php if ($message): ?>
        <p class="notice"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if (!$items): ?>
        <div class="empty-cart">
            <p>Your cart is empty.</p>
            <a class="btn" href="products.php">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="cart-list">
            <?php foreach ($items as $item): ?>
                <div class="cart-item">
                    <div>
                        <h3><?= htmlspecialchars($item['product_name']) ?></h3>
                        <p>₹<?= number_format((float)$item['price'], 2) ?> each</p>
                        <p>Subtotal: ₹<?= number_format($item['subtotal'], 2) ?></p>
                    </div>
                    <div class="cart-actions">
                        <form method="post">
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="product_id"
                                   value="<?= (int)$item['product_id'] ?>">
                            <input class="quantity-input" type="number"
                                   name="quantity"
                                   value="<?= (int)$item['quantity'] ?>"
                                   min="1" max="<?= (int)$item['stock'] ?>"
                                   required>
                            <button class="btn" type="submit">Update</button>
                        </form>
                        <form method="post">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="product_id"
                                   value="<?= (int)$item['product_id'] ?>">
                            <button class="remove-btn" type="submit">Remove</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="cart-total">
            <h2>Total: ₹<?= number_format($total, 2) ?></h2>
            <a class="btn" href="checkout.php">Proceed to Checkout</a>
        </div>
    <?php endif; ?>
</main>

<footer><p>Vijay Medicos | Pharmacy Management System</p></footer>
</body>
</html>
