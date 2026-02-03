<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_login();

// Initial load of items
$stmt = $pdo->query("SELECT * FROM menu_items WHERE is_available = 1");
$items = $stmt->fetchAll();

// Get cuisine options for filter
$c_stmt = $pdo->query("SELECT DISTINCT cuisine FROM menu_items WHERE cuisine IS NOT NULL AND cuisine != ''");
$cuisines = $c_stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - The Taste</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <script src="../../assets/js/script.js" defer></script>
</head>

<body>
    <div class="dashboard-container">
        <?php include '../../includes/user_sidebar.php'; ?>

        <div class="main-content">
            <h1>Browse Menu</h1>

            <!-- Category Tabs -->
            <div class="category-tabs" style="display: flex; gap: 10px; margin-bottom: 20px; overflow-x: auto;">
                <button class="btn btn-category active" onclick="filterCategory('all', this)"
                    style="background: var(--primary-color); color: white;">All</button>
                <button class="btn btn-category" onclick="filterCategory('Snacks', this)"
                    style="background: white; color: var(--text-color);">Snacks</button>
                <button class="btn btn-category" onclick="filterCategory('Main Course', this)"
                    style="background: white; color: var(--text-color);">Main Course</button>
                <button class="btn btn-category" onclick="filterCategory('Desserts', this)"
                    style="background: white; color: var(--text-color);">Desserts</button>
                <button class="btn btn-category" onclick="filterCategory('Drinks', this)"
                    style="background: white; color: var(--text-color);">Drinks</button>
            </div>

            <div class="card" style="padding: 20px; margin-bottom: 20px;">
                <h3>Search & Filter</h3>
                <form id="searchForm" onsubmit="return false;">
                    <input type="hidden" name="category" id="categoryInput" value="all">
                    <div class="search-bar">
                        <input type="text" name="keyword" class="form-control" placeholder="Search by name..."
                            style="flex: 2;">
                        <input type="number" name="min_price" class="form-control" placeholder="Min Price"
                            style="flex: 1;">
                        <input type="number" name="max_price" class="form-control" placeholder="Max Price"
                            style="flex: 1;">
                        <select name="cuisine" class="form-control" style="flex: 1;">
                            <option value="">All Cuisines</option>
                            <?php foreach ($cuisines as $c): ?>
                                <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label style="display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="available_only" value="1" checked> Available Only
                        </label>
                    </div>
                </form>
            </div>

            <div id="menu-grid" class="card-grid">
                <?php foreach ($items as $item): ?>
                    <div class="card">
                        <?php if ($item['image']): ?>
                            <img src="../../assets/images/<?= htmlspecialchars($item['image']) ?>"
                                alt="<?= htmlspecialchars($item['name']) ?>" class="card-image">
                        <?php else: ?>
                            <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No Image" class="card-image">
                        <?php endif; ?>
                        <div class="card-body">
                            <div class="card-title"><?= htmlspecialchars($item['name']) ?></div>
                            <p><small><?= htmlspecialchars($item['cuisine']) ?></small></p>
                            <p><?= htmlspecialchars(substr($item['description'], 0, 50)) ?>...</p>
                            <div class="card-price"><?= format_price($item['price']) ?></div>
                            <button class="btn btn-primary mt-2 add-to-cart-btn" data-id="<?= $item['id'] ?>"
                                style="width: 100%;">Add to Cart</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>

</html>