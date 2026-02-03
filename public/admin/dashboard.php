<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_admin();

// Fetch all items
$stmt = $pdo->query("SELECT menu_items.*, categories.name as category_name FROM menu_items LEFT JOIN categories ON menu_items.category_id = categories.id ORDER BY created_at DESC");
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>
    <div class="dashboard-container">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <div class="main-content">
            <h1>Dashboard</h1>
            <p>Welcome, Admin! Manage your menu items below.</p>


            <h2 class="mt-2">Menu Items</h2>
            <div class="card-grid mt-2">
                <?php foreach ($items as $item): ?>
                    <div class="card">
                        <?php if ($item['image']): ?>
                            <img src="../../assets/images/<?= htmlspecialchars($item['image']) ?>"
                                alt="<?= htmlspecialchars($item['name']) ?>" class="card-image">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No Image" class="card-image">
                        <?php endif; ?>
                        <div class="card-body">
                            <div class="card-title">
                                <?= htmlspecialchars($item['name']) ?>
                            </div>
                            <p><small>
                                    <?= htmlspecialchars($item['category_name']) ?>
                                </small></p>
                            <p>
                                <?= htmlspecialchars(substr($item['description'], 0, 50)) ?>...
                            </p>
                            <div class="card-price">
                                <?= format_price($item['price']) ?>
                            </div>
                            <div class="mt-2">
                                <a href="edit_item.php?id=<?= $item['id'] ?>" class="btn btn-primary"
                                    style="padding: 5px 10px; font-size: 0.9rem;">Edit</a>
                                <a href="delete_item.php?id=<?= $item['id'] ?>" class="btn btn-danger"
                                    style="padding: 5px 10px; font-size: 0.9rem;"
                                    onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (empty($items)): ?>
                <p>No menu items found. <a href="add_item.php">Add one now</a>.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>