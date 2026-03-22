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

    if (isset($_POST['add'])) {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        if ($stmt->execute([$name, $desc])) {
            $success = "Category added.";
            $action = 'list';
        } else {
            $error = "Failed to add category.";
        }
    } elseif (isset($_POST['edit'])) {
        $stmt = $pdo->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
        if ($stmt->execute([$name, $desc, $_POST['edit_id']])) {
            $success = "Category updated.";
            $action = 'list';
        } else {
            $error = "Failed to update category.";
        }
    } elseif (isset($_POST['delete_id'])) {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$_POST['delete_id']]);
        $success = "Category deleted.";
    }
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll();

$catToEdit = null;
if ($action === 'edit' && $edit_id) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$edit_id]);
    $catToEdit = $stmt->fetch();
    if (!$catToEdit) {
        $action = 'list';
    }
}

require '../includes/header.php';
?>

<!-- Premium Admin Header -->
<div style="margin-bottom: 2.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem; background: rgba(168,85,247,0.05); padding: 1.5rem; border-radius: 20px; border: 1px solid rgba(168,85,247,0.1);">
    <div>
        <h1 style="margin: 0; font-size: 2.2rem; font-weight: 800;" class="text-gradient">Category Map</h1>
        <p style="color: var(--text-muted); margin: 0.35rem 0 0; font-weight: 500;">Organize your products into logical collections</p>
    </div>
    <div style="display: flex; gap: 1rem;">
        <a href="?action=add" class="btn btn-primary" style="padding: 0.7rem 1.5rem; font-weight: 700;">➕ Add Category</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 260px 1fr; gap: 2.5rem; align-items: start;">
    <!-- Shared Admin Sidebar -->
    <?php 
    $currentPage = 'categories';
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
            <div class="form-card" style="max-width: 600px; padding: 2rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                    <h2 style="margin:0;"><?php echo $action === 'edit' ? '🛠️ Edit Category' : '➕ Add New Category'; ?></h2>
                    <a href="?action=list" style="color: var(--text-muted); text-decoration: none;">&times; Close</a>
                </div>
                <form method="POST">
                    <?php if ($action === 'edit'): ?>
                        <input type="hidden" name="edit_id" value="<?php echo $catToEdit['id']; ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($catToEdit['name'] ?? ''); ?>" placeholder="e.g., Digital Assets">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Briefly describe what goes into this category..."><?php echo htmlspecialchars($catToEdit['description'] ?? ''); ?></textarea>
                    </div>
                    <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                        <button type="submit" name="<?php echo $action; ?>" class="btn btn-primary" style="flex: 1; padding: 1rem;"><?php echo $action === 'edit' ? 'Update Category' : 'Save Category'; ?></button>
                        <a href="?action=list" class="btn" style="padding: 1rem;">Cancel</a>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="form-card" style="padding: 0; overflow: hidden; border: 1px solid var(--border-color);">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: rgba(255,255,255,0.03);">
                            <th style="padding: 1.25rem;">ID</th>
                            <th style="padding: 1.25rem;">Category Name</th>
                            <th style="padding: 1.25rem;">Description</th>
                            <th style="padding: 1.25rem; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $c): ?>
                        <tr style="border-top: 1px solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.01)'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 1.25rem; color: var(--text-muted); font-family: monospace;">#<?php echo $c['id']; ?></td>
                            <td style="padding: 1.25rem; font-weight: 600; color: var(--accent);"><?php echo htmlspecialchars($c['name']); ?></td>
                            <td style="padding: 1.25rem; color: var(--text-muted); font-size: 0.9rem;"><?php echo htmlspecialchars($c['description']); ?></td>
                            <td style="padding: 1.25rem; text-align: right;">
                                <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                    <a href="?action=edit&id=<?php echo $c['id']; ?>" class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; border-color: var(--accent); color: var(--accent);">Edit</a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this category? Associated products will be uncategorized.');">
                                        <input type="hidden" name="delete_id" value="<?php echo $c['id']; ?>">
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
