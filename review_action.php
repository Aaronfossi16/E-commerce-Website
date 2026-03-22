<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

$product_id = (int)$_POST['product_id'];
$rating = (int)$_POST['rating'];
$comment = trim($_POST['comment'] ?? '');

if ($product_id && $rating >= 1 && $rating <= 5) {
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, product_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $product_id, $rating, $comment]);
}

redirect("product_detail.php?id=$product_id");
