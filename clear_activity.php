<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    header('Location: profile.php?error=unauthorized');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $stmt = $pdo->prepare("DELETE FROM user_activity_log WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        
        logActivity($pdo, $_SESSION['user_id'], 'Cleared activity logs');
        
        header('Location: profile.php?cleared=1');
        exit;
    } catch(PDOException $e) {
        header('Location: profile.php?error=clear_failed');
        exit;
    }
} else {
    redirect('profile.php');
}
