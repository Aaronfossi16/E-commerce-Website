<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? 0;
    $question = trim($_POST['question'] ?? '');
    
    if ($product_id && $question) {
        $stmt = $pdo->prepare("INSERT INTO product_questions (product_id, user_id, question) VALUES (?, ?, ?)");
        $stmt->execute([$product_id, $_SESSION['user_id'], $question]);
    }
    redirect('product_detail.php?id=' . $product_id);
}
