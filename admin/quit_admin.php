<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Option A: Just set back to customer
$_SESSION['role'] = 'customer';
logActivity($pdo, $_SESSION['user_id'], 'Exited Admin Mode');

// Option B: Full logout
// session_destroy();
// redirect('../login.php');

redirect('../index.php');
