<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// Auto-add avatar/loyalty columns
try {
    $pdo->exec("ALTER TABLE users ADD COLUMN avatar VARCHAR(255) DEFAULT NULL");
} catch(PDOException $e) {}
try {
    $pdo->exec("ALTER TABLE users ADD COLUMN loyalty_points INT DEFAULT 0");
} catch(PDOException $e) {}

$success = '';
$error = '';
$tab = $_GET['tab'] ?? 'overview';

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $username = trim($_POST['username'] ?? '');
        $avatar = $user['avatar'] ?? null;
        
        if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'uploads/avatars/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $ext = strtolower(pathinfo($_FILES['avatar_file']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed)) {
                $newName = 'user_' . $_SESSION['user_id'] . '_' . time() . '.' . $ext;
                $dest = $uploadDir . $newName;
                if (move_uploaded_file($_FILES['avatar_file']['tmp_name'], $dest)) {
                    if ($avatar && file_exists($avatar)) unlink($avatar);
                    $avatar = $dest;
                } else { $error = "Failed to upload image."; }
            } else { $error = "Invalid file type."; }
        }
        
        if (empty($username) && !$error) { $error = "Username cannot be empty."; }
        elseif (!$error) {
            $stmt = $pdo->prepare("UPDATE users SET username = ?, avatar = ? WHERE id = ?");
            if ($stmt->execute([$username, $avatar, $_SESSION['user_id']])) {
                $success = "Profile updated!";
                logActivity($pdo, $_SESSION['user_id'], "Profile updated (username/avatar)");
                $_SESSION['username'] = $username;
                $user['username'] = $username;
                $user['avatar'] = $avatar;
            } else { $error = "Update failed."; }
        }
        $tab = 'settings';
    } elseif (isset($_POST['update_password'])) {
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (empty($new) || $new !== $confirm) { $error = "Passwords do not match."; }
        else {
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['user_id']])) { 
                $success = "Password changed!"; 
                logActivity($pdo, $_SESSION['user_id'], "Security: Password changed");
            }
            else { $error = "Failed."; }
        }
        $tab = 'security';
    }
}

$orderCount = $pdo->query("SELECT COUNT(*) FROM orders WHERE user_id = ".$_SESSION['user_id'])->fetchColumn();
$wishlistCount = $pdo->query("SELECT COUNT(*) FROM wishlist WHERE user_id = ".$_SESSION['user_id'])->fetchColumn();
$reviewCount = $pdo->query("SELECT COUNT(*) FROM reviews WHERE user_id = ".$_SESSION['user_id'])->fetchColumn();
$loyaltyPoints = $user['loyalty_points'] ?? 0;
$totalSpent = $pdo->query("SELECT COALESCE(SUM(total_price),0) FROM orders WHERE user_id = ".$_SESSION['user_id'])->fetchColumn();

require 'includes/header.php';
?>
<div class="container">

<!-- Profile Hero Banner -->
<div style="margin: -3rem -1.5rem 2rem; padding: 3rem 2rem 2rem; background: linear-gradient(135deg, rgba(99,102,241,0.3) 0%, rgba(168,85,247,0.2) 50%, rgba(236,72,153,0.15) 100%); border-bottom: 1px solid var(--border-color); position: relative; overflow: hidden;">
    <div style="position: absolute; inset: 0; background: url('data:image/svg+xml,<svg viewBox=\"0 0 200 200\" xmlns=\"http://www.w3.org/2000/svg\"><circle cx=\"150\" cy=\"50\" r=\"80\" fill=\"rgba(168,85,247,0.05)\"/><circle cx=\"30\" cy=\"150\" r=\"60\" fill=\"rgba(99,102,241,0.05)\"/></svg></div>
    <div style="position: relative; display: flex; align-items: center; gap: 2rem; flex-wrap: wrap; max-width: 1200px; margin: 0 auto;">
        <?php if (!empty($user['avatar'])): ?>
            <img src="<?php echo htmlspecialchars($user['avatar']); ?>" alt="Avatar" style="width: 90px; height: 90px; border-radius: 50%; object-fit: cover; border: 3px solid var(--accent); box-shadow: 0 10px 30px rgba(168,85,247,0.3);">
        <?php else: ?>
            <div style="width: 90px; height: 90px; border-radius: 50%; background: var(--gradient-primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 700; box-shadow: 0 10px 30px rgba(168,85,247,0.3); flex-shrink: 0;">
                <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
            </div>
        <?php endif; ?>
        <div style="flex: 1; min-width: 200px;">
            <h1 style="font-size: 1.75rem; margin-bottom: 0.25rem;"><?php echo htmlspecialchars($user['username']); ?></h1>
            <p style="color: var(--text-muted); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($user['email']); ?></p>
            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                <span style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.6rem; border-radius: 999px; background: rgba(168,85,247,0.15); font-size: 0.75rem; font-weight: 600; color: var(--accent);">
                    <?php echo $user['role'] === 'admin' ? '👑 Admin' : '⭐ ' . ($loyaltyPoints >= 500 ? 'Elite' : 'Member'); ?>
                </span>
                <span style="display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.6rem; border-radius: 999px; background: rgba(16,185,129,0.15); font-size: 0.75rem; font-weight: 600; color: var(--success);">
                    🎯 <?php echo number_format($loyaltyPoints); ?> Points
                </span>
            </div>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <a href="?tab=settings" class="btn" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Edit Profile</a>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="admin/index.php" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Admin Panel</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<!-- Tab Navigation -->
