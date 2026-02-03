<?php
session_start();
require_once '../../config/db.php';

$action = $_POST['action'] ?? '';
$id = $_POST['id'] ?? 0;

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$response = ['status' => 'error', 'message' => 'Invalid request'];

if ($action == 'add' && $id) {
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]++;
    } else {
        $_SESSION['cart'][$id] = 1;
    }
    $response = ['status' => 'success', 'message' => 'Item added'];
}

if ($action == 'remove' && $id) {
    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }
    $response = ['status' => 'success', 'message' => 'Item removed'];
}

if ($action == 'update' && $id) {
    $qty = max(1, intval($_POST['qty']));
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = $qty;
    }
    $response = ['status' => 'success', 'message' => 'Cart updated'];
}

echo json_encode($response);
?>