<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

$keyword = $_GET['keyword'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$cuisine = $_GET['cuisine'] ?? '';
$category = $_GET['category'] ?? 'all';
$available_only = isset($_GET['available_only']) ? 1 : 0;

$sql = "SELECT menu_items.* FROM menu_items LEFT JOIN categories ON menu_items.category_id = categories.id WHERE 1=1";
$params = [];

if ($category && $category !== 'all') {
    $sql .= " AND categories.name = ?";
    $params[] = $category;
}

if ($keyword) {
    $sql .= " AND (menu_items.name LIKE ? OR menu_items.description LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}

if ($min_price) {
    $sql .= " AND price >= ?";
    $params[] = $min_price;
}

if ($max_price) {
    $sql .= " AND price <= ?";
    $params[] = $max_price;
}

if ($cuisine) {
    $sql .= " AND cuisine = ?";
    $params[] = $cuisine;
}

if ($available_only) {
    $sql .= " AND is_available = 1";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

if (empty($items)) {
    echo '<p>No items found matching your criteria.</p>';
    exit;
}

foreach ($items as $item): ?>
    <div class="card">
        <?php if ($item['image']): ?>
            <img src="../../assets/images/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>"
                class="card-image">
        <?php else: ?>
            <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No Image" class="card-image">
        <?php endif; ?>
        <div class="card-body">
            <div class="card-title">
                <?= htmlspecialchars($item['name']) ?>
            </div>
            <p><small>
                    <?= htmlspecialchars($item['cuisine']) ?>
                </small></p>
            <p>
                <?= htmlspecialchars(substr($item['description'], 0, 50)) ?>...
            </p>
            <div class="card-price">
                <?= format_price($item['price']) ?>
            </div>
            <button class="btn btn-primary mt-2 add-to-cart-btn" data-id="<?= $item['id'] ?>" style="width: 100%;">Add to
                Cart</button>
        </div>
    </div>
<?php endforeach; ?>