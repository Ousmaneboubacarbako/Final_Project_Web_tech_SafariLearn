<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

// Check if user is logged in (in production, also check if user is admin)
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

try {
    // Get request type
    $request_type = isset($_GET['type']) ? $_GET['type'] : 'all';

    switch ($request_type) {
        case 'all':
            // Get all users with their statistics
            $stmt = $pdo->query("
                SELECT 
                    u.id,
                    u.username,
                    u.email,
                    u.total_points,
                    u.created_at,
                    COUNT(DISTINCT uqa.id) as quiz_count,
                    COUNT(DISTINCT ub.id) as badge_count
                FROM users u
                LEFT JOIN user_quiz_attempts uqa ON u.id = uqa.user_id
                LEFT JOIN user_badges ub ON u.id = ub.user_id
                GROUP BY u.id
                ORDER BY u.created_at DESC
            ");
            $users = $stmt->fetchAll();

            echo json_encode([
                'success' => true,
                'data' => $users,
                'count' => count($users)
            ]);
            break;

        case 'stats':
            // Get overall user statistics
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
            $total_users = $stmt->fetchColumn();

            $stmt = $pdo->query("SELECT COUNT(*) as total FROM user_quiz_attempts");
            $total_attempts = $stmt->fetchColumn();

            $stmt = $pdo->query("SELECT COUNT(*) as total FROM user_badges");
            $total_badges_earned = $stmt->fetchColumn();

            $stmt = $pdo->query("SELECT SUM(total_points) as total FROM users");
            $total_points = $stmt->fetchColumn();

            echo json_encode([
                'success' => true,
                'stats' => [
                    'total_users' => $total_users,
                    'total_quiz_attempts' => $total_attempts,
                    'total_badges_earned' => $total_badges_earned,
                    'total_points' => $total_points
                ]
            ]);
            break;

        case 'single':
            // Get single user details
            $user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

            if ($user_id <= 0) {
                throw new Exception('Invalid user ID');
            }

            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();

            if (!$user) {
                throw new Exception('User not found');
            }

            // Get user's quizzes
            $stmt = $pdo->prepare("
                SELECT uqa.*, q.title, q.difficulty
                FROM user_quiz_attempts uqa
                JOIN quizzes q ON uqa.quiz_id = q.id
                WHERE uqa.user_id = ?
                ORDER BY uqa.completed_at DESC
                LIMIT 10
            ");
            $stmt->execute([$user_id]);
            $quizzes = $stmt->fetchAll();

            // Get user's badges
            $stmt = $pdo->prepare("
                SELECT b.*, ub.earned_at
                FROM user_badges ub
                JOIN badges b ON ub.badge_id = b.id
                WHERE ub.user_id = ?
                ORDER BY ub.earned_at DESC
            ");
            $stmt->execute([$user_id]);
            $badges = $stmt->fetchAll();

            echo json_encode([
                'success' => true,
                'user' => $user,
                'quizzes' => $quizzes,
                'badges' => $badges
            ]);
            break;

        default:
            throw new Exception('Invalid request type');
    }

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>