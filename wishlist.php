<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$share_id = $_GET['share_id'] ?? null;

if (!isLoggedIn() && !$share_id) {
    redirect('login.php');
}

$target_user_id = $share_id ? (int)$share_id : $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT p.* FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ?");
$stmt->execute([$target_user_id]);
$wishlist = $stmt->fetchAll();

$shared_user = null;
if ($share_id) {
    $uStmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
    $uStmt->execute([$target_user_id]);
    $shared_user = $uStmt->fetchColumn();
}

require 'includes/header.php';
?>
<div class="container">

<div style="max-width: 1000px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 2rem;">
        <h1 style="margin: 0;"><?php echo $shared_user ? htmlspecialchars($shared_user) . "'s Wishlist" : "My Wishlist"; ?></h1>
        <div style="display: flex; gap: 1rem;">
            <?php if (!$share_id): ?>
                <button class="btn" style="padding: 0.5rem 1rem; border-color: var(--accent); color: var(--accent);" onclick="prompt('Here is your public sharing link:', 'http://localhost/PHP/Introduction/MyStore/wishlist.php?share_id=<?php echo $_SESSION['user_id']; ?>')">Share Wishlist</button>
            <?php endif; ?>
            <a href="products.php" class="btn btn-primary" style="padding: 0.5rem 1rem;">Continue Shopping</a>
        </div>
    </div>

<?php if (count($wishlist) > 0): ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
        <?php foreach ($wishlist as $prod): ?>
            <div class="form-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
                <img src="<?php echo htmlspecialchars($prod['image_url']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" style="width: 100%; height: 220px; object-fit: cover; border-bottom: 1px solid var(--border-color);">
                <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                    <h3 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($prod['name']); ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem; flex: 1;"><?php echo htmlspecialchars(substr($prod['description'], 0, 60)) . '...'; ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                        <span style="color: var(--accent); font-weight: 700; font-size: 1.2rem;">$<?php echo number_format($prod['price'], 2); ?></span>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="product_detail.php?id=<?php echo $prod['id']; ?>" class="btn btn-primary" style="flex: 1; padding: 0.5rem; text-align: center;">Details</a>
                        <?php if (!$share_id): ?>
                            <a href="wishlist_action.php?action=remove&id=<?php echo $prod['id']; ?>" class="btn btn-danger" style="padding: 0.5rem; width: 40px; text-align: center;" title="Remove">&times;</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="form-card" style="text-align: center;">
        <h3>Your wishlist is empty.</h3>
        <p style="color: var(--text-muted); margin-top: 1rem;">Save items you like and they will appear here.</p>
        <a href="products.php" class="btn btn-primary" style="margin-top: 1rem;">Shop Now</a>
    </div>
<?php endif; ?>

</div>
<?php require 'includes/footer.php'; ?>
