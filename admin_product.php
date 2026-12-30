
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$error = '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$id = $id ?: 0;

$product = [
    'product_name' => '',
    'category_id' => '',
    'price' => '',
    'stock' => 0,
    'image' => ''
];

if ($id > 0) {
    $stmt = $conn->prepare(
        "SELECT product_name, category_id, price, stock, image
         FROM Products WHERE product_id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();

    if (!$existing) {
        http_response_code(404);
        exit("Product not found.");
    }

    $product = $existing;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['product_name'] ?? '');
    $category = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
    $image = trim($_POST['image'] ?? '');

    $product = [
        'product_name' => $name,
        'category_id' => $category ?: '',
        'price' => $_POST['price'] ?? '',
        'stock' => $_POST['stock'] ?? 0,
        'image' => $image
    ];

    if (
        $name === '' || strlen($name) > 100 ||
        !$category || $category < 1 ||
        $price === false || $price === null || $price < 0 ||
        $stock === false || $stock === null || $stock < 0 ||
        strlen($image) > 255 ||
        ($image !== '' &&
         !preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $image))
    ) {
        $error = "Please enter valid product details and image filename.";
    } else {
        $check = $conn->prepare(
            "SELECT category_id FROM Categories WHERE category_id = ?"
        );
        $check->bind_param("i", $category);
        $check->execute();

        if (!$check->get_result()->fetch_assoc()) {
            $error = "Please select a valid category.";
        } else {
            if ($id > 0) {
                $stmt = $conn->prepare(
                    "UPDATE Products
                     SET product_name = ?, category_id = ?,
                         price = ?, stock = ?, image = ?
                     WHERE product_id = ?"
                );
                $stmt->bind_param(
                    "sidisi", $name, $category, $price, $stock, $image, $id
                );
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO Products
                     (product_name, category_id, price, stock, image)
                     VALUES (?, ?, ?, ?, ?)"
                );
                $stmt->bind_param(
                    "sidis", $name, $category, $price, $stock, $image
                );
            }

            if ($stmt->execute()) {
                header("Location: admin.php");
                exit;
            }

            $error = "Unable to save product. Please try again.";
        }
    }
}

$categories = $conn->query(
    "SELECT category_id, category_name
     FROM Categories ORDER BY category_name"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id ? 'Edit' : 'Add' ?> Product | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css?v=22">
</head>
<body>
<header class="navbar">
    <a class="logo" href="admin.php">Admin Dashboard</a>
    <nav>
        <a href="admin.php">Dashboard</a>
        <a href="admin_logout.php">Log Out</a>
    </nav>
</header>

<main class="page-container">
    <p class="eyebrow">INVENTORY MANAGEMENT</p>
    <h1><?= $id ? 'Edit Product' : 'Add New Product' ?></h1>

    <?php if ($error): ?>
        <p class="notice"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form class="checkout-form" method="post">
        <label for="product_name">Product Name</label>
        <input id="product_name" name="product_name"
               maxlength="100" required
               value="<?= htmlspecialchars((string)$product['product_name']) ?>">

        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required>
            <option value="">Select a category</option>
            <?php while ($cat = $categories->fetch_assoc()): ?>
                <option value="<?= (int)$cat['category_id'] ?>"
                    <?= (string)$product['category_id'] === (string)$cat['category_id']
                        ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['category_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="price">Price (₹)</label>
        <input id="price" name="price" type="number"
               min="0" max="99999999" step="0.01" required
               value="<?= htmlspecialchars((string)$product['price']) ?>">

        <label for="stock">Stock Quantity</label>
        <input id="stock" name="stock" type="number"
               min="0" max="1000000" step="1" required
               value="<?= htmlspecialchars((string)$product['stock']) ?>">

        <label for="image">Image Filename</label>
        <input id="image" name="image" type="text"
               maxlength="255"
               placeholder="e.g. hand-sanitizer.jpg"
               pattern="[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)"
               value="<?= htmlspecialchars((string)$product['image']) ?>">
        

        <button class="btn" type="submit">
            <?= $id ? 'Save Changes' : 'Add Product' ?>
        </button>
        <a href="admin.php">Cancel</a>
    </form>
</main>

<footer><p>Vijay Medicos | Inventory Administration</p></footer>
</body>
</html>

