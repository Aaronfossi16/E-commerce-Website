<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../products.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $id = (int)$_POST['product_id'];
    
    try {
        // Delete associated order_items first
        $pdo->prepare("DELETE FROM order_items WHERE product_id = ?")->execute([$id]);
        // Delete reviews
        $pdo->prepare("DELETE FROM reviews WHERE product_id = ?")->execute([$id]);
        // Delete wishlist entries
        $pdo->prepare("DELETE FROM wishlist WHERE product_id = ?")->execute([$id]);
        // Delete questions
        $pdo->prepare("DELETE FROM product_questions WHERE product_id = ?")->execute([$id]);
        // Delete the product
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
        
        logActivity($pdo, $_SESSION['user_id'], 'Deleted product #' . $id);
    } catch(PDOException $e) {
        // Silently fail
    }
}

redirect('../products.php');
