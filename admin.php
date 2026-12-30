

<?php
session_start();
include 'db.php';

// Protect the dashboard
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

// Handle product deletion
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'delete_product'
) {
    $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM Products WHERE product_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows === 1) {
            $_SESSION['admin_message'] = 'Product deleted successfully.';
        } else {
            $_SESSION['admin_message'] =
                'Product could not be deleted. It may be used in an order.';
        }
    } else {
        $_SESSION['admin_message'] = 'Invalid product selected.';
    }

    header("Location: admin.php");
    exit;
}

// Display one-time messages
$adminMessage = $_SESSION['admin_message'] ?? '';
unset($_SESSION['admin_message']);

// Fetch products and categories, including image filenames
$result = $conn->query(
    "SELECT p.product_id, p.product_name, p.price, p.stock, p.image,
            c.category_name
     FROM Products p
     LEFT JOIN Categories c ON p.category_id = c.category_id
     ORDER BY p.product_id DESC"
);

if (!$result) {
    die("Unable to load products.");
}

$totalProducts = $result->num_rows;
// Inventory summary calculations
$summary = $conn->query(
    "SELECT
        COALESCE(SUM(price * stock), 0) AS inventory_value,
        COALESCE(SUM(CASE WHEN stock <= 5 AND stock > 0
            THEN 1 ELSE 0 END), 0) AS low_stock,
        COALESCE(SUM(CASE WHEN stock = 0
            THEN 1 ELSE 0 END), 0) AS out_of_stock
     FROM Products"
);

$inventorySummary = $summary->fetch_assoc();

$inventoryValue = (float)$inventorySummary['inventory_value'];
$lowStockCount = (int)$inventorySummary['low_stock'];
$outOfStockCount = (int)$inventorySummary['out_of_stock'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css?v=24">

    


</head>
<body>

<header class="navbar">
    <a class="logo" href="admin.php">Admin Dashboard</a>

    <nav>
        <a href="index.php">View Website</a>
        <a href="products.php">Products</a>
        <a href="admin_orders.php">Customer Orders</a>
        <a href="admin_delivery_people.php">Delivery People</a>
<a href="assign_delivery.php">Assign Deliveries</a>
        <a href="admin_logout.php">Log Out</a>
    </nav>
</header>

<main class="page-container">

    <p class="eyebrow">INVENTORY MANAGEMENT</p>

    <h1>
        Welcome,
        <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin') ?>!
    </h1>

    <p class="muted">
        Manage pharmacy products, prices and stock quantities.
    </p>

    <?php if ($adminMessage !== ''): ?>
        <p class="notice">
            <?= htmlspecialchars($adminMessage) ?>
        </p>
    <?php endif; ?>

    <div class="category-grid" style="margin:25px 0;">

    <div class="category-card">
        <p class="eyebrow">TOTAL PRODUCTS</p>
        <h2><?= $totalProducts ?></h2>
        <p>Products in inventory</p>
    </div>

    <div class="category-card">
        <p class="eyebrow">INVENTORY VALUE</p>
        <h2>₹<?= number_format($inventoryValue, 2) ?></h2>
        <p>Estimated value of current stock</p>
    </div>

    <div class="category-card">
        <p class="eyebrow">LOW STOCK</p>
        <h2><?= $lowStockCount ?></h2>
        <p>Products with 1–5 items</p>
    </div>

    <div class="category-card">
        <p class="eyebrow">OUT OF STOCK</p>
        <h2><?= $outOfStockCount ?></h2>
        <p>Products needing restocking</p>
    </div>

    <div class="category-card">
        <p class="eyebrow">ADMIN ACTIONS</p>
        <p><a href="admin_product.php">＋ Add New Product</a></p>
        <p><a href="admin_orders.php">View Customer Orders →</a></p>
    </div>
    </div>


    <h2 style="margin-top:30px;">Product Inventory</h2>



    <div class="inventory-table-wrapper">
        <table class="inventory-table"
               style="width:100%; background:white; border-collapse:collapse;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($totalProducts > 0): ?>

                    <?php while ($p = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= (int)$p['product_id'] ?></td>

                            <td>
                                <?php
                                $imageName = basename((string)($p['image'] ?? ''));
                                $allowedImage = preg_match(
                                    '/\.(jpg|jpeg|png|webp)$/i',
                                    $imageName
                                );
                                ?>

                                <?php if ($imageName !== '' && $allowedImage): ?>
                                    <img
                                        class="admin-product-image"
                                        src="images/<?= htmlspecialchars($imageName) ?>"
                                        alt="<?= htmlspecialchars($p['product_name']) ?>"
                                        loading="lazy"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >
                                    <div class="admin-no-image" style="display:none;">💊</div>
                                <?php else: ?>
                                    <div class="admin-no-image">💊</div>
                                <?php endif; ?>
                            </td>

                            <td class="product-name">
                                <?= htmlspecialchars($p['product_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $p['category_name'] ?? 'Uncategorised'
                                ) ?>
                            </td>

                            <td>₹<?= number_format((float)$p['price'], 2) ?></td>

                            <td>
                                <?= (int)$p['stock'] ?>
                                <?php if ((int)$p['stock'] <= 5): ?>
                                    <span style="color:#b45309;font-size:12px;">
                                        Low stock
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td class="actions">
                                <a href="admin_product.php?id=<?= (int)$p['product_id'] ?>">
                                    Edit
                                </a>

                                <form method="post"
                                      style="display:inline"
                                      onsubmit="return confirm('Are you sure you want to delete this product?');">

                                    <input type="hidden"
                                           name="action"
                                           value="delete_product">

                                    <input type="hidden"
                                           name="product_id"
                                           value="<?= (int)$p['product_id'] ?>">

                                    <button type="submit" class="remove-btn">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="7" style="padding:15px;">
                            No products found. Add your first product!
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div style="margin-top:25px;">
        <a class="btn" href="admin_product.php">＋ Add Product</a>
        <a class="btn" href="admin_orders.php">View Orders</a>
    </div>

</main>

<footer>
    <p>Vijay Medicos | Inventory Administration</p>
</footer>

</body>
</html>
