<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$action = $_GET['action'] ?? 'list';
$edit_id = $_GET['id'] ?? 0;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $cat = (int)($_POST['category_id'] ?? 1);
    $img = trim($_POST['image_url'] ?? '');

    if (isset($_POST['add'])) {
        $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, stock, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$cat, $name, $desc, $price, $stock, $img])) {
            $success = "Product added.";
            $action = 'list';
        } else {
            $error = "Failed to add product.";
        }
    } elseif (isset($_POST['edit'])) {
        $stmt = $pdo->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, stock=?, image_url=? WHERE id=?");
        if ($stmt->execute([$cat, $name, $desc, $price, $stock, $img, $_POST['edit_id']])) {
            $success = "Product updated.";
            $action = 'list';
        } else {
            $error = "Failed to update product.";
        }
    } elseif (isset($_POST['delete_id'])) {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$_POST['delete_id']]);
        $success = "Product deleted.";
    }
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();

$productToEdit = null;
if ($action === 'edit' && $edit_id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$edit_id]);
    $productToEdit = $stmt->fetch();
    if (!$productToEdit) {
        $action = 'list';
    }
}

$catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $catStmt->fetchAll();

require '../includes/header.php';
?>

<!-- Premium Admin Header -->
<div style="margin-bottom: 2.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem; background: rgba(168,85,247,0.05); padding: 1.5rem; border-radius: 20px; border: 1px solid rgba(168,85,247,0.1);">
    <div>
        <h1 style="margin: 0; font-size: 2.2rem; font-weight: 800;" class="text-gradient">Product Inventory</h1>
        <p style="color: var(--text-muted); margin: 0.35rem 0 0; font-weight: 500;">Manage your store's physical and digital assets</p>
    </div>
    <div style="display: flex; gap: 1rem;">
        <a href="?action=add" class="btn btn-primary" style="padding: 0.7rem 1.5rem; font-weight: 700;">➕ Add New Product</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 260px 1fr; gap: 2.5rem; align-items: start;">
    <!-- Shared Admin Sidebar -->
    <?php 
    $currentPage = 'products';
    require '../includes/admin_sidebar.php'; 
    ?>
    
    <!-- Main Content -->
    <div style="flex: 1;">
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($action === 'add' || $action === 'edit'): ?>
            <div class="form-card" style="padding: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2 style="margin:0;"><?php echo $action === 'edit' ? '🛠️ Edit Product' : '➕ Add New Product'; ?></h2>
                    <a href="?action=list" style="color: var(--text-muted); text-decoration: none;">&times; Close</a>
                </div>
                <form method="POST">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="edit_id" value="<?php echo $productToEdit['id']; ?>">
                    <?php endif; ?>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($productToEdit['name'] ?? ''); ?>" placeholder="e.g., Cyberpunk Sneakers">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control">
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo (($productToEdit['category_id'] ?? 1) == $c['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($c['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo htmlspecialchars($productToEdit['price'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Stock Quantity</label>
                            <input type="number" name="stock" class="form-control" required value="<?php echo htmlspecialchars($productToEdit['stock'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="form-group" style="margin-top: 1.5rem;">
                        <label class="form-label">Image URL</label>
                        <input type="text" name="image_url" class="form-control" value="<?php echo htmlspecialchars($productToEdit['image_url'] ?? 'https://via.placeholder.com/400x300?text=Product'); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Product Description</label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Describe the features and specs..."><?php echo htmlspecialchars($productToEdit['description'] ?? ''); ?></textarea>
                    </div>
                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <button type="submit" name="<?php echo $action; ?>" class="btn btn-primary" style="padding: 1rem;" data-lang-key="save_changes"><?php echo $action === 'edit' ? 'Update Product' : 'Save Product'; ?></button>
                        <a href="?action=list" class="btn" style="padding: 1rem;">Cancel</a>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="form-card" style="padding: 0; overflow: hidden; border: 1px solid var(--border-color);">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: rgba(255,255,255,0.03);">
                            <th style="padding: 1.25rem;">Product Details</th>
                            <th style="padding: 1.25rem;">Price</th>
                            <th style="padding: 1.25rem;">Stock</th>
                            <th style="padding: 1.25rem; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                        <tr style="border-top: 1px solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.01)'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 1.25rem;">
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <img src="<?php echo htmlspecialchars($p['image_url']); ?>" style="width: 50px; height: 50px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border-color);">
                                    <div>
                                        <div style="font-weight: 600; color: var(--text-main);"><?php echo htmlspecialchars($p['name']); ?></div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">ID: #<?php echo $p['id']; ?></div>
                                    </div>
                                </div>
                            </td>
                            <td style="padding: 1.25rem;">
                                <span style="font-weight: 700; color: var(--success);">$<?php echo number_format($p['price'], 2); ?></span>
                            </td>
                            <td style="padding: 1.25rem;">
                                <span style="padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.75rem; font-weight: 700; background: <?php echo $p['stock'] <= 5 ? 'rgba(239,68,68,0.1)' : 'rgba(16,185,129,0.1)'; ?>; color: <?php echo $p['stock'] <= 5 ? '#ef4444' : '#10b981'; ?>;">
                                    <?php echo $p['stock']; ?> in stock
                                </span>
                            </td>
                            <td style="padding: 1.25rem; text-align: right;">
                                <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                    <a href="?action=edit&id=<?php echo $p['id']; ?>" class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; border-color: var(--accent); color: var(--accent);">Edit</a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                                        <input type="hidden" name="delete_id" value="<?php echo $p['id']; ?>">
                                        <button type="submit" class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; border-color: var(--danger); color: var(--danger);">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
