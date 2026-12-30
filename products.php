
<?php
session_start();
include 'db.php';

$selectedCategory = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT);
$selectedCategory = $selectedCategory ?: 0;

$search = trim($_GET['search'] ?? '');

$sql = "SELECT p.*, c.category_name
        FROM Products p
        LEFT JOIN Categories c ON p.category_id = c.category_id
        WHERE 1=1";

if ($selectedCategory > 0) {
    $sql .= " AND p.category_id = ?";
}

if ($search !== '') {
    $sql .= " AND (p.product_name LIKE ? OR c.category_name LIKE ?)";
}

$sql .= " ORDER BY c.category_name, p.product_name";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Could not prepare product search.");
}

if ($selectedCategory > 0 && $search !== '') {
    $searchTerm = "%{$search}%";
    $stmt->bind_param("iss", $selectedCategory, $searchTerm, $searchTerm);
} elseif ($selectedCategory > 0) {
    $stmt->bind_param("i", $selectedCategory);
} elseif ($search !== '') {
    $searchTerm = "%{$search}%";
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
}

$stmt->execute();
$result = $stmt->get_result();

$categories = $conn->query(
    "SELECT * FROM Categories ORDER BY category_name"
);

$message = $_SESSION['cart_message'] ?? '';
unset($_SESSION['cart_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products | Vijay Medicos</title>
    <link rel="stylesheet" href="/pharmacy/style.css?v=21">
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
    <p class="eyebrow">OUR CATALOGUE</p>
    <h1>Explore Products</h1>
    <p class="muted">Search products or browse by category.</p>

    <form class="product-search" action="products.php" method="GET">
        <?php if ($selectedCategory > 0): ?>
            <input type="hidden" name="category"
                   value="<?= (int)$selectedCategory ?>">
        <?php endif; ?>

        <input
            type="search"
            name="search"
            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
            placeholder="Search products or categories..."
            aria-label="Search products"
        >

        <button class="btn" type="submit">Search</button>

        <?php if ($search !== ''): ?>
            <a class="btn search-clear"
               href="<?= $selectedCategory > 0
                   ? 'products.php?category=' . (int)$selectedCategory
                   : 'products.php' ?>">
                Clear
            </a>
        <?php endif; ?>
    </form>

    <div class="filter-links">
        <a href="products.php">All Products</a>

        <?php while ($cat = $categories->fetch_assoc()): ?>
            <a href="products.php?category=<?= (int)$cat['category_id'] ?>">
                <?= htmlspecialchars($cat['category_name']) ?>
            </a>
        <?php endwhile; ?>
    </div>

    <?php if ($message): ?>
        <p class="notice">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <?php if ($search !== ''): ?>
        <p class="muted">
            Search results for:
            <strong><?= htmlspecialchars($search) ?></strong>
        </p>
    <?php endif; ?>

    <div class="product-grid">
        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($p = $result->fetch_assoc()): ?>
                <article class="product-card">
                    <div class="product-image">
    <?php if (!empty($p['image'])): ?>
        <img
            src="images/<?= htmlspecialchars($p['image']) ?>"
            alt="<?= htmlspecialchars($p['product_name']) ?>"
            loading="lazy"
        >
    <?php else: ?>
        <div class="product-symbol">💊</div>
    <?php endif; ?>
</div>

                    <p class="eyebrow">
                        <?= htmlspecialchars($p['category_name'] ?? 'General') ?>
                    </p>

                    <h3><?= htmlspecialchars($p['product_name']) ?></h3>

                    <p class="price">
                        ₹<?= number_format((float)$p['price'], 2) ?>
                    </p>

                    <p class="muted">
                        <?= (int)$p['stock'] > 0
                            ? 'In stock'
                            : 'Out of stock' ?>
                    </p>

                    <?php if ((int)$p['stock'] > 0): ?>
                        <form action="cart.php" method="post">
                            <input type="hidden" name="action" value="add">

                            <input type="hidden" name="product_id"
                                   value="<?= (int)$p['product_id'] ?>">

                            <label>Quantity</label>

                            <input class="quantity-input"
                                   type="number"
                                   name="quantity"
                                   value="1"
                                   min="1"
                                   max="<?= (int)$p['stock'] ?>"
                                   required>

                            <button class="btn" type="submit">
                                Add to Cart
                            </button>
                        </form>
                    <?php else: ?>
                        <button class="btn" disabled>Unavailable</button>
                    <?php endif; ?>
                </article>
            <?php endwhile; ?>

        <?php else: ?>
            <p class="notice">
                No matching products found. Try another search.
            </p>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>Vijay Medicos | Pharmacy Management System</p>
</footer>

</body>
</html>
