<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_admin();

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

    // Image Upload
    $image = '';
    $upload_dir = '../../assets/images/';

    // Ensure upload directory exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_filename = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_filename)) {
                $image = $new_filename;
            } else {
                $error = "Failed to upload image. Please check folder permissions for assets/images.";
            }
        } else {
            $error = "Invalid file type. Allowed: jpg, jpeg, png, gif.";
        }
    }

    if (empty($error)) {
        try {
            $sql = "INSERT INTO menu_items (name, description, price, category_id, cuisine, image, is_available) VALUES (?, ?, ?, ?, ?, ?, 1)";
            $stmt = $pdo->prepare($sql);

            if ($stmt->execute([$name, $description, $price, $category_id, $cuisine, $image])) {
                // Success: Redirect to dashboard to see the new item
                redirect('dashboard.php?success=1');
            } else {
                $errorInfo = $stmt->errorInfo();
                $error = "Database insertion failed: " . ($errorInfo[2] ?? "Unknown error");
            }
        } catch (PDOException $e) {
            $error = "SQL Error: " . $e->getMessage();
        } catch (Exception $e) {
            $error = "General Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Menu Item</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>

<body>
    <div class="dashboard-container">
        <?php include '../../includes/admin_sidebar.php'; ?>

        <div class="main-content">
            <h1>Add New Menu Item</h1>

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
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" class="form-control">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>">
                                    <?= $cat['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cuisine</label>
                        <input type="text" name="cuisine" class="form-control" placeholder="e.g. Italian, Chinese">
                    </div>
                    <div class="form-group">
                        <label>Price</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Image</label>
                        <input type="file" name="image" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Add Item</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>