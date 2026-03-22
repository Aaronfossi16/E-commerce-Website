<?php
/**
 * Shared Admin Sidebar Component
 * Expects $currentPage to be set (e.g., 'dashboard', 'products', etc.)
 */
$sidebarItems = [
    'dashboard'  => ['label' => 'Dashboard',   'icon' => '📊', 'url' => 'index.php'],
    'products'   => ['label' => 'Products',    'icon' => '🛍️', 'url' => 'products.php'],
    'categories' => ['label' => 'Categories',  'icon' => '📂', 'url' => 'categories.php'],
    'orders'     => ['label' => 'Orders',      'icon' => '📦', 'url' => 'orders.php'],
    'users'      => ['label' => 'Users',       'icon' => '👥', 'url' => 'users.php'],
];

// Low stock check for the sidebar alert
try {
    $lowStockCount = $pdo->query("SELECT COUNT(*) FROM products WHERE stock <= 5")->fetchColumn();
    $lowStockList = $pdo->query("SELECT name, stock FROM products WHERE stock <= 5 ORDER BY stock ASC LIMIT 3")->fetchAll();
} catch(PDOException $e) {
    $lowStockCount = 0;
    $lowStockList = [];
}
?>

<div style="position: sticky; top: 100px;">
    <div class="form-card" style="padding: 1.5rem; background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.05);">
        <h3 style="margin: 0 0 1.5rem; font-size: 0.85rem; color: var(--accent); text-transform: uppercase; letter-spacing: 2px; font-weight: 800;">Navigation</h3>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
            <?php foreach ($sidebarItems as $key => $item): ?>
                <?php if ($currentPage === $key): ?>
                    <a href="<?php echo $item['url']; ?>" style="background: var(--gradient-primary); color: white; padding: 0.85rem 1.25rem; border-radius: 12px; text-decoration: none; font-weight: 700; display: flex; align-items: center; gap: 0.75rem; box-shadow: 0 10px 20px rgba(168,85,247,0.2);">
                        <span style="font-size: 1.2rem;"><?php echo $item['icon']; ?></span> <?php echo $item['label']; ?>
                    </a>
                <?php else: ?>
                    <a href="<?php echo $item['url']; ?>" class="admin-nav-item">
                        <span><?php echo $item['icon']; ?></span> <?php echo $item['label']; ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if ($lowStockCount > 0): ?>
        <div style="margin-top: 1.5rem; background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 18px; padding: 1.5rem; animation: pulseBorder 2s infinite;">
            <h4 style="color: #ef4444; margin: 0 0 1rem; font-size: 0.95rem; font-weight: 800; display: flex; align-items: center; gap: 0.5rem;">⚠️ Low Stock (<?php echo $lowStockCount; ?>)</h4>
            <div style="font-size: 0.85rem; display: flex; flex-direction: column; gap: 0.8rem;">
                <?php foreach ($lowStockList as $lsp): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="color: var(--text-main);"><?php echo htmlspecialchars(substr($lsp['name'], 0, 15)); ?>...</span>
                        <span style="background: #ef4444; color: white; padding: 0.1rem 0.6rem; border-radius: 999px; font-weight: 800;"><?php echo $lsp['stock']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.admin-nav-item {
    color: var(--text-muted); padding: 0.85rem 1.25rem; text-decoration: none; font-size: 0.95rem; 
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-radius: 12px; font-weight: 600;
    display: flex; align-items: center; gap: 0.75rem;
}
.admin-nav-item:hover {
    background: rgba(255,255,255,0.05); color: var(--text-main); transform: translateX(5px);
}
@keyframes pulseBorder {
    0%, 100% { border-color: rgba(239, 68, 68, 0.2); }
    50% { border-color: rgba(239, 68, 68, 0.5); }
}
</style>
