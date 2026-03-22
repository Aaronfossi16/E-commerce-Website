<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('products.php');
}

// Fetch Reviews
$revStmt = $pdo->prepare("SELECT r.*, u.username FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.product_id = ? ORDER BY r.created_at DESC");
$revStmt->execute([$id]);
$reviews = $revStmt->fetchAll();

$avg_rating = 0;
if (count($reviews) > 0) {
    $sum = array_sum(array_column($reviews, 'rating'));
    $avg_rating = round($sum / count($reviews), 1);
}

// Check if in wishlist
$in_wishlist = false;
if (isLoggedIn()) {
    $wStmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $wStmt->execute([$_SESSION['user_id'], $id]);
    $in_wishlist = (bool)$wStmt->fetch();
}

require 'includes/header.php';
?>
<div class="container">

<a href="products.php" style="color: var(--text-muted); text-decoration: none; display: inline-block; margin-bottom: 2rem;">&larr; Back to Shop</a>

<div class="form-card" style="max-width: 900px; padding: 0; overflow: hidden; display: flex; flex-wrap: wrap;">
    <div style="flex: 1; min-width: 300px;">
        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; min-height: 400px;">
    </div>
    <div style="flex: 1; padding: 3rem; min-width: 300px; display: flex; flex-direction: column;">
        <span style="color: var(--accent-blue); font-size: 0.875rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></span>
        <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem; line-height: 1.2;"><?php echo htmlspecialchars($product['name']); ?></h1>
        
        <?php if (!empty($product['eco_label'])): ?>
            <span style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.25rem 0.75rem; background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3); border-radius: 999px; color: #10b981; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; margin-bottom: 1rem; width: fit-content;">
                🌱 <?php echo htmlspecialchars($product['eco_label']); ?>
            </span>
        <?php endif; ?>
        
        <div style="margin-bottom: 1rem; display: flex; gap: 0.5rem; align-items: center;">
            <span style="color: #FBBF24; font-size: 1.1rem;">★ <?php echo $avg_rating > 0 ? $avg_rating : 'New'; ?></span>
            <span style="color: var(--text-muted); font-size: 0.85rem;">(<?php echo count($reviews); ?> reviews)</span>
        </div>
        
        <p style="color: var(--accent); font-size: 2rem; font-weight: 700; margin-bottom: 1.5rem;">
            <span class="price-tag" data-price-usd="<?php echo $product['price']; ?>">$<?php echo number_format($product['price'], 2); ?></span>
        </p>
        
        <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 2rem; flex: 1;"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        
        <!-- Sticky Add to Cart for Mobile -->
        <div style="position: sticky; top: 1rem; background: rgba(11, 14, 20, 0.85); backdrop-filter: blur(15px); padding: 1.25rem; border-radius: 16px; border: 1px solid var(--border-color); box-shadow: 0 10px 30px rgba(0,0,0,0.6); z-index: 100; margin-bottom: 2rem;">
            <form action="cart_action.php" method="POST" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="form-control" style="width: 80px;" title="Quantity">
                <button type="submit" class="btn btn-primary" style="flex: 1; min-width: 150px; font-size: 1.1rem; padding: 1rem;" <?php echo $product['stock'] <= 0 ? 'disabled' : ''; ?> data-lang-key="<?php echo $product['stock'] > 0 ? 'add_to_cart' : 'out_of_stock'; ?>">
                    <?php echo $product['stock'] > 0 ? 'Add to Cart' : 'Out of Stock'; ?>
                </button>
                <button type="button" class="btn" style="padding: 1rem 1.5rem; font-weight: 600;" onclick="alert('Simulated Enterprise Feature:\n\nIf configured, this would launch Apple ARKit Quick Look or Google Scene Viewer to place the 3D asset of this product in your room.');">
                    🕶️ Try in AR
                </button>
            </form>
        </div>
        
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0;">
                <?php echo $product['stock']; ?> items in stock
            </p>
            <?php if (isLoggedIn()): ?>
                <a href="wishlist_action.php?id=<?php echo $product['id']; ?>&action=<?php echo $in_wishlist ? 'remove' : 'add'; ?>" style="color: <?php echo $in_wishlist ? 'var(--danger)' : 'var(--text-muted)'; ?>; text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                    <?php echo $in_wishlist ? '♥ Remove from Wishlist' : '♡ Add to Wishlist'; ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Product Digital Passport -->
