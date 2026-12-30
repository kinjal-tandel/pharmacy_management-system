
<?php
include 'db.php';

$categories = $conn->query(
    "SELECT * FROM Categories ORDER BY category_id"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vijay Medicos | Home</title>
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

<section class="hero">
    <div class="hero-content">
        <p class="eyebrow">WELCOME TO VIJAY MEDICOS</p>
        <h1>Your Health,<br>Our Priority.</h1>
        <p>
            Explore our pharmacy catalogue for medicines,
            personal care products and first-aid essentials.
            Find products easily in one convenient place.
        </p>
        <a class="btn" href="products.php">Explore Products →</a>
    </div>
    <div class="hero-icon">💚</div>
</section>

<section class="intro">
    <p class="eyebrow">YOUR PHARMACY COMPANION</p>
    <h2>Care made convenient.</h2>
    <p>
        Vijay Medicos is a pharmacy management and
        online ordering project designed to organize
        product information, display categories and
        simplify the shopping process.
    </p>
</section>

<section class="categories">
    <div class="section-heading">
        <div>
            <p class="eyebrow">BROWSE BY CATEGORY</p>
            <h2>What are you looking for?</h2>
        </div>
        <a href="products.php">View all products →</a>
    </div>

    <div class="category-grid">
        <?php if ($categories && $categories->num_rows > 0): ?>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <a class="category-card"
                   href="products.php?category=<?= (int)$cat['category_id'] ?>">
                    <span class="category-icon">
                        <?php
                        $name = strtolower($cat['category_name']);
                        if (str_contains($name, 'medicine')) {
                            echo '💊';
                        } elseif (str_contains($name, 'personal')) {
                            echo '🧴';
                        } elseif (str_contains($name, 'first')) {
                            echo '🩹';
                        } else {
                            echo '🏥';
                        }
                        ?>
                    </span>
                    <h3><?= htmlspecialchars($cat['category_name']) ?></h3>
                    <span>Explore category →</span>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No categories found in the database.</p>
        <?php endif; ?>
    </div>
</section>

<section class="bottom-banner">
    <h2>Find your essentials in one place.</h2>
    <p>Browse the catalogue and add available products to your cart.</p>
    <a class="btn" href="products.php">Start Shopping</a>
</section>

<footer>
    <p>Vijay Medicos | Pharmacy Management System</p>
</footer>

</body>
</html>

