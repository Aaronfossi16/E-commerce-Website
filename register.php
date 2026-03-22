<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $password = $_POST['password'] ?? '';
    $card_number = preg_replace('/\D/', '', $_POST['card_number'] ?? '');
    $card_brand = trim($_POST['card_brand'] ?? '');

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Name, email, and password are required.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email already registered.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, surname, phone, address, city, country) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashed, $surname ?: null, $phone ?: null, $address ?: null, $city ?: null, $country ?: null])) {
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['username'] = $username;
                $_SESSION['role'] = 'customer';
                redirect('index.php');
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

require 'includes/header.php';
?>
<div class="container">

<div style="display: flex; align-items: center; justify-content: center; min-height: 70vh; padding: 2rem 0;">
    <div class="form-card" style="max-width: 480px; width: 100%; padding: 2rem;">
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <span style="font-size: 2rem;">✨</span>
            <h2 style="margin: 0.5rem 0 0.25rem;">Create Your Account</h2>
            <p style="color: var(--text-muted); font-size: 0.8rem; margin: 0;">Join TFAC Store — it only takes a minute</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error" style="padding: 0.6rem; font-size: 0.8rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <!-- Personal Info -->
            <p style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); font-weight: 600; margin-bottom: 0.75rem;">Personal Info</p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.75rem;">
                <div>
                    <label class="form-label" style="font-size: 0.8rem;">First Name *</label>
                    <input type="text" name="username" class="form-control" required placeholder="John" style="padding: 0.5rem;">
                </div>
                <div>
                    <label class="form-label" style="font-size: 0.8rem;">Surname</label>
                    <input type="text" name="surname" class="form-control" placeholder="Doe" style="padding: 0.5rem;">
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 0.75rem;">
                <label class="form-label" style="font-size: 0.8rem;">Email *</label>
                <input type="email" name="email" class="form-control" required placeholder="john@example.com" style="padding: 0.5rem;">
            </div>
            <div class="form-group" style="margin-bottom: 0.75rem;">
                <label class="form-label" style="font-size: 0.8rem;">Phone</label>
                <input type="tel" name="phone" class="form-control" placeholder="+237 600 000 000" style="padding: 0.5rem;">
            </div>
            <div class="form-group" style="margin-bottom: 0.75rem;">
                <label class="form-label" style="font-size: 0.8rem;">Password *</label>
                <input type="password" name="password" class="form-control" required placeholder="Min 8 characters" style="padding: 0.5rem;">
            </div>
            
            <!-- Address -->
            <p style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: var(--text-muted); font-weight: 600; margin: 1rem 0 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border-color);">Shipping Address</p>
            <div class="form-group" style="margin-bottom: 0.75rem;">
                <label class="form-label" style="font-size: 0.8rem;">Street Address</label>
                <input type="text" name="address" class="form-control" placeholder="123 Main Street" style="padding: 0.5rem;">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.75rem;">
                <div>
                    <label class="form-label" style="font-size: 0.8rem;">City</label>
                    <input type="text" name="city" class="form-control" placeholder="Douala" style="padding: 0.5rem;">
                </div>
                <div>
                    <label class="form-label" style="font-size: 0.8rem;">Country</label>
                    <select name="country" class="form-control" style="padding: 0.5rem;">
                        <option value="">Select</option>
                        <option value="Cameroon">🇨🇲 Cameroon</option>
                        <option value="Nigeria">🇳🇬 Nigeria</option>
                        <option value="USA">🇺🇸 USA</option>
                        <option value="France">🇫🇷 France</option>
                        <option value="UK">🇬🇧 UK</option>
                        <option value="Germany">🇩🇪 Germany</option>
                        <option value="Canada">🇨🇦 Canada</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem;">Create Account</button>
        </form>
        
        <div style="text-align: center; margin-top: 1.25rem;">
            <p style="font-size: 0.85rem; color: var(--text-muted); margin: 0;">
                Already have an account? <a href="login.php" style="color: var(--accent); text-decoration: none; font-weight: 600;">Log in</a>
            </p>
        </div>
    </div>
</div>

</div>
<?php require 'includes/footer.php'; ?>
