
<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $personId = filter_input(INPUT_POST, 'delivery_person_id', FILTER_VALIDATE_INT);

    if (!$orderId || $orderId < 1 || $personId === false || $personId === null) {
        $message = 'Please select a valid order and delivery person.';
    } else {
        $conn->begin_transaction();

        try {
            $check = $conn->prepare(
                "SELECT order_id FROM Orders
                 WHERE order_id = ? AND order_status <> 'Cancelled'
                 FOR UPDATE"
            );
            $check->bind_param("i", $orderId);
            $check->execute();

            if (!$check->get_result()->fetch_assoc()) {
                throw new Exception("Order not found or cancelled.");
            }

            if ($personId === 0) {
                $stmt = $conn->prepare(
                    "UPDATE Orders
                     SET delivery_person_id = NULL,
                         delivery_assigned_at = NULL
                     WHERE order_id = ?"
                );
                $stmt->bind_param("i", $orderId);
            } else {
                $active = $conn->prepare(
                    "SELECT delivery_person_id
                     FROM Delivery_Persons
                     WHERE delivery_person_id = ? AND is_active = 1"
                );
                $active->bind_param("i", $personId);
                $active->execute();

                if (!$active->get_result()->fetch_assoc()) {
                    throw new Exception("Delivery person is not active.");
                }

                $stmt = $conn->prepare(
                    "UPDATE Orders
                     SET delivery_person_id = ?,
                         delivery_assigned_at = NOW()
                     WHERE order_id = ?"
                );
                $stmt->bind_param("ii", $personId, $orderId);
            }

            $stmt->execute();
            $conn->commit();
            $message = 'Delivery assignment saved.';
        } catch (Throwable $e) {
            $conn->rollback();
            $message = $e->getMessage();
        }
    }
}

$people = $conn->query(
    "SELECT delivery_person_id, name, phone
     FROM Delivery_Persons
     WHERE is_active = 1 ORDER BY name"
);

$orders = $conn->query(
    "SELECT o.order_id, o.order_status, c.name AS customer_name,
            o.delivery_person_id
     FROM Orders o
     JOIN Customers c ON o.customer_id = c.customer_id
     WHERE o.order_status <> 'Cancelled'
     ORDER BY o.order_id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Assign Deliveries | Vijay Medicos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .assign-wrap {
            max-width: 900px;
            margin: 30px auto;
            padding: 20px;
        }
        .assign-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 18px;
            margin: 15px 0;
        }
        select { padding: 10px; max-width: 100%; }
    </style>
</head>
<body>
<main class="assign-wrap">
    <h1>Assign Deliveries</h1>
    <p><?= htmlspecialchars($message) ?></p>

    <?php while ($o = $orders->fetch_assoc()): ?>
        <section class="assign-card">
            <h3>Order #<?= (int)$o['order_id'] ?></h3>
            <p>Customer: <?= htmlspecialchars($o['customer_name']) ?></p>
            <p>Status: <?= htmlspecialchars($o['order_status']) ?></p>

            <form method="post">
                <input type="hidden" name="order_id"
                       value="<?= (int)$o['order_id'] ?>">

                <label for="person-<?= (int)$o['order_id'] ?>">
                    Delivery person
                </label>
                <select id="person-<?= (int)$o['order_id'] ?>"
                        name="delivery_person_id" required>
                    <option value="0">Unassign delivery person</option>
                    <?php
                    $people->data_seek(0);
                    while ($d = $people->fetch_assoc()):
                    ?>
                        <option value="<?= (int)$d['delivery_person_id'] ?>"
                            <?= (int)$o['delivery_person_id'] === (int)$d['delivery_person_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['name']) ?>
                            (<?= htmlspecialchars($d['phone']) ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
                <button class="btn" type="submit">Save Assignment</button>
            </form>
        </section>
    <?php endwhile; ?>

    <p><a href="admin_orders.php">Back to Orders</a></p>
</main>
</body>
</html>
