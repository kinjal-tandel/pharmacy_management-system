
<?php
session_start();
require 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT delivery_person_id, name, password
         FROM Delivery_Persons
         WHERE username = ? AND is_active = 1"
    );
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $person = $stmt->get_result()->fetch_assoc();

    if ($person && password_verify($password, $person['password'])) {
        session_regenerate_id(true);

        $_SESSION['delivery_person_id'] =
            (int)$person['delivery_person_id'];
        $_SESSION['delivery_person_name'] = $person['name'];

        header("Location: delivery_dashboard.php");
        exit;
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delivery Login | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="page-container">
    <h1>Delivery Person Login</h1>

    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" class="checkout-form">
        <label for="username">Username</label>
        <input id="username" name="username" required>

        <label for="password">Password</label>
        <input id="password" name="password"
               type="password" required>

        <button class="btn" type="submit">Log In</button>
    </form>
</main>
<footer><p>Vijay Medicos | Delivery Portal</p></footer>
</body>
</html>
