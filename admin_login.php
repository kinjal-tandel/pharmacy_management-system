
<?php
session_start();
include 'db.php';

$error = '';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $conn->prepare(
            "SELECT admin_id, username, password_hash
             FROM Admins WHERE username = ?"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];

            header("Location: admin.php");
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="navbar">
    <a class="logo" href="index.php">Vijay Medicos</a>
    <nav><a href="index.php">Home</a><a href="products.php">Products</a></nav>
</header>

<main class="page-container">
    <div class="checkout">
        <p class="eyebrow">ADMINISTRATOR</p>
        <h1>Admin Login</h1>
        <p class="muted">Sign in to manage pharmacy inventory.</p>

        <?php if ($error): ?>
            <p class="notice"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form class="checkout-form" method="post">
            <label for="username">Username</label>
            <input id="username" name="username"
                   maxlength="50" required>

            <label for="password">Password</label>
            <input id="password" name="password"
                   type="password" required>

            <button class="btn" type="submit">Log In</button>
        </form>
    </div>
</main>
<footer><p>Vijay Medicos | Admin Portal</p></footer>
</body>
</html>
