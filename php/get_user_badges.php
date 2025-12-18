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
    // Get user's earned badges
    $stmt = $pdo->prepare("
        SELECT b.*, ub.earned_at
        FROM user_badges ub
        JOIN badges b ON ub.badge_id = b.id
        WHERE ub.user_id = ?
        ORDER BY ub.earned_at DESC
    ");
    $stmt->execute([$user_id]);
    $earned_badges = $stmt->fetchAll();

    // Get all available badges
    $stmt = $pdo->query("SELECT * FROM badges ORDER BY difficulty, id");
    $all_badges = $stmt->fetchAll();

    // Get user stats
    $stmt = $pdo->prepare("SELECT total_points FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_quiz_attempts WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $quiz_count = $stmt->fetchColumn();

    echo json_encode([
        'success' => true,
        'earned_badges' => $earned_badges,
        'all_badges' => $all_badges,
        'total_points' => $user['total_points'] ?? 0,
        'quizzes_completed' => $quiz_count
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>