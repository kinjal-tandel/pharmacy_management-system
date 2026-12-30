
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
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || strlen($name) > 100 ||
        $phone === '' || strlen($phone) > 15 ||
        strlen($password) < 5) {
        $error = 'Enter valid details. Password must have at least 5 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO Customers
             (name, phone, password_hash)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $name, $phone, $hash);

        if ($stmt->execute()) {
            session_regenerate_id(true);
            $_SESSION['customer_id'] = $conn->insert_id;
            $_SESSION['customer_name'] = $name;

            header("Location: my_orders.php");
            exit;
        }

        $error = 'Registration failed. This username may already be registered.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Registration | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar">
    <a class="logo" href="index.php">Vijay Medicos</a>
    <nav>
        <a href="products.php">Products</a>
        <a href="customer_login.php">Login</a>
    </nav>
</header>

<main class="page-container">
    <h1>Create Customer Account</h1>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form class="checkout-form" method="post">
        <label for="name">Username</label>
        <input id="name" name="name" maxlength="100" required>

        <label for="phone">Phone Number</label>
        <input id="phone" name="phone" type="tel"
               maxlength="15" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password"
               minlength="8" autocomplete="new-password" required>

        <button class="btn" type="submit">Register</button>
    </form>

    <p>Already registered?
        <a href="customer_login.php">Log in</a>
    </p>
</main>
<footer><p>Vijay Medicos | Customer Portal</p></footer>
</body>
</html>
