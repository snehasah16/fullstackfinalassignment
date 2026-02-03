<?php
require_once '../../config/db.php';
require_once '../../includes/functions.php';

require_admin();

$id = $_GET['id'] ?? null;
if ($id) {
    try {
        // Fetch image filename first
        $stmt = $pdo->prepare("SELECT image FROM menu_items WHERE id = ?");
        $stmt->execute([$id]);
        $item = $stmt->fetch();

        if ($item) {
            // Delete from DB
            $del_stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
            if ($del_stmt->execute([$id])) {
                // Delete file from server
                if (!empty($item['image'])) {
                    $file_path = '../../assets/images/' . $item['image'];
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                }
            }
        }
    } catch (Exception $e) {
        // Log error if needed, but continue to redirect
    }
}

redirect('dashboard.php');
?>