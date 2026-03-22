<?php

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin' && isset($_SESSION['admin_mode']) && $_SESSION['admin_mode'] === true;
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function getCartCount() {
    if (!isset($_SESSION['cart'])) {
        return 0;
    }
    $count = 0;
    foreach ($_SESSION['cart'] as $item) {
        $count += (int)$item['quantity'];
    }
    return $count;
}

function logActivity($pdo, $userId, $action) {
    try {
        $stmt = $pdo->prepare("INSERT INTO user_activity_log (user_id, action, ip_address, user_agent) VALUES (?, ?, ?, ?)");
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        // Shorten the user-agent to a readable device label
        $device = 'Unknown';
        if (strpos($ua, 'Windows') !== false) $device = 'Windows';
        elseif (strpos($ua, 'Macintosh') !== false) $device = 'Mac';
        elseif (strpos($ua, 'iPhone') !== false) $device = 'iPhone';
        elseif (strpos($ua, 'Android') !== false) $device = 'Android';
        elseif (strpos($ua, 'Linux') !== false) $device = 'Linux';
        
        $browser = 'Browser';
        if (strpos($ua, 'Edg') !== false) $browser = 'Edge';
        elseif (strpos($ua, 'Chrome') !== false) $browser = 'Chrome';
        elseif (strpos($ua, 'Firefox') !== false) $browser = 'Firefox';
        elseif (strpos($ua, 'Safari') !== false) $browser = 'Safari';
        
        $deviceLabel = $device . ' • ' . $browser;
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $stmt->execute([$userId, $action, $ip, $deviceLabel]);
    } catch(PDOException $e) {}
}

/**
 * Sends a real-time notification to the admin via email and logs it locally.
 */
function sendAdminNotification($subject, $message) {
    $adminEmail = 'aaronfossi3@gmail.com'; 
    $headers = "From: TFAC Store <noreply@tfacstore.com>\r\n";
    $headers .= "Reply-To: noreply@tfacstore.com\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    // HTML formatted email body
    $emailBody = "
    <div style='font-family: sans-serif; padding: 20px; background: #0f172a; color: #f8fafc; border-radius: 12px;'>
        <h2 style='color: #a855f7; border-bottom: 1px solid #334155; padding-bottom: 10px;'>TFAC Store Security & Sales</h2>
        <p style='font-size: 1.1rem;'><strong>Subject:</strong> {$subject}</p>
        <div style='padding: 15px; background: #1e293b; border-radius: 8px; margin-top: 20px;'>
            {$message}
        </div>
        <p style='font-size: 0.8rem; color: #94a3b8; margin-top: 30px;'>Timestamp: " . date('Y-m-d H:i:s') . "</p>
    </div>";

    // 1. Simulating for local environment (logs/notifications.log)
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }
    $logEntry = "[" . date('Y-m-d H:i:s') . "] TO: $adminEmail | SUBJECT: $subject\nBODY Snippet: " . substr(strip_tags($message), 0, 100) . "...\n" . str_repeat("-", 50) . "\n";
    file_put_contents($logDir . '/notifications.log', $logEntry, FILE_APPEND);

    // 2. Sending actual email
    @mail($adminEmail, $subject, $emailBody, $headers);
}
?>
