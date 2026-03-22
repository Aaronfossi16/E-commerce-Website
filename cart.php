<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;

$free_shipping_threshold = 100.00;
$progress = min(100, ($total / $free_shipping_threshold) * 100);
$remaining = max(0, $free_shipping_threshold - $total);

require 'includes/header.php';
?>
<div class="container">

<h1 style="margin-bottom: 2rem;" data-lang-key="cart">Your Shopping Cart</h1>

<?php if (empty($cart)): ?>
    <div class="form-card" style="text-align: center;">
        <h3>Your cart is empty</h3>
        <p style="color: var(--text-muted); margin: 1rem 0 2rem;">Looks like you haven't added anything yet.</p>
        <a href="products.php" class="btn btn-primary">Continue Shopping</a>
    </div>
<?php else: ?>
    <div style="display: flex; flex-wrap: wrap; gap: 2rem;">
        <div style="flex: 2; min-width: 300px;">
            <?php foreach ($cart as $id => $item): ?>
                <?php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; ?>
                <div class="form-card" style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem; padding: 1rem;">
                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
                    <div style="flex: 1;">
                        <h4 style="margin-bottom: 0.25rem;"><?php echo htmlspecialchars($item['name']); ?></h4>
                        <p style="color: var(--accent); font-weight: 600;">
                            <span class="price-tag" data-price-usd="<?php echo $item['price']; ?>">$<?php echo number_format($item['price'], 2); ?></span>
                        </p>
                    </div>
                    <form action="cart_action.php" method="POST" style="display: flex; align-items: center; gap: 0.5rem;">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="product_id" value="<?php echo $id; ?>">
                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="form-control" style="width: 70px; padding: 0.4rem;">
                        <button type="submit" class="btn" style="padding: 0.4rem 0.8rem;">Update</button>
                    </form>
                    <a href="cart_action.php?action=remove&product_id=<?php echo $id; ?>" class="btn btn-danger" style="padding: 0.4rem 0.8rem;">&times;</a>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div style="flex: 1; min-width: 250px;">
            <!-- Micro-animation Free Shipping Bar -->
            <div class="form-card" style="margin-bottom: 2rem; padding: 1.5rem;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-weight: 500;">
                    <?php if ($remaining > 0): ?>
                        <span>Add $<?php echo number_format($remaining, 2); ?> more to unlock <strong style="color: var(--accent);">Free Priority Shipping</strong></span>
                    <?php else: ?>
                        <span style="color: var(--success);">🎉 You've unlocked Free Priority Shipping!</span>
                    <?php endif; ?>
                </div>
                <div style="width: 100%; height: 10px; background: rgba(0,0,0,0.4); border-radius: 999px; overflow: hidden;">
                    <div style="width: <?php echo $progress; ?>%; height: 100%; background: var(--gradient-primary); border-radius: 999px; transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);"></div>
                </div>
            </div>
            
            <div class="form-card" style="position: sticky; top: 100px;">
                <h3 style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem;">Order Summary</h3>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span>Subtotal</span>
                    <span class="price-tag" data-price-usd="<?php echo $total; ?>">$<?php echo number_format($total, 2); ?></span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                    <span>Shipping</span>
                    <span>Free</span>
                </div>
                <div style="display: flex; justify-content: space-between; margin-bottom: 2rem; border-top: 1px solid var(--border-color); padding-top: 1rem; font-size: 1.25rem; font-weight: 700;">
                    <span>Total</span>
                    <span style="color: var(--accent);">
                        <span class="price-tag" data-price-usd="<?php echo $total; ?>">$<?php echo number_format($total, 2); ?></span>
                    </span>
                </div>
                <a href="checkout.php" class="btn btn-primary" style="width: 100%; text-align: center;" data-lang-key="buy_now">Proceed to Checkout</a>
            </div>
        </div>
    </div>
<?php endif; ?>

</div>
<?php require 'includes/footer.php'; ?>
