<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_login();

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>
    <div class="dashboard-container">
        <?php include '../../includes/user_sidebar.php'; ?>

        <div class="main-content">
            <h1>My Orders</h1>

            <?php if (empty($orders)): ?>
                <p>No orders yet.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Contact</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Items</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order):
                            // Get Item count summary ? Or just count
                            $count_stmt = $pdo->prepare("SELECT count(*) FROM order_items WHERE order_id = ?");
                            $count_stmt->execute([$order['id']]);
                            $item_count = $count_stmt->fetchColumn();
                            ?>
                            <tr>
                                <td>#
                                    <?= $order['id'] ?>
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
                                    <?= $item_count ?> items
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>