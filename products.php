<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

$search = $_GET['search'] ?? '';
$cat_id = $_GET['category_id'] ?? '';

$query = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($cat_id) {
    $query .= " AND category_id = ?";
    $params[] = $cat_id;
}

$query .= " ORDER BY name ASC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$products = $stmt->fetchAll();

$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll();

require 'includes/header.php';
?>
<div class="container">

<div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
    <h1 style="margin: 0;" data-lang-key="products">All Products</h1>
    
    <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
        <button class="btn" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;" onclick="alert('Simulated 3D Virtual Showroom:\n\nIn production, this would launch a WebGL-powered 3D shopping environment where you can walk through a virtual storefront using your mouse or VR headset.')">🏬 3D Showroom</button>
        <form method="GET" id="searchForm" style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
        <div style="position: relative;">
            <input type="text" name="search" id="searchInput" placeholder="Search products..." class="form-control" value="<?php echo htmlspecialchars($search); ?>" style="width: 200px; padding: 0.5rem; padding-right: 2.5rem;" data-lang-key="search_placeholder">
            <button type="button" id="voiceBtn" onclick="startVoiceSearch()" style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; font-size: 1.1rem; color: var(--text-muted);" title="Search by Voice">🎤</button>
        </div>
        <select name="category_id" class="form-control" style="width: auto; padding: 0.5rem;">
            <option value="" data-lang-key="all_cats">All Categories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $cat_id == $c['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($c['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary" style="padding: 0.5rem 1rem;" data-lang-key="filter">Filter</button>
        <?php if ($search || $cat_id): ?>
            <a href="products.php" class="btn" style="padding: 0.5rem 1rem;">Clear</a>
        <?php endif; ?>
    </form>
    </div>
</div>

<!-- Image Drag-and-Drop Search -->
<div id="dropzone" style="border: 2px dashed var(--border-color); border-radius: 12px; padding: 1.25rem; text-align: center; margin-bottom: 2rem; cursor: pointer; transition: all 0.3s;" ondragover="event.preventDefault(); this.style.borderColor='var(--accent)'; this.style.background='rgba(168,85,247,0.05)';" ondragleave="this.style.borderColor='var(--border-color)'; this.style.background='transparent';" ondrop="event.preventDefault(); this.style.borderColor='var(--border-color)'; this.style.background='transparent'; alert('Simulated AI Visual Search:\n\nIn production, the dropped image would be analyzed by a computer vision model (like Google Vision AI or OpenAI CLIP) to find matching or visually similar products in the catalog.');">
    <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">📷 <strong>Drag & drop an image</strong> here to search for similar products</p>
</div>

<?php if (count($products) > 0): ?>
    <?php if (isLoggedIn() && isAdmin()): ?>
        <div style="display: flex; gap: 0.75rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
            <a href="admin/products.php" class="btn btn-primary" style="padding: 0.5rem 1.25rem; font-size: 0.9rem;">➕ Add New Product</a>
            <a href="admin/categories.php" class="btn" style="padding: 0.5rem 1.25rem; font-size: 0.9rem; border-color: var(--accent); color: var(--accent);">📂 Manage Categories</a>
        </div>
    <?php endif; ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 2rem;">
        <?php foreach ($products as $prod): ?>
            <div class="form-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column; position: relative;">
                <?php if (isLoggedIn() && isAdmin()): ?>
                    <form method="POST" action="admin/delete_product.php" onsubmit="return confirm('Permanently delete <?php echo htmlspecialchars(addslashes($prod['name'])); ?>?');" style="position: absolute; top: 0.5rem; right: 0.5rem; z-index: 10;">
                        <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                        <button type="submit" style="width: 30px; height: 30px; border-radius: 50%; background: rgba(239,68,68,0.9); color: white; border: none; cursor: pointer; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; box-shadow: 0 2px 8px rgba(0,0,0,0.3);" title="Delete Product">✕</button>
                    </form>
                <?php endif; ?>
                <img src="<?php echo htmlspecialchars($prod['image_url']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" style="width: 100%; height: 220px; object-fit: cover; border-bottom: 1px solid var(--border-color);">
                <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                    <h3 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($prod['name']); ?></h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1rem; flex: 1;"><?php echo htmlspecialchars(substr($prod['description'], 0, 60)) . '...'; ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span class="price-tag" data-price-usd="<?php echo $prod['price']; ?>" style="color: var(--accent); font-weight: 700; font-size: 1.2rem;">$<?php echo number_format($prod['price'], 2); ?></span>
                        <a href="product_detail.php?id=<?php echo $prod['id']; ?>" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;" data-lang-key="details">Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="form-card" style="text-align: center;">
        <h3>No products found.</h3>
        <p style="color: var(--text-muted); margin-top: 1rem;">Try adjusting your filters or check back later.</p>
    </div>
<?php endif; ?>

</div>
<?php require 'includes/footer.php'; ?>
