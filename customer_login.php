
<?php
session_start();
require 'db.php';

if (isset($_SESSION['customer_id'])) {
    header("Location: my_orders.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT customer_id, name, password_hash
         FROM Customers
         WHERE name = ?
         LIMIT 1"
    );

    $stmt->bind_param("s", $name);
    $stmt->execute();

    $customer = $stmt->get_result()->fetch_assoc();

    if (
        $customer &&
        !empty($customer['password_hash']) &&
        password_verify($password, $customer['password_hash'])
    ) {
        session_regenerate_id(true);

        $_SESSION['customer_id'] = (int)$customer['customer_id'];
        $_SESSION['customer_name'] = $customer['name'];

        header("Location: my_orders.php");
        exit;
    }

    if (!$customer) {
    $error = 'Customer name not found in database.';
} else {
    $error = 'Customer found, but password does not match.';
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Login | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="navbar">
    <a class="logo" href="index.php">Vijay Medicos</a>
    <nav>
        <a href="products.php">Products</a>
        <a href="customer_register.php">Register</a>
    </nav>
</header>

<main class="page-container">
    <h1>Customer Login</h1>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form class="checkout-form" method="post">
        <label for="name">Full Name</label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="100"
            autocomplete="username"
            required
        >

        <label for="password">Password</label>
        <input
            id="password"
            name="password"
            type="password"
            autocomplete="current-password"
            required
        >

        <button class="btn" type="submit">Log In</button>
    </form>

    <p>New customer?
        <a href="customer_register.php">Create an account</a>
    </p>
</main>
<footer><p>Vijay Medicos | Customer Login</p></footer>

</body>
</html>
?>
