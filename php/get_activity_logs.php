<?php
session_start();
header('Content-Type: application/json');
require 'db.php';
require 'activity_logger.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$type = isset($_GET['type']) ? $_GET['type'] : 'recent';

try {
    switch ($type) {
        case 'recent':
            // Get recent activity logs
            $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
            $logs = ActivityLogger::getRecent($limit);

            echo json_encode([
                'success' => true,
                'logs' => $logs,
                'count' => count($logs)
            ]);
            break;

        case 'stats':
            // Get activity statistics
            $stats = ActivityLogger::getStats();

            echo json_encode([
                'success' => true,
                'stats' => $stats
            ]);
            break;

        case 'by_user':
            // Get activity by specific user
            $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
            if ($user_id <= 0) {
                throw new Exception('Invalid user ID');
            }

            $logs = ActivityLogger::getRecent(100, null, $user_id);

            echo json_encode([
                'success' => true,
                'logs' => $logs,
                'count' => count($logs)
            ]);
            break;

        case 'by_action':
            // Get activity by action type
            $action_type = isset($_GET['action_type']) ? $_GET['action_type'] : '';
            if (empty($action_type)) {
                throw new Exception('Action type required');
            }

            $logs = ActivityLogger::getRecent(100, $action_type);

            echo json_encode([
                'success' => true,
                'logs' => $logs,
                'count' => count($logs)
            ]);
            break;

        default:
            throw new Exception('Invalid request type');
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>