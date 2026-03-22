<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Handle deletion
if (isset($_GET['delete_order']) && isAdmin()) {
    $order_id = (int)$_GET['delete_order'];
    try {
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM order_items WHERE order_id = ?")->execute([$order_id]);
        $pdo->prepare("DELETE FROM orders WHERE id = ?")->execute([$order_id]);
        $pdo->commit();
        redirect('orders.php?deleted=1');
    } catch(PDOException $e) {
        $pdo->rollBack();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], $_POST['order_id']]);
}

$stmt = $pdo->query("SELECT o.*, u.username, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();

require '../includes/header.php';
?>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success" style="margin-bottom: 2rem;">Order record permanently deleted.</div>
<?php endif; ?>

<!-- Premium Admin Header -->
<div style="margin-bottom: 2.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem; background: rgba(168,85,247,0.05); padding: 1.5rem; border-radius: 20px; border: 1px solid rgba(168,85,247,0.1);">
    <div>
        <h1 style="margin: 0; font-size: 2.2rem; font-weight: 800;" class="text-gradient">Order Tracking</h1>
        <p style="color: var(--text-muted); margin: 0.35rem 0 0; font-weight: 500;">Monitor and manage customer purchases</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 260px 1fr; gap: 2.5rem; align-items: start;">
    <!-- Shared Admin Sidebar -->
    <?php 
    $currentPage = 'orders';
    require '../includes/admin_sidebar.php'; 
    ?>
    
    <!-- Main Content -->
    <div style="flex: 1;">
        <div class="form-card" style="padding: 0; overflow: hidden; border: 1px solid var(--border-color);">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: rgba(255,255,255,0.03);">
                        <th style="padding: 1.25rem;">Order Details</th>
                        <th style="padding: 1.25rem;">Total Amount</th>
                        <th style="padding: 1.25rem;">Current Status</th>
                        <th style="padding: 1.25rem; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $o): ?>
                    <tr style="border-top: 1px solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.01)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 1.25rem;">
                            <div style="font-weight: 600; color: var(--text-main);">Order #<?php echo $o['id']; ?></div>
                            <div style="font-size: 0.85rem; color: var(--text-muted);"><?php echo htmlspecialchars($o['username']); ?> (<?php echo htmlspecialchars($o['email']); ?>)</div>
                            <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem;"><?php echo date('M d, Y - H:i', strtotime($o['created_at'])); ?></div>
                        </td>
                        <td style="padding: 1.25rem;">
                            <span style="font-weight: 700; color: var(--accent);">
                                <span class="price-tag" data-price-usd="<?php echo $o['total_price']; ?>">$<?php echo number_format($o['total_price'], 2); ?></span>
                            </span>
                        </td>
                        <td style="padding: 1.25rem;">
                            <span style="display: inline-block; padding: 0.3rem 0.7rem; border-radius: 999px; font-size: 0.75rem; text-transform: uppercase; font-weight: 700;
                                <?php 
                                    if ($o['status'] === 'completed') echo 'background: rgba(16,185,129,0.15); color: #10b981;';
                                    elseif ($o['status'] === 'cancelled') echo 'background: rgba(239,68,68,0.15); color: #ef4444;';
                                    elseif ($o['status'] === 'processing') echo 'background: rgba(245,158,11,0.15); color: #f59e0b;';
                                    else echo 'background: rgba(59,130,246,0.15); color: #3b82f6;';
                                ?>
                            ">
                                ● <?php echo htmlspecialchars($o['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 1.25rem; text-align: right;">
                            <div style="display: flex; gap: 0.75rem; justify-content: flex-end; align-items: center;">
                                <form method="POST" style="display: flex; gap: 0.4rem;">
                                    <input type="hidden" name="update_status" value="1">
                                    <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                                    <select name="status" class="form-control" style="padding: 0.35rem; height: auto; font-size: 0.8rem; width: 120px;">
                                        <option value="pending" <?php echo $o['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="processing" <?php echo $o['status'] === 'processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="completed" <?php echo $o['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $o['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit" class="btn" style="padding: 0.35rem 0.6rem; font-size: 0.8rem; border-color: var(--success); color: var(--success);">Save</button>
                                </form>
                                <a href="order_detail.php?id=<?php echo $o['id']; ?>" class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; border-color: var(--accent); color: var(--accent);" data-lang-key="details">Details</a>
                                <a href="?delete_order=<?php echo $o['id']; ?>" class="btn" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; border-color: #ef4444; color: #ef4444;" onclick="return confirm('ADMIN: Permanent deletion cannot be undone. Proceed?')">Delete</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
