<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Handle clear all orders
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_orders'])) {
    if (!isAdmin()) {
        die("Unauthorized. Admin access required to delete order history.");
    }
    try {
        $pdo->beginTransaction();
        // Delete order items first (foreign key)
        $stmt = $pdo->prepare("DELETE oi FROM order_items oi INNER JOIN orders o ON oi.order_id = o.id WHERE o.user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        // Delete orders
        $stmt = $pdo->prepare("DELETE FROM orders WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $pdo->commit();
    } catch(PDOException $e) {
        $pdo->rollBack();
    }
    redirect('orders.php');
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

require 'includes/header.php';
?>

<?php if (isset($_GET['ordered']) && $_GET['ordered'] == '1'): ?>
    <!-- Phase 10: Refined Delivery Animation Overlay -->
    <div id="deliveryOverlay" class="delivery-overlay" style="display: flex;">
        <div class="highway"></div>
        <div class="scene-container">
            <div class="delivery-scene">
                <span class="delivery-box">📦</span>
                <span class="delivery-truck">🚚</span>
            </div>
        </div>
        <div class="delivery-msg">
            <h2>Package Loaded!</h2>
            <p style="font-size: 1.1rem; opacity: 0.9; margin-top: 0.5rem;">Dispatching via TFAC Express Highway...</p>
        </div>
        
        <script>
            // Animation sequence: 
            // 0-1.5s: Box falls into truck
            // 2s: Truck drives away (highway speeds up)
            // 5.5s: Fade out
            setTimeout(() => {
                const overlay = document.getElementById('deliveryOverlay');
                overlay.style.transition = 'opacity 1s ease';
                overlay.style.opacity = '0';
                setTimeout(() => {
                    overlay.style.display = 'none';
                    const url = new URL(window.location);
                    url.searchParams.delete('ordered');
                    window.history.replaceState({}, '', url);
                }, 1000);
            }, 5500);
        </script>
    </div>
<?php endif; ?>

<div class="container">

<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
    <h1 style="margin: 0;" data-lang-key="order_history">My Orders</h1>
    <?php if (count($orders) > 0 && isAdmin()): ?>
        <form method="POST" onsubmit="return confirm('ADMIN ACTION: Are you sure you want to permanently delete ALL order history for this account? This cannot be undone.');">
            <input type="hidden" name="clear_orders" value="1">
            <button type="submit" class="btn" style="border-color: #ef4444; color: #ef4444; padding: 0.5rem 1rem; font-size: 0.85rem;">
                🗑️ Clear All History (Admin Only)
            </button>
        </form>
    <?php endif; ?>
</div>

<?php if (count($orders) > 0): ?>
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        <?php foreach ($orders as $order): ?>
            <div class="form-card" style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 style="margin-bottom: 0.5rem;">Order #<?php echo $order['id']; ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Placed on: <?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></p>
                </div>
                <div style="text-align: right;">
                    <p style="font-size: 1.25rem; font-weight: 700; color: var(--accent);">
                        <span class="price-tag" data-price-usd="<?php echo $order['total_price']; ?>">$<?php echo number_format($order['total_price'], 2); ?></span>
                    </p>
                    <span style="display: inline-block; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; margin-top: 0.5rem;
                        <?php echo $order['status'] === 'completed' ? 'background: rgba(16,185,129,0.2); color: #6EE7B7;' : 'background: rgba(59,130,246,0.2); color: #93C5FD;'; ?>
                    ">
                        <?php echo htmlspecialchars($order['status']); ?>
                    </span>
                    <div style="margin-top: 0.75rem;">
                        <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn" style="padding: 0.3rem 0.8rem; font-size: 0.85rem;" data-lang-key="details">View Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="form-card" style="text-align: center;">
        <h3>No orders found</h3>
        <p style="color: var(--text-muted); margin: 1rem 0 2rem;">You haven't placed any orders yet.</p>
        <a href="products.php" class="btn btn-primary">Start Shopping</a>
    </div>
<?php endif; ?>

</div>
<?php require 'includes/footer.php'; ?>
