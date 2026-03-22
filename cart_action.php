<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$product_id = $_POST['product_id'] ?? $_GET['product_id'] ?? 0;

if ($action === 'add' && $product_id) {
    $qty = (int)($_POST['quantity'] ?? 1);
    
    // Check stock
    $stmt = $pdo->prepare("SELECT price, stock, name, image_url FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $prod = $stmt->fetch();
    
    if ($prod && $prod['stock'] >= $qty) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity'] += $qty;
        } else {
            $_SESSION['cart'][$product_id] = [
                'name' => $prod['name'],
                'price' => $prod['price'],
                'image_url' => $prod['image_url'],
                'quantity' => $qty
            ];
        }
    }
} elseif ($action === 'remove' && $product_id) {
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
} elseif ($action === 'update' && $product_id) {
    $qty = (int)($_POST['quantity'] ?? 1);
    if ($qty > 0) {
        $stmt = $pdo->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $prod = $stmt->fetch();
        if ($prod && $prod['stock'] >= $qty) {
            $_SESSION['cart'][$product_id]['quantity'] = $qty;
        }
    } else {
        unset($_SESSION['cart'][$product_id]);
    }
}

redirect('cart.php');
