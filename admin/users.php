<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$users = [];
try {
    $stmt = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
} catch(PDOException $e) {}

$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
    $uid = (int)$_POST['user_id'];
    $role = $_POST['role'] === 'admin' ? 'admin' : 'customer';
    
    if ($uid == $_SESSION['user_id']) {
        $error = "You cannot change your own role.";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        if ($stmt->execute([$role, $uid])) {
            $success = "Role updated for user #$uid";
            logActivity($pdo, $_SESSION['user_id'], "Admin: Changed user #$uid role to $role");
            // Refresh users list
            $stmt = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
            $users = $stmt->fetchAll();
        }
    }
}

require '../includes/header.php';
?>

<!-- Premium Admin Header -->
<div style="margin-bottom: 2.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem; background: rgba(168,85,247,0.05); padding: 1.5rem; border-radius: 20px; border: 1px solid rgba(168,85,247,0.1);">
    <div>
        <h1 style="margin: 0; font-size: 2.2rem; font-weight: 800;" class="text-gradient">User Database</h1>
        <p style="color: var(--text-muted); margin: 0.35rem 0 0; font-weight: 500;">Manage accounts and analytical data</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 260px 1fr; gap: 2.5rem; align-items: start;">
    <!-- Shared Admin Sidebar -->
    <?php 
    $currentPage = 'users';
    require '../includes/admin_sidebar.php'; 
    ?>
    
    <!-- Main Content -->
    <div style="flex: 1;">
        <?php if ($success): ?>
            <div class="alert alert-success" style="margin-bottom: 1.5rem;"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-error" style="margin-bottom: 1.5rem;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="form-card" style="padding: 0; overflow: hidden; border: 1px solid var(--border-color);">
            <table style="width: 100%; text-align: left; border-collapse: collapse;">
                <thead>
                    <tr style="background: rgba(255,255,255,0.03);">
                        <th style="padding: 1.25rem;">User Info</th>
                        <th style="padding: 1.25rem;">Role</th>
                        <th style="padding: 1.25rem;">Joined Date</th>
                        <th style="padding: 1.25rem; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr style="border-top: 1px solid var(--border-color); transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.01)'" onmouseout="this.style.background='transparent'">
                            <td style="padding: 1.25rem;">
                                <div style="font-weight: 600; color: var(--text-main);"><?php echo htmlspecialchars($u['username']); ?></div>
                                <div style="font-size: 0.85rem; color: var(--text-muted);"><?php echo htmlspecialchars($u['email']); ?></div>
                                <div style="font-size: 0.7rem; color: var(--text-muted); margin-top: 0.2rem;">ID: #<?php echo $u['id']; ?></div>
                            </td>
                            <td style="padding: 1.25rem;">
                                <span style="padding: 0.3rem 0.8rem; border-radius: 999px; font-size: 0.75rem; font-weight: 700; background: <?php echo $u['role'] === 'admin' ? 'rgba(168,85,247,0.15)' : 'rgba(99,102,241,0.1)'; ?>; color: <?php echo $u['role'] === 'admin' ? '#a855f7' : '#6366f1'; ?>;">
                                    <?php echo strtoupper($u['role']); ?>
                                </span>
                            </td>
                            <td style="padding: 1.25rem; font-size: 0.9rem;">
                                <div style="color: var(--text-main);"><?php echo date('M d, Y', strtotime($u['created_at'])); ?></div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);"><?php echo date('H:i', strtotime($u['created_at'])); ?></div>
                            </td>
                            <td style="padding: 1.25rem; text-align: right;">
                                <form method="POST" style="display: flex; gap: 0.5rem; justify-content: flex-end; align-items: center;">
                                    <input type="hidden" name="update_role" value="1">
                                    <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                    <select name="role" class="form-control" style="padding: 0.35rem; height: auto; font-size: 0.8rem; width: 110px;" onchange="this.form.submit()">
                                        <option value="customer" <?php echo $u['role'] === 'customer' ? 'selected' : ''; ?>>Customer</option>
                                        <option value="admin" <?php echo $u['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