<div class="form-card" style="max-width: 900px; margin-top: 1.5rem; background: linear-gradient(135deg, rgba(16,185,129,0.05) 0%, rgba(99,102,241,0.05) 100%);">
    <h3 style="margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">🌍 Product Digital Passport</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.75rem;">
        <div style="background: rgba(0,0,0,0.12); padding: 0.75rem; border-radius: 8px;">
            <p style="color: var(--text-muted); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.15rem;">Origin</p>
            <p style="font-weight: 600; font-size: 0.85rem; margin: 0;">Ethically Sourced</p>
        </div>
        <div style="background: rgba(0,0,0,0.12); padding: 0.75rem; border-radius: 8px;">
            <p style="color: var(--text-muted); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.15rem;">Materials</p>
            <p style="font-weight: 600; font-size: 0.85rem; margin: 0;"><?php echo !empty($product['eco_label']) ? htmlspecialchars($product['eco_label']) : 'Standard'; ?></p>
        </div>
        <div style="background: rgba(0,0,0,0.12); padding: 0.75rem; border-radius: 8px;">
            <p style="color: var(--text-muted); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.15rem;">Carbon</p>
            <p style="font-weight: 600; font-size: 0.85rem; margin: 0; color: var(--success);"><?php echo rand(1,5); ?>.<?php echo rand(0,9); ?> kg CO₂</p>
        </div>
        <div style="background: rgba(0,0,0,0.12); padding: 0.75rem; border-radius: 8px;">
            <p style="color: var(--text-muted); font-size: 0.65rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.15rem;">ID</p>
            <p style="font-weight: 600; font-size: 0.85rem; margin: 0; font-family: monospace;">TFAC-<?php echo str_pad($product['id'], 5, '0', STR_PAD_LEFT); ?></p>
        </div>
    </div>
</div>

<div class="form-card" style="max-width: 900px; margin-top: 1.5rem;">
    <h2 style="margin-bottom: 1.5rem;">Customer Reviews</h2>
    
    <?php if (isLoggedIn()): ?>
        <form action="review_action.php" method="POST" style="margin-bottom: 2rem; background: rgba(0,0,0,0.1); padding: 1.5rem; border-radius: 8px;">
            <h4 style="margin-bottom: 1rem;">Write a Review</h4>
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <div class="form-group" style="margin-bottom: 1rem;">
                <label class="form-label">Rating</label>
                <select name="rating" class="form-control" style="width: 150px;">
                    <option value="5">5 - Excellent</option>
                    <option value="4">4 - Good</option>
                    <option value="3">3 - Average</option>
                    <option value="2">2 - Poor</option>
                    <option value="1">1 - Terrible</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 1rem;">
                <label class="form-label">Comment</label>
                <textarea name="comment" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Review</button>
        </form>
    <?php else: ?>
        <div class="alert alert-error" style="background: rgba(255,255,255,0.05); color: var(--text-muted); border: none;">
            Please <a href="login.php" style="color: var(--accent);">log in</a> to write a review.
        </div>
    <?php endif; ?>

    <?php if (count($reviews) > 0): ?>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <?php foreach ($reviews as $rev): ?>
                <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 1rem; margin-bottom: 0.5rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <strong style="color: var(--text-main);"><?php echo htmlspecialchars($rev['username']); ?></strong>
                        <span style="color: #FBBF24;">★ <?php echo $rev['rating']; ?>/5</span>
                    </div>
                    <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 0.5rem;"><?php echo nl2br(htmlspecialchars($rev['comment'])); ?></p>
                    <small style="color: rgba(255,255,255,0.3);"><?php echo date('M d, Y', strtotime($rev['created_at'])); ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="color: var(--text-muted);">No reviews yet. Be the first to review this product!</p>
    <?php endif; ?>
</div>

</div>
<?php require 'includes/footer.php'; ?>