<div style="display: flex; gap: 0.5rem; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0; overflow-x: auto;">
    <?php foreach (['overview' => '📊 Overview', 'settings' => '⚙️ Settings', 'security' => '🔒 Security'] as $key => $label): ?>
        <a href="?tab=<?php echo $key; ?>" style="padding: 0.75rem 1.25rem; text-decoration: none; font-weight: 500; font-size: 0.9rem; border-bottom: 2px solid <?php echo $tab === $key ? 'var(--accent)' : 'transparent'; ?>; color: <?php echo $tab === $key ? 'var(--accent)' : 'var(--text-muted)'; ?>; transition: all 0.3s; white-space: nowrap;">
            <?php echo $label; ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if ($tab === 'overview'): ?>

    <!-- Stats Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        <div class="form-card" style="padding: 1.25rem; text-align: center;">
            <div style="font-size: 1.75rem; margin-bottom: 0.25rem;">📦</div>
            <div style="font-size: 2rem; font-weight: 800; color: var(--accent);"><?php echo $orderCount; ?></div>
            <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">Orders</div>
        </div>
        <div class="form-card" style="padding: 1.25rem; text-align: center;">
            <div style="font-size: 1.75rem; margin-bottom: 0.25rem;">❤️</div>
            <div style="font-size: 2rem; font-weight: 800; color: #EC4899;"><?php echo $wishlistCount; ?></div>
            <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">Wishlist</div>
        </div>
        <div class="form-card" style="padding: 1.25rem; text-align: center;">
            <div style="font-size: 1.75rem; margin-bottom: 0.25rem;">⭐</div>
            <div style="font-size: 2rem; font-weight: 800; color: #FBBF24;"><?php echo $reviewCount; ?></div>
            <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">Reviews</div>
        </div>
        <div class="form-card" style="padding: 1.25rem; text-align: center;">
            <div style="font-size: 1.75rem; margin-bottom: 0.25rem;">💰</div>
            <div style="font-size: 2rem; font-weight: 800; color: var(--success);">$<?php echo number_format($totalSpent, 0); ?></div>
            <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">Total Spent</div>
        </div>
    </div>

    <!-- Loyalty Progress -->
    <div class="form-card" style="padding: 1.5rem; margin-bottom: 2rem; background: linear-gradient(135deg, rgba(168,85,247,0.08) 0%, rgba(236,72,153,0.08) 100%);">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="margin-bottom: 0.25rem;">⭐ TFAC Loyalty Rewards</h3>
                <p style="color: var(--text-muted); font-size: 0.85rem;">Earn 1 point per $1 spent. 500 points = Elite with free priority shipping!</p>
            </div>
            <div style="text-align: right;">
                <span style="font-size: 2.5rem; font-weight: 800; font-family: monospace; background: var(--gradient-primary); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;"><?php echo number_format($loyaltyPoints); ?></span>
                <span style="display: block; color: var(--text-muted); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px;">Points</span>
            </div>
        </div>
        <div style="margin-top: 1rem;">
            <div style="display: flex; justify-content: space-between; font-size: 0.8rem; font-weight: 500; margin-bottom: 0.4rem;">
                <span><?php echo $loyaltyPoints; ?> / 500</span>
                <span style="color: var(--accent);"><?php echo $loyaltyPoints >= 500 ? '🏆 Elite!' : round(($loyaltyPoints/500)*100) . '%'; ?></span>
            </div>
            <div style="width: 100%; height: 6px; background: rgba(0,0,0,0.3); border-radius: 999px; overflow: hidden;">
                <div style="width: <?php echo min(100, ($loyaltyPoints / 500) * 100); ?>%; height: 100%; background: var(--gradient-primary); border-radius: 999px; transition: width 1s cubic-bezier(0.4,0,0.2,1);"></div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <a href="orders.php" class="form-card" style="padding: 1.25rem; text-decoration: none; color: inherit; display: flex; align-items: center; gap: 1rem; transition: transform 0.2s;">
            <span style="font-size: 1.5rem;">📋</span>
            <div>
                <h4 style="margin: 0; font-size: 0.95rem;">Order History</h4>
                <p style="margin: 0; color: var(--text-muted); font-size: 0.8rem;">View & track orders</p>
            </div>
        </a>
        <a href="wishlist.php" class="form-card" style="padding: 1.25rem; text-decoration: none; color: inherit; display: flex; align-items: center; gap: 1rem; transition: transform 0.2s;">
            <span style="font-size: 1.5rem;">💝</span>
            <div>
                <h4 style="margin: 0; font-size: 0.95rem;">My Wishlist</h4>
                <p style="margin: 0; color: var(--text-muted); font-size: 0.8rem;">Saved items & share</p>
            </div>
        </a>
        <a href="quiz.php" class="form-card" style="padding: 1.25rem; text-decoration: none; color: inherit; display: flex; align-items: center; gap: 1rem; transition: transform 0.2s;">
            <span style="font-size: 1.5rem;">🎨</span>
            <div>
                <h4 style="margin: 0; font-size: 0.95rem;">Style Quiz</h4>
                <p style="margin: 0; color: var(--text-muted); font-size: 0.8rem;">Personalize your feed</p>
            </div>
        </a>
        <a href="logout.php" class="form-card" style="padding: 1.25rem; text-decoration: none; color: #ef4444; display: flex; align-items: center; gap: 1rem; transition: transform 0.2s;">
            <span style="font-size: 1.5rem;">🚪</span>
            <div>
                <h4 style="margin: 0; font-size: 0.95rem; color: #ef4444;">Logout</h4>
                <p style="margin: 0; color: var(--text-muted); font-size: 0.8rem;">Sign out securely</p>
            </div>
        </a>
    </div>

