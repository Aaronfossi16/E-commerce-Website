<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$product_id = (int)($_GET['id'] ?? 0);
$action = $_GET['action'] ?? 'add';

if ($product_id) {
    if ($action === 'add') {
        try {
            $stmt = $pdo->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)");
            $stmt->execute([$_SESSION['user_id'], $product_id]);
        } catch (PDOException $e) {}
    } elseif ($action === 'remove') {
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$_SESSION['user_id'], $product_id]);
    }
}

// Redirect back to referring page or wishlist
$ref = $_SERVER['HTTP_REFERER'] ?? 'wishlist.php';
redirect($ref);
