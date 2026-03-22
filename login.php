<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

// Only regular login — admin access is hidden
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Both fields are required.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['admin_mode'] = false; // Always start in normal mode
            
            logActivity($pdo, $user['id'], 'Login');
            
            redirect('index.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

require 'includes/header.php';
?>
<div class="container">

<div style="display: flex; align-items: center; justify-content: center; min-height: 65vh;">
    <div class="form-card" style="max-width: 380px; width: 100%; padding: 2rem;">
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <span style="font-size: 2rem;">🔐</span>
            <h2 style="margin: 0.5rem 0 0.25rem;" data-lang-key="login">Log In</h2>
            <p style="color: var(--text-muted); font-size: 0.8rem; margin: 0;">Sign in to your TFAC Store account</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="padding: 0.6rem; font-size: 0.8rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group" style="margin-bottom: 0.75rem;">
                <label class="form-label" style="font-size: 0.8rem;">Email</label>
                <input type="email" name="email" class="form-control" required placeholder="you@example.com" style="padding: 0.5rem;">
            </div>
            <div class="form-group" style="margin-bottom: 1rem;">
                <label class="form-label" style="font-size: 0.8rem;">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••" style="padding: 0.5rem;">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.7rem;" data-lang-key="login">Log In</button>
        </form>
        
        <div style="text-align: center; margin-top: 1.25rem;">
            <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0 0 0.5rem;">
                No account? <a href="register.php" style="color: var(--accent); text-decoration: none; font-weight: 600;" data-lang-key="register">Sign up</a>
            </p>
            <a href="admin_access.php" style="font-size: 0.75rem; color: var(--text-muted); text-decoration: none; opacity: 0.5;">👑 Admin Access</a>
        </div>
    </div>
</div>

</div>
<?php require 'includes/footer.php'; ?>
