<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_admin();

$id = $_GET['id'] ?? null;
if (!$id)
    redirect('dashboard.php');

$stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item)
    redirect('dashboard.php');

$error = '';
$success = '';

// Fetch categories
$cats_stmt = $pdo->query("SELECT * FROM categories");
$categories = $cats_stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = clean_input($_POST['name']);
    $description = clean_input($_POST['description']);
    $price = clean_input($_POST['price']);
    $category_id = clean_input($_POST['category_id']);
    $cuisine = clean_input($_POST['cuisine']);
    $is_available = isset($_POST['is_available']) ? 1 : 0;

    $image_query_part = "";
    $params = [$name, $description, $price, $category_id, $cuisine, $is_available];

    // Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], '../../assets/images/' . $new_filename)) {
                $image_query_part = ", image = ?";
                $params[] = $new_filename;
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Invalid file type.";
        }
    }

    if (empty($error)) {
        $params[] = $id;
        $sql = "UPDATE menu_items SET name = ?, description = ?, price = ?, category_id = ?, cuisine = ?, is_available = ? $image_query_part WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute($params)) {
            $success = "Item updated successfully!";
            // Refresh item data
            $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
            $stmt->execute([$id]);
            $item = $stmt->fetch();
        } else {
            $error = "Database error.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu Item</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>
    <div class="dashboard-container">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <div class="main-content">
            <h1>Edit Menu Item</h1>

            <?php if ($error): ?>
                <div class="alert bg-danger mb-2 p-2 text-white">
                    <?= $error ?>
                </div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert bg-success mb-2 p-2 text-white">
                    <?= $success ?>
                </div>
            <?php endif; ?>

            <div class="card" style="padding: 20px; max-width: 600px;">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Item Name</label>
                        <input type="text" name="name" class="form-control"
                            value="<?= htmlspecialchars($item['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $item['category_id'] ? 'selected' : '' ?>>
                                    <?= $cat['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cuisine</label>
                        <input type="text" name="cuisine" class="form-control"
                            value="<?= htmlspecialchars($item['cuisine']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" step="0.01" name="price" class="form-control"
                            value="<?= htmlspecialchars($item['price']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control"
                            rows="4"><?= htmlspecialchars($item['description']) ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Current Image</label><br>
                        <?php if ($item['image']): ?>
                            <img src="../../assets/images/<?= htmlspecialchars($item['image']) ?>" width="100">
                        <?php else: ?>
                            <p>No image</p>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label>Change Image (Leave empty to keep current)</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="is_available" <?= $item['is_available'] ? 'checked' : '' ?>>
                            Available
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Item</button>
                    <a href="dashboard.php" class="btn btn-danger">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>