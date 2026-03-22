<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    redirect('cart.php');
}

// Calculate total
$product_ids = array_keys($cart);
$inClause = implode(',', array_fill(0, count($product_ids), '?'));
$stmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE id IN ($inClause)");
$stmt->execute($product_ids);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;
$items = [];
foreach ($products as $p) {
    $cartItem = $cart[$p['id']];
    $qty = is_array($cartItem) ? (int)$cartItem['quantity'] : (int)$cartItem;
    $subtotal = $p['price'] * $qty;
    $total += $subtotal;
    $p['cart_qty'] = $qty;
    $items[] = $p;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']);
    $carbon_offset = isset($_POST['carbon_offset']) ? 2.00 : 0;
    $final_total = $total + $carbon_offset;
    $points_earned = floor($final_total);
    
    if (empty($address)) {
        $error = "Shipping address is required.";
    } else {
        try {
            $pdo->beginTransaction();
            
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (?, ?, 'pending')");
            $stmt->execute([$_SESSION['user_id'], $final_total]);
            $order_id = $pdo->lastInsertId();
            
            foreach ($items as $item) {
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt->execute([$order_id, $item['id'], $item['cart_qty'], $item['price']]);
                $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$item['cart_qty'], $item['id']]);
            }
            
            $stmt = $pdo->prepare("UPDATE users SET loyalty_points = COALESCE(loyalty_points, 0) + ? WHERE id = ?");
            $stmt->execute([$points_earned, $_SESSION['user_id']]);
            
            logActivity($pdo, $_SESSION['user_id'], 'Placed Order #' . $order_id);
            
            // Phase 10: Real-time Admin Notification
            $orderSummary = "User: <strong>{$_SESSION['username']}</strong><br>Total: <strong>$" . number_format($final_total, 2) . "</strong><br>Address: {$address}";
            sendAdminNotification("New Order Passed #{$order_id}", $orderSummary);
            
            $pdo->commit();
            $_SESSION['cart'] = [];
            redirect('orders.php?ordered=1');
            
        } catch(PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = "Checkout failed: " . $e->getMessage();
        }
    }
}

require 'includes/header.php';
?>
<div class="container">

