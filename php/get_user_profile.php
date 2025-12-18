<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Get user information
    $stmt = $pdo->prepare("SELECT id, username, email, total_points, created_at FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    if (!$user) {
        throw new Exception('User not found');
    }

    // Calculate user level (1 point = 1 level, or 100 points per level)
    $level = floor($user['total_points'] / 100) + 1;
    $points_to_next_level = 100 - ($user['total_points'] % 100);

    // Get badge count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_badges WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $badge_count = $stmt->fetchColumn();

    // Get quiz count
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_quiz_attempts WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $quiz_count = $stmt->fetchColumn();

    // Get average score
    $stmt = $pdo->prepare("SELECT AVG(percentage) FROM user_quiz_attempts WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $avg_score = $stmt->fetchColumn() ?: 0;

    // Get recent quiz history (last 10)
    $stmt = $pdo->prepare("
        SELECT 
            uqa.id,
            q.title as quiz_title,
            q.difficulty,
            uqa.total_questions,
            uqa.score,
            uqa.percentage,
            uqa.completed_at
        FROM user_quiz_attempts uqa
        JOIN quizzes q ON uqa.quiz_id = q.id
        WHERE uqa.user_id = ?
        ORDER BY uqa.completed_at DESC
        LIMIT 10
    ");
    $stmt->execute([$user_id]);
    $recent_quizzes = $stmt->fetchAll();

    // Get user's earned badges
    $stmt = $pdo->prepare("
        SELECT 
            b.id,
            b.name,
            b.description,
            b.icon,
            b.color,
            ub.earned_at
        FROM user_badges ub
        JOIN badges b ON ub.badge_id = b.id
        WHERE ub.user_id = ?
        ORDER BY ub.earned_at DESC
    ");
    $stmt->execute([$user_id]);
    $badges = $stmt->fetchAll();

    // Prepare stats object
    $stats = [
        'level' => (int)$level,
        'total_points' => (int)$user['total_points'],
        'badge_count' => (int)$badge_count,
        'quiz_count' => (int)$quiz_count,
        'avg_score' => (float)round($avg_score, 2),
        'points_to_next_level' => (int)$points_to_next_level
    ];

    echo json_encode([
        'success' => true,
        'user' => [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'created_at' => $user['created_at']
        ],
        'stats' => $stats,
        'recent_quizzes' => $recent_quizzes,
        'badges' => $badges
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>