<?php elseif ($tab === 'settings'): ?>
    <div class="form-card" style="max-width: 600px;">
        <h2 style="margin-bottom: 1.5rem; font-size: 1.25rem;">Profile Settings</h2>
        <form method="POST" action="?tab=settings" enctype="multipart/form-data">
            <input type="hidden" name="update_profile" value="1">
            <div class="form-group">
                <label class="form-label">Email (Read Only)</label>
                <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" disabled style="opacity: 0.5;">
            </div>
            <div class="form-group">
                <label class="form-label">Profile Picture</label>
                <input type="file" name="avatar_file" accept="image/*" class="form-control" style="padding: 0.5rem;">
                <?php if (!empty($user['avatar'])): ?>
                    <small style="color: var(--success); display: block; margin-top: 0.4rem;">✓ Custom avatar uploaded</small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label">Display Name</label>
                <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Interface Language (Real-time)</label>
                <select class="form-control" onchange="changeLanguage(this.value); document.getElementById('langSelect').value = this.value;">
                    <option value="en">English</option>
                    <option value="fr">Français</option>
                    <option value="es">Español</option>
                    <option value="it">Italiano</option>
                    <option value="de">Deutsch</option>
                    <option value="pt">Português</option>
                    <option value="ja">日本語 (Japanese)</option>
                    <option value="ar">العربية (Arabic)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;" data-lang-key="save_changes">Save Changes</button>
        </form>
    </div>

