<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $_SESSION['user_id']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('orders.php');
}

$itemStmt = $pdo->prepare("SELECT oi.*, p.name, p.image_url FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$itemStmt->execute([$id]);
$items = $itemStmt->fetchAll();

require 'includes/header.php';
?>
<div class="container">

<a href="orders.php" style="color: var(--text-muted); text-decoration: none; display: inline-block; margin-bottom: 2rem;">&larr; Back to Orders</a>

<div class="form-card" style="max-width: 800px;">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        <div>
            <h1 style="margin-bottom: 0.5rem;">Order #<?php echo $order['id']; ?></h1>
            <p style="color: var(--text-muted);">Placed on <?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></p>
        </div>
        <span style="display: inline-block; padding: 0.4rem 1rem; border-radius: 999px; font-weight: 600; text-transform: uppercase; font-size: 0.85rem;
            <?php echo $order['status'] === 'completed' ? 'background: rgba(16,185,129,0.2); color: #6EE7B7;' : 'background: rgba(59,130,246,0.2); color: #93C5FD;'; ?>
        ">
            <?php echo htmlspecialchars($order['status']); ?>
        </span>
    </div>

    <h3 style="margin-bottom: 1rem;">Items</h3>
    <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
        <?php foreach ($items as $item): ?>
            <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: rgba(255,255,255,0.03); border: 1px solid var(--border-color); border-radius: 8px;">
                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                <div style="flex: 1;">
                    <h4 style="margin-bottom: 0.25rem;"><a href="product_detail.php?id=<?php echo $item['product_id']; ?>" style="color: var(--text-main); text-decoration: none;"><?php echo htmlspecialchars($item['name']); ?></a></h4>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Qty: <?php echo $item['quantity']; ?> &times; $<?php echo number_format($item['price'], 2); ?></p>
                </div>
                <div style="text-align: right; font-weight: 600; color: var(--accent);">
                    $<?php echo number_format($item['quantity'] * $item['price'], 2); ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700; border-top: 1px solid var(--border-color); padding-top: 1rem;">
        <span>Order Total</span>
        <span style="color: var(--accent);">$<?php echo number_format($order['total_price'], 2); ?></span>
    </div>
</div>

<!-- Live Delivery Tracking Simulation -->
<div class="form-card" style="max-width: 800px; margin-top: 1.5rem; padding: 1.5rem;">
    <h3 style="margin-bottom: 1rem;">📍 Delivery Timeline</h3>
    <div style="display: flex; gap: 0; overflow: hidden;">
        <?php
        $steps = ['Order Placed', 'Processing', 'Shipped', 'Out for Delivery', 'Delivered'];
        $currentStep = $order['status'] === 'completed' ? 5 : ($order['status'] === 'shipped' ? 3 : 2);
        foreach ($steps as $i => $step):
            $done = ($i + 1) <= $currentStep;
        ?>
            <div style="flex: 1; text-align: center; position: relative;">
                <div style="width: 28px; height: 28px; border-radius: 50%; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; <?php echo $done ? 'background: var(--gradient-primary); color: white;' : 'background: rgba(255,255,255,0.1); color: var(--text-muted);'; ?>">
                    <?php echo $done ? '✓' : ($i + 1); ?>
                </div>
                <p style="font-size: 0.65rem; margin-top: 0.35rem; color: <?php echo $done ? 'var(--accent)' : 'var(--text-muted)'; ?>;"><?php echo $step; ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <button class="btn" style="width: 100%; margin-top: 1rem; padding: 0.5rem; font-size: 0.85rem;" onclick="alert('Simulated Real-Time Delivery Map:\n\nIn production, this would display a live Uber-style GPS map showing your courier\'s exact location and estimated arrival time.')">
        🗺️ View Live Tracking Map
    </button>
</div>

<!-- Self-Service Portal -->
<div class="form-card" style="max-width: 800px; margin-top: 1.5rem; padding: 1.5rem;">
    <h3 style="margin-bottom: 1rem;">🛠️ Self-Service Actions</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 0.75rem;">
        <button class="btn" style="padding: 0.6rem; font-size: 0.85rem;" onclick="alert('Return Request Initiated!\n\nIn a production store, this would create a return label and email it to you. A courier would be scheduled for pickup within 48 hours.')">
            🔄 Request Return
        </button>
        <button class="btn" style="padding: 0.6rem; font-size: 0.85rem;" onclick="alert('Address Change:\n\nIn production, this would let you update the shipping address if the order hasn\'t been dispatched yet.')">
            📮 Change Address
        </button>
        <button class="btn" style="padding: 0.6rem; font-size: 0.85rem;" onclick="alert('Damage Report Filed!\n\nYour case #<?php echo rand(10000,99999); ?> has been created. In production, you would upload photos and get a replacement shipped within 24 hours.')">
            ⚠️ Report Damage
        </button>
        <a href="https://wa.me/237600000000?text=Hi+TFAC+Store,+I+need+help+with+Order+%23<?php echo $order['id']; ?>" target="_blank" class="btn" style="padding: 0.6rem; font-size: 0.85rem; text-decoration: none; text-align: center;">
            💬 WhatsApp Support
        </a>
    </div>
</div>

</div>
<?php require 'includes/footer.php'; ?>
