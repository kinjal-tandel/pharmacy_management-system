
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || strlen($name) > 100 ||
        $phone === '' || strlen($phone) > 15 ||
        $username === '' || strlen($username) > 50 ||
        strlen($password) < 5) {
        $message = 'Enter valid details. Password must be at least 5 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO Delivery_Persons
             (name, phone, username, password)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $name, $phone, $username, $hash);

        if ($stmt->execute()) {
            $message = 'Delivery person registered successfully.';
        } else {
            $message = 'Registration failed. Username or phone may already exist.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Delivery People</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="page-container">
    <h1>Register Delivery Person</h1>

    <?php if ($message !== ''): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="post" class="checkout-form">
        <label for="name">Full Name</label>
        <input id="name" name="name" maxlength="100" required>

        <label for="phone">Phone Number</label>
        <input id="phone" name="phone" type="tel"
               maxlength="15" required>

        <label for="username">Username</label>
        <input id="username" name="username"
               maxlength="50" required>

        <label for="password">Password</label>
        <input id="password" name="password"
               type="password" minlength="8" required>

        <button class="btn" type="submit">Register</button>
    </form>

    <p><a href="admin.php">Back to Admin Dashboard</a></p>
</main>
</body>
</html>
