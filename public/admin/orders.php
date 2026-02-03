<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_admin();

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['order_id']]);
}

// Fetch all orders
$stmt = $pdo->query("SELECT orders.*, users.username FROM orders LEFT JOIN users ON orders.user_id = users.id ORDER BY created_at DESC");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>
    <div class="dashboard-container">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <div class="main-content">
            <h1>Track Orders</h1>

            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>User (System)</th>
                        <th>Customer Name</th>
                        <th>Phone Number</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#
                                <?= $order['id'] ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($order['username']) ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($order['customer_name'] ?? 'N/A') ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($order['phone_number'] ?? 'N/A') ?>
                            </td>
                            <td>
                                <?= format_price($order['total_amount']) ?>
                            </td>
                            <td>
                                <span
                                    class="badge <?= $order['status'] == 'completed' ? 'bg-success' : ($order['status'] == 'pending' ? 'bg-warning' : 'bg-danger') ?>">
                                    <?= ucfirst($order['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?= $order['created_at'] ?>
                            </td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <select name="status" onchange="this.form.submit()" style="padding: 5px;">
                                        <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending
                                        </option>
                                        <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>
                                            Completed</option>
                                        <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>
                                            Cancelled</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (empty($orders)): ?>
                <p>No orders yet.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>