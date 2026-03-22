<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Get initial stats
try {
    $lowStockProducts = $pdo->query("SELECT id, name, stock FROM products WHERE stock <= 5 ORDER BY stock ASC")->fetchAll();
    $stats = [
        'users' => $pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn(),
        'products' => $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
        'orders' => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
        'revenue' => $pdo->query("SELECT SUM(total_price) FROM orders WHERE status='completed'")->fetchColumn() ?: 0,
    ];
} catch(PDOException $e) {
    $lowStockProducts = [];
    $stats = ['users' => 0, 'products' => 0, 'orders' => 0, 'revenue' => 0];
}

require '../includes/header.php';
?>

<!-- Premium Admin Header -->
<div style="margin-bottom: 2.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem; background: rgba(168,85,247,0.05); padding: 1.5rem; border-radius: 20px; border: 1px solid rgba(168,85,247,0.1);">
    <div>
        <h1 style="margin: 0; font-size: 2.2rem; font-weight: 800;" class="text-gradient">Admin Command Center</h1>
        <p style="color: var(--text-muted); margin: 0.35rem 0 0; font-weight: 500;">Real-time Store Intelligence & Control</p>
    </div>
    <div style="display: flex; gap: 1rem;">
        <a href="../index.php" class="btn" style="padding: 0.7rem 1.5rem; border-color: var(--accent); color: var(--accent); font-weight: 700;">🏠 Storefront</a>
        <a href="quit_admin.php" class="btn" style="padding: 0.7rem 1.5rem; border-color: var(--danger); color: var(--danger); font-weight: 700;">🚪 Exit Admin</a>
    </div>
</div>

<div style="display: grid; grid-template-columns: 260px 1fr; gap: 2.5rem; align-items: start;">
    <!-- Shared Admin Sidebar -->
    <?php 
    $currentPage = 'dashboard';
    require '../includes/admin_sidebar.php'; 
    ?>

    <!-- Stats & Dynamic Activity -->
    <div style="display: flex; flex-direction: column; gap: 2.5rem;">
        <!-- Stats Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
            <div class="stat-card" style="border-bottom: 4px solid var(--accent-blue);">
                <span class="stat-icon">👥</span>
                <p class="stat-label">Total Customers</p>
                <h2 class="stat-value"><?php echo number_format($stats['users']); ?></h2>
            </div>
            <div class="stat-card" style="border-bottom: 4px solid var(--accent);">
                <span class="stat-icon">🛍️</span>
                <p class="stat-label">Active Products</p>
                <h2 class="stat-value"><?php echo number_format($stats['products']); ?></h2>
            </div>
            <div class="stat-card" style="border-bottom: 4px solid #FBBF24;">
                <span class="stat-icon">📦</span>
                <p class="stat-label">Orders Processed</p>
                <h2 class="stat-value"><?php echo number_format($stats['orders']); ?></h2>
            </div>
            <div class="stat-card" style="border-bottom: 4px solid var(--success);">
                <span class="stat-icon">💰</span>
                <p class="stat-label">Total Revenue</p>
                <h2 class="stat-value" style="color: var(--success);">$<?php echo number_format($stats['revenue'], 0); ?></h2>
            </div>
        </div>

        <!-- Real-time Activity Feed -->
        <div class="form-card" style="padding: 2rem; background: rgba(0,0,0,0.2);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h3 style="margin: 0; font-size: 1.4rem; font-weight: 800; display: flex; align-items: center; gap: 0.75rem;">
                    🚀 Live Store Activity 
                    <span id="livePulse" class="live-pulse"></span>
                </h3>
                <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Updating in real-time...</span>
            </div>
            
            <div style="overflow-x: auto; border-radius: 16px; border: 1px solid var(--border-color); background: rgba(0,0,0,0.3);">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="background: rgba(168,85,247,0.1);">
                        <tr>
                            <th style="padding: 1.2rem; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: var(--accent);">User / Time</th>
                            <th style="padding: 1.2rem; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: var(--accent);">Action Executed</th>
                            <th style="padding: 1.2rem; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: var(--accent); text-align: right;">Network ID</th>
                        </tr>
                    </thead>
                    <tbody id="activityBody">
                        <!-- Content loaded via AJAX -->
                        <tr><td colspan="3" style="padding: 3rem; text-align: center; color: var(--text-muted);">Syncing with server...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</style>

<script>
async function refreshActivity() {
    try {
        const response = await fetch('activity_api.php');
        const data = await response.json();
        const body = document.getElementById('activityBody');
        
        let html = '';
        data.forEach(log => {
            html += `
                <tr class="activity-row" style="border-top: 1px solid var(--border-color); transition: background 0.2s;">
                    <td style="padding: 1.2rem;">
                        <div style="font-weight: 700; color: var(--text-main); font-size: 1.05rem;">${log.username}</div>
                        <div style="font-size: 0.8rem; color: var(--accent-blue); font-weight: 600;">${log.formatted_date}</div>
                    </td>
                    <td style="padding: 1.2rem;">
                        <span style="background: rgba(168,85,247,0.1); color: white; padding: 0.4rem 1rem; border-radius: 8px; font-weight: 600; font-size: 0.9rem; border: 1px solid rgba(168,85,247,0.2);">
                            ${log.action}
                        </span>
                    </td>
                    <td style="padding: 1.2rem; text-align: right; font-family: 'Courier New', monospace; font-size: 0.85rem; color: var(--text-muted); font-weight: 700;">
                        ${log.ip_address}
                    </td>
                </tr>
            `;
        });
        
        body.innerHTML = html || '<tr><td colspan="3" style="padding: 3rem; text-align: center; color: var(--text-muted);">No activity recorded yet.</td></tr>';
    } catch (e) {
        console.error("Activity sync failed:", e);
    }
}

// Start polling
refreshActivity();
setInterval(refreshActivity, 5000);
</script>

<?php require '../includes/footer.php'; ?>

