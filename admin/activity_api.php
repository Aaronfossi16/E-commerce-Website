<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isAdmin()) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

try {
    $stmt = $pdo->query("SELECT l.*, u.username 
                         FROM user_activity_log l 
                         JOIN users u ON l.user_id = u.id 
                         ORDER BY l.created_at DESC 
                         LIMIT 10");
    $activity = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format dates for better display
    foreach ($activity as &$log) {
        $log['formatted_date'] = date('M d, H:i:s', strtotime($log['created_at']));
    }

    echo json_encode($activity);
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
