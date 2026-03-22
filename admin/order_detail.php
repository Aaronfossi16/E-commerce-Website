<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $id]);
}

$stmt = $pdo->prepare("SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();

if (!$order) {
    redirect('orders.php');
}

$itemStmt = $pdo->prepare("SELECT oi.*, p.name, p.image_url FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$itemStmt->execute([$id]);
$items = $itemStmt->fetchAll();

require '../includes/header.php';
?>

<div style="display: flex; gap: 2rem;">
    <!-- Sidebar -->
    <div style="width: 250px; flex-shrink: 0;">
        <div class="form-card" style="padding: 1.5rem;">
            <h3 style="margin-bottom: 1.5rem; color: var(--accent-blue);">Admin Navigation</h3>
            <ul style="list-style: none;">
                <li style="margin-bottom: 0.5rem;"><a href="index.php" style="color: var(--text-main); text-decoration: none;">Dashboard</a></li>
                <li style="margin-bottom: 0.5rem;"><a href="categories.php" style="color: var(--text-main); text-decoration: none;">Manage Categories</a></li>
                <li style="margin-bottom: 0.5rem;"><a href="products.php" style="color: var(--text-main); text-decoration: none;">Manage Products</a></li>
                <li><a href="orders.php" style="color: var(--accent-blue); text-decoration: none; font-weight: 500;">Manage Orders</a></li>
            </ul>
        </div>
    </div>
    
    <!-- Main Content -->
    <div style="flex: 1;">
        <a href="orders.php" style="color: var(--text-muted); text-decoration: none; display: inline-block; margin-bottom: 1rem;">&larr; Back to All Orders</a>
        
        <div class="form-card" style="max-width: 100%;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
                <div>
                    <h1 style="margin-bottom: 0.5rem;">Order #<?php echo $order['id']; ?></h1>
                    <p style="color: var(--text-muted); margin-bottom: 0.5rem;">Placed on <?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></p>
                    <p style="color: var(--text-main);">Customer: <strong><?php echo htmlspecialchars($order['username']); ?></strong> (<?php echo htmlspecialchars($order['email']); ?>)</p>
                </div>
                
                <form method="POST" style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 8px; border: 1px solid var(--border-color);">
                    <label class="form-label" style="font-size: 0.85rem; margin-bottom: 0.5rem;">Update Status</label>
                    <div style="display: flex; gap: 0.5rem;">
                        <input type="hidden" name="update_status" value="1">
                        <select name="status" class="form-control" style="padding: 0.4rem; height: auto;">
                            <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                        <button type="submit" class="btn btn-primary" style="padding: 0.4rem 1rem;">Save</button>
                    </div>
                </form>
            </div>

            <h3 style="margin-bottom: 1rem;">Items Purchased</h3>
            <table style="width: 100%; border-collapse: collapse; text-align: left; margin-bottom: 2rem;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border-color); background: rgba(255,255,255,0.02);">
                        <th style="padding: 1rem;">Product</th>
                        <th style="padding: 1rem;">Price</th>
                        <th style="padding: 1rem;">Quantity</th>
                        <th style="padding: 1rem; text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr style="border-bottom: 1px solid var(--border-color);">
                        <td style="padding: 1rem; display: flex; align-items: center; gap: 1rem;">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                            <span><?php echo htmlspecialchars($item['name']); ?> <small style="color: var(--text-muted);">(ID: <?php echo $item['product_id']; ?>)</small></span>
                        </td>
                        <td style="padding: 1rem;">$<?php echo number_format($item['price'], 2); ?></td>
                        <td style="padding: 1rem;"><?php echo $item['quantity']; ?></td>
                        <td style="padding: 1rem; text-align: right; font-weight: 600; color: var(--text-main);">$<?php echo number_format($item['quantity'] * $item['price'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700;">
                <span>Total Revenue</span>
                <span style="color: var(--success);">$<?php echo number_format($order['total_price'], 2); ?></span>
            </div>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