<?php elseif ($tab === 'security'): ?>
    <div style="display: flex; flex-direction: column; gap: 2rem; max-width: 600px;">
        <div class="form-card">
            <h2 style="margin-bottom: 1.5rem; font-size: 1.25rem;">Change Password</h2>
            <form method="POST" action="?tab=security">
                <input type="hidden" name="update_password" value="1">
                <div class="form-group">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Min 8 characters" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Re-type password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Password</button>
            </form>
        </div>
        
        <div class="form-card">
            <?php
            try {
                $logStmt = $pdo->prepare("SELECT * FROM user_activity_log WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
                $logStmt->execute([$_SESSION['user_id']]);
                $logs = $logStmt->fetchAll();
            } catch(PDOException $e) { $logs = []; }
            ?>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                <h3 style="margin: 0; font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
                    Recent Activity
                    <span id="activityPulse" class="live-pulse" style="width: 8px; height: 8px;"></span>
                </h3>
                <?php if (count($logs) > 0 && isAdmin()): ?>
                    <form method="POST" action="clear_activity.php" onsubmit="return confirm('Clear your entire activity history?')">
                        <button type="submit" class="btn" style="padding: 0.3rem 0.75rem; font-size: 0.75rem; border-color: var(--danger); color: var(--danger);">🗑️ Clear History (Admin Only)</button>
                    </form>
                <?php endif; ?>
            </div>
            
            <?php if (isset($_GET['cleared'])): ?>
                <div class="alert alert-success" style="padding: 0.5rem; font-size: 0.75rem; margin-bottom: 1rem;">Activity log cleared successfully.</div>
            <?php endif; ?>

            <?php if (count($logs) > 0): ?>
            <div style="border-radius: 12px; overflow: hidden; border: 1px solid var(--border-color);">
                <table style="width: 100%; text-align: left; border-collapse: collapse; font-size: 0.85rem;">
                    <thead style="background: rgba(255,255,255,0.03);"><tr>
                        <th style="padding: 0.75rem;">When</th>
                        <th style="padding: 0.75rem;">Action</th>
                        <th style="padding: 0.75rem;">Device</th>
                        <th style="padding: 0.75rem;">IP</th>
                    </tr></thead>
                    <tbody id="myActivityBody">
                        <?php foreach ($logs as $log): ?>
                        <tr style="border-top: 1px solid var(--border-color);">
                            <td style="padding: 0.75rem;">
                                <div style="color: var(--text-main); font-weight: 600; font-size: 0.8rem;">
                                    <?php echo date('M d, Y', strtotime($log['created_at'])); ?>
                                </div>
                                <div style="color: var(--text-muted); font-size: 0.7rem;">
                                    <?php echo date('H:i:s', strtotime($log['created_at'])); ?>
                                </div>
                            </td>
                            <td style="padding: 0.75rem; color: var(--success);">✓ <?php echo htmlspecialchars($log['action']); ?></td>
                            <td style="padding: 0.75rem; font-size: 0.7rem; color: var(--text-muted);"><?php echo htmlspecialchars(substr($log['user_agent'], 0, 50)); ?>...</td>
                            <td style="padding: 0.75rem; color: var(--text-muted); font-family: monospace; font-size: 0.8rem;"><?php echo htmlspecialchars($log['ip_address']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (count($logs) === 0): ?>
                            <tr><td colspan="4" style="padding: 2rem; text-align: center; color: var(--text-muted);">No activity recorded yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <script>
            async function refreshMyActivity() {
                try {
                    const res = await fetch('api/my_activity_api.php');
                    const data = await res.json();
                    const body = document.getElementById('myActivityBody');
                    if (!body || !data.length) return;
                    
                    let html = '';
                    data.forEach(log => {
                        html += `
                            <tr style="border-top: 1px solid var(--border-color);">
                                <td style="padding: 0.75rem;">
                                    <div style="color: var(--text-main); font-weight: 600; font-size: 0.8rem;">${log.formatted_date}</div>
                                    <div style="color: var(--text-muted); font-size: 0.7rem;">${log.formatted_time}</div>
                                </td>
                                <td style="padding: 0.75rem; color: var(--success);">✓ ${log.action}</td>
                                <td style="padding: 0.75rem; font-size: 0.7rem; color: var(--text-muted);">${log.user_agent.substring(0, 50)}...</td>
                                <td style="padding: 0.75rem; color: var(--text-muted); font-family: monospace; font-size: 0.8rem;">${log.ip_address}</td>
                            </tr>
                        `;
                    });
                    body.innerHTML = html;
                } catch(e) {}
            }
            setInterval(refreshMyActivity, 5000);
            </script>
            <?php else: ?>
                <p style="color: var(--text-muted); font-style: italic;">No activity recorded yet. Log out and back in to start tracking.</p>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

</div>
<?php require 'includes/footer.php'; ?>