<div style="max-width: 800px; margin: 0 auto;">
    <h1 style="margin-bottom: 2rem;">Checkout</h1>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <div class="form-card">
                <h3 style="margin-bottom: 1.5rem;">Shipping Details</h3>
                <form method="POST" id="checkoutForm">
                    <div class="form-group">
                        <label class="form-label">Full Address</label>
                        <textarea name="address" class="form-control" rows="3" required placeholder="123 Example Street, City, Country"></textarea>
                    </div>
                    
                    <div style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); padding: 1.25rem; border-radius: 12px; margin-bottom: 1.5rem;">
                        <h4 style="margin-bottom: 0.5rem; color: #10b981; display: flex; align-items: center; gap: 0.5rem;">🌱 Carbon-Neutral Shipping</h4>
                        <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.75rem;">Offset your delivery's carbon footprint for just $2.00.</p>
                        <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                            <input type="checkbox" name="carbon_offset" id="carbon_toggle" value="1" style="width: 1.25rem; height: 1.25rem; accent-color: #10b981;">
                            <span style="font-weight: 500; font-size: 0.9rem;">Make it carbon-neutral (+$2.00)</span>
                        </label>
                    </div>

                    <!-- Payment Method Selection -->
                    <h3 style="margin-bottom: 1rem;">Payment Method</h3>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.5rem;">
                        <label class="form-control" style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; padding: 1rem;" onclick="openPaymentPage('card')">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <input type="radio" name="payment" value="card" checked style="accent-color: var(--accent);">
                                <span style="font-weight: 500;">Credit / Debit Card</span>
                            </div>
                            <span style="font-size: 1.25rem;">💳</span>
                        </label>
                        
                        <label class="form-control" style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; padding: 1rem;" onclick="openPaymentPage('momo')">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <input type="radio" name="payment" value="momo" style="accent-color: #FBBF24;">
                                <span style="font-weight: 500;">Mobile Money (MTN / Orange)</span>
                            </div>
                            <span style="font-size: 1.25rem;">📱</span>
                        </label>

                        <label class="form-control" style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; padding: 1rem;" onclick="openPaymentPage('apple_pay')">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <input type="radio" name="payment" value="apple_pay" style="accent-color: var(--accent);">
                                <span style="font-weight: 500;">Apple Pay / Google Pay</span>
                            </div>
                            <span style="font-size: 1.25rem;"></span>
                        </label>

                        <label class="form-control" style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; padding: 1rem; background: rgba(255,179,199,0.08); border-color: rgba(255,179,199,0.2);" onclick="openPaymentPage('klarna')">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <input type="radio" name="payment" value="klarna" style="accent-color: #FFB3C7;">
                                <span style="font-weight: 500; color: #FFB3C7;">Klarna - Pay in 4</span>
                            </div>
                            <strong style="color: #FFB3C7; font-size: 1.1rem;">K.</strong>
                        </label>
                    </div>

                    <!-- Card Info Section (shown after selecting operator) -->
                    <div id="paymentDetails" style="display: none; margin-bottom: 1.5rem;">
                        <div style="background: rgba(0,0,0,0.15); border: 1px solid var(--border-color); padding: 1.25rem; border-radius: 12px;">
                            <h4 id="paymentTitle" style="margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">💳 Card Details</h4>
                            
                            <div id="cardFields">
                                <div class="form-group" style="margin-bottom: 0.75rem;">
                                    <label class="form-label" style="font-size: 0.8rem;">Cardholder Name</label>
                                    <input type="text" class="form-control" placeholder="JOHN DOE" style="padding: 0.5rem; text-transform: uppercase;">
                                </div>
                                <div class="form-group" style="margin-bottom: 0.75rem;">
                                    <label class="form-label" style="font-size: 0.8rem;">Card Number</label>
                                    <input type="text" class="form-control" placeholder="•••• •••• •••• 4242" maxlength="19" style="padding: 0.5rem; font-family: monospace; letter-spacing: 2px;" oninput="this.value = this.value.replace(/[^\d]/g, '').replace(/(\d{4})(?=\d)/g, '$1 ')">
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                                    <div>
                                        <label class="form-label" style="font-size: 0.8rem;">Expiry</label>
                                        <input type="text" class="form-control" placeholder="MM/YY" maxlength="5" style="padding: 0.5rem;" oninput="this.value = this.value.replace(/[^\d/]/g,''); if(this.value.length===2 && !this.value.includes('/')) this.value+='/';">
                                    </div>
                                    <div>
                                        <label class="form-label" style="font-size: 0.8rem;">CVV</label>
                                        <input type="password" class="form-control" placeholder="•••" maxlength="4" style="padding: 0.5rem;">
                                    </div>
                                </div>
                            </div>
                            
                            <div id="momoFields" style="display: none;">
                                <div class="form-group" style="margin-bottom: 0.75rem;">
                                    <label class="form-label" style="font-size: 0.8rem;">Operator</label>
                                    <select class="form-control" style="padding: 0.5rem;">
                                        <option>MTN Mobile Money</option>
                                        <option>Orange Money</option>
                                    </select>
                                </div>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label class="form-label" style="font-size: 0.8rem;">Phone Number</label>
                                    <input type="tel" class="form-control" placeholder="6XX XXX XXX" style="padding: 0.5rem;">
                                </div>
                            </div>

                            <div id="walletFields" style="display: none;">
                                <div style="text-align: center; padding: 1rem;">
                                    <p style="font-size: 2rem; margin-bottom: 0.5rem;">📱</p>
                                    <p style="color: var(--text-muted); font-size: 0.85rem;">On a real device, your wallet would appear here for biometric approval.</p>
                                </div>
                            </div>

                            <div id="klarnaFields" style="display: none;">
                                <div class="form-group" style="margin-bottom: 0.75rem;">
                                    <label class="form-label" style="font-size: 0.8rem;">Email for Klarna</label>
                                    <input type="email" class="form-control" placeholder="you@email.com" style="padding: 0.5rem;">
                                </div>
                                <p style="color: #FFB3C7; font-size: 0.8rem; margin: 0;">4 payments of <strong>$<?php echo number_format($total / 4, 2); ?></strong> every 2 weeks. No interest.</p>
                            </div>

                            <p style="font-size: 0.7rem; color: var(--text-muted); margin-top: 0.75rem;">🔒 Your payment info is encrypted and secure. We never store full card numbers.</p>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 1rem;">Complete Order</button>
                    <p style="text-align: center; color: var(--text-muted); font-size: 0.85rem; margin-top: 1rem;">You will earn ~<span id="points_display"><?php echo floor($total); ?></span> TFAC Points!</p>
                </form>
            </div>
        </div>
        
        <div style="flex: 0 0 300px;">
            <div class="form-card" style="padding: 1.5rem; background: rgba(0,0,0,0.2);">
                <h3 style="margin-bottom: 1.5rem;">Order Summary</h3>
                <div style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.5rem;">
                    <?php foreach ($items as $item): ?>
                        <div style="display: flex; justify-content: space-between; font-size: 0.9rem;">
                            <span><?php echo $item['cart_qty']; ?>x <?php echo htmlspecialchars($item['name']); ?></span>
                            <span class="price-convert" data-usd="<?php echo $item['price'] * $item['cart_qty']; ?>">$<?php echo number_format($item['price'] * $item['cart_qty'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <div id="carbon_line" style="display: none; justify-content: space-between; font-size: 0.9rem; color: #10b981;">
                        <span>Carbon Offset 🌱</span>
                        <span>$2.00</span>
                    </div>
                </div>
                <div style="border-top: 1px solid var(--border-color); padding-top: 1rem; display: flex; justify-content: space-between; font-weight: 700; font-size: 1.2rem; color: var(--accent);">
                    <span>Total</span>
                    <span id="summary_total">$<?php echo number_format($total, 2); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openPaymentPage(type) {
        const details = document.getElementById('paymentDetails');
        const cardFields = document.getElementById('cardFields');
        const momoFields = document.getElementById('momoFields');
        const walletFields = document.getElementById('walletFields');
        const klarnaFields = document.getElementById('klarnaFields');
        const title = document.getElementById('paymentTitle');
        
        // Hide all
        cardFields.style.display = 'none';
        momoFields.style.display = 'none';
        walletFields.style.display = 'none';
        klarnaFields.style.display = 'none';
        
        // Show details panel
        details.style.display = 'block';
        
        if (type === 'card') {
            title.innerHTML = '💳 Card Details';
            cardFields.style.display = 'block';
        } else if (type === 'momo') {
            title.innerHTML = '📱 Mobile Money';
            momoFields.style.display = 'block';
        } else if (type === 'apple_pay') {
            title.innerHTML = ' Wallet Authentication';
            walletFields.style.display = 'block';
        } else if (type === 'klarna') {
            title.innerHTML = '<strong style="color:#FFB3C7">K.</strong> Klarna — Pay in 4';
            klarnaFields.style.display = 'block';
        }
        
        // Smooth scroll
        details.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    document.addEventListener('DOMContentLoaded', () => {
        const checkbox = document.getElementById('carbon_toggle');
        const summaryTotal = document.getElementById('summary_total');
        const pointsDisplay = document.getElementById('points_display');
        const carbonLine = document.getElementById('carbon_line');
        const baseTotal = <?php echo $total; ?>;
        
        checkbox.addEventListener('change', (e) => {
            const finalTotal = e.target.checked ? baseTotal + 2.00 : baseTotal;
            summaryTotal.innerHTML = '$' + finalTotal.toFixed(2);
            pointsDisplay.innerHTML = Math.floor(finalTotal);
            carbonLine.style.display = e.target.checked ? 'flex' : 'none';
        });
        
        // Auto-open card fields by default
        openPaymentPage('card');
    });
</script>

</div>
<?php require 'includes/footer.php'; ?>
