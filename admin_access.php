<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Secret admin access page — only aaronfossi3@gmail.com can use this
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_code = trim($_POST['admin_code'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $SECRET_CODE = 'TFAC@Admin2026';
    $ADMIN_EMAIL = 'aaronfossi3@gmail.com';
    
    // Hard lock to only the specified email
    $input_email = strtolower(trim($_POST['admin_email'] ?? ''));
    
    if ($admin_code !== $SECRET_CODE) {
        $error = 'Invalid access code.';
    } elseif ($input_email !== $ADMIN_EMAIL) {
        $error = 'Access denied. Only aaronfossi3@gmail.com can enter admin mode.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$ADMIN_EMAIL]);
        $user = $stmt->fetch();
        
        if (!$user) {
            $error = 'Admin account not found. Please register aaronfossi3@gmail.com first.';
        } elseif (!password_verify($password, $user['password'])) {
            $error = 'Incorrect account password.';
        } else {
            // Upgrade to admin and log in
            $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = ?")->execute([$user['id']]);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = 'admin';
            $_SESSION['admin_mode'] = true; // Elevate to admin mode
            
            // Phase 10: Real-time Admin Access Notification
            $msg = "Administrator <strong>{$_SESSION['username']}</strong> has successfully unlocked Admin Mode.<br>IP Address: {$_SERVER['REMOTE_ADDR']}";
            sendAdminNotification("Admin Mode Accessed", $msg);
            
            logActivity($pdo, $user['id'], 'Admin Access Granted');
            redirect('admin/index.php');
        }
    }
}

require 'includes/header.php';
?>
<div class="container">

<div style="display: flex; align-items: center; justify-content: center; min-height: 65vh;">
    <div class="form-card" style="max-width: 380px; width: 100%; padding: 2rem;">
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <span style="font-size: 2rem;">👑</span>
            <h2 style="margin: 0.5rem 0 0.25rem;">Admin Access</h2>
            <p style="color: var(--text-muted); font-size: 0.8rem; margin: 0;">Restricted — owner only</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="padding: 0.6rem; font-size: 0.8rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group" style="margin-bottom: 0.75rem;">
                <label class="form-label" style="font-size: 0.8rem;">Admin Authorized Email</label>
                <input type="email" name="admin_email" class="form-control" required placeholder="aaron... @gmail.com" style="padding: 0.5rem;">
            </div>
            <div class="form-group" style="margin-bottom: 0.75rem;">
                <label class="form-label" style="font-size: 0.8rem;">Admin Access Code</label>
                <input type="password" name="admin_code" class="form-control" required placeholder="Enter secret code" style="padding: 0.5rem;">
            </div>
            <div class="form-group" style="margin-bottom: 1rem;">
                <label class="form-label" style="font-size: 0.8rem;">Your Account Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••" style="padding: 0.5rem;">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.7rem;">🔓 Unlock Admin Mode</button>
        </form>
        
        <div style="text-align: center; margin-top: 1.25rem;">
            <a href="login.php" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: none;">← Back to login</a>
        </div>
    </div>
</div>

</div>
<?php require 'includes/footer.php'; ?>
