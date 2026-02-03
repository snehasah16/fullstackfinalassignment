<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_login();

// Handle Checkout
if (isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    try {
        // Form validation
        if (empty($_POST['customer_name']) || empty($_POST['phone_number'])) {
            throw new Exception("Customer name and phone number are required.");
        }

        $customer_name = clean_input($_POST['customer_name']);
        $phone_number = clean_input($_POST['phone_number']);

        if (strlen($phone_number) !== 10 || !is_numeric($phone_number)) {
            throw new Exception("Phone number must be exactly 10 digits.");
        }

        $pdo->beginTransaction();

        // Calculate Total
        $total = 0;
        $order_items = [];

        $ids = array_keys($_SESSION['cart']);
        if (!empty($ids)) {
            $placeholders = str_repeat('?,', count($ids) - 1) . '?';
            $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id IN ($placeholders)");
            $stmt->execute($ids);
            $db_items = $stmt->fetchAll();

            foreach ($db_items as $item) {
                $qty = $_SESSION['cart'][$item['id']];
                $price = $item['price'];
                $total += $price * $qty;
                $order_items[] = [
                    'id' => $item['id'],
                    'qty' => $qty,
                    'price' => $price
                ];
            }
        }

        // Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone_number, total_amount, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$_SESSION['user_id'], $customer_name, $phone_number, $total]);
        $order_id = $pdo->lastInsertId();

        // Create Order Items
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($order_items as $oi) {
            $stmt->execute([$order_id, $oi['id'], $oi['qty'], $oi['price']]);
        }

        $pdo->commit();
        $_SESSION['cart'] = []; // Clear Cart
        $success = "Order placed successfully! ID: #$order_id";
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        $error = "Order failed: " . $e->getMessage();
    }
}

// Fetch Cart Display
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = str_repeat('?,', count($ids) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();

    foreach ($rows as $row) {
        $row['qty'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['qty'];
        $total += $row['subtotal'];
        $cart_items[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <script>
        function updateQty(id, qty) {
            if (qty < 1) return;
            fetch('../ajax/cart_action.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=update&id=${id}&qty=${qty}`
            }).then(() => window.location.reload());
        }

        function removeItem(id) {
            if (!confirm('Remove this item?')) return;
            fetch('../ajax/cart_action.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `action=remove&id=${id}`
            }).then(() => window.location.reload());
        }
    </script>
</head>

<body>
    <div class="dashboard-container">
        <?php include '../../includes/user_sidebar.php'; ?>

        <div class="main-content">
            <h1>Your Cart</h1>

            <?php if (isset($success)): ?>
                <div class="alert bg-success p-2 mb-2 text-white"><?= $success ?></div><?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="alert bg-danger p-2 mb-2 text-white"><?= $error ?></div><?php endif; ?>

            <?php if (empty($cart_items)): ?>
                <p>Your cart is empty. <a href="dashboard.php">Browse Menu</a></p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td><?= htmlspecialchars($item['name']) ?></td>
                                <td><?= format_price($item['price']) ?></td>
                                <td>
                                    <input type="number" min="1" value="<?= $item['qty'] ?>"
                                        onchange="updateQty(<?= $item['id'] ?>, this.value)" style="width: 60px;">
                                </td>
                                <td><?= format_price($item['subtotal']) ?></td>
                                <td>
                                    <button onclick="removeItem(<?= $item['id'] ?>)" class="btn btn-danger"
                                        style="padding: 5px 10px;">Remove</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align: right; font-weight: bold;">Total:</td>
                            <td style="font-weight: bold; color: var(--primary-color);"><?= format_price($total) ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                <div class="card mt-2" style="padding: 20px; max-width: 500px; margin-left: auto;">
                    <h3>Customer Details</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="customer_name" class="form-control" required
                                placeholder="Enter your name">
                        </div>
                        <div class="form-group">
                            <label>Phone Number (10 digits)</label>
                            <input type="text" name="phone_number" class="form-control" required pattern="\d{10}"
                                title="Please enter exactly 10 digits" placeholder="e.g. 9876543210">
                        </div>
                        <div style="text-align: right;">
                            <button type="submit" name="checkout" class="btn btn-primary mt-2">Proceed to Checkout</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

        </div>
    </div>
</body>

</html>