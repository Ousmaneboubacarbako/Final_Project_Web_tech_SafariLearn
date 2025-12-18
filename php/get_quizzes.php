<?php
header('Content-Type: application/json');
require 'db.php';

try {
    // Get all quizzes with their details
    $stmt = $pdo->query("
        SELECT q.*, 
               (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) as total_questions
        FROM quizzes q
        ORDER BY 
            CASE q.difficulty
                WHEN 'beginner' THEN 1
                WHEN 'intermediate' THEN 2
                WHEN 'advanced' THEN 3
            END
    ");
    $quizzes = $stmt->fetchAll();

    echo json_encode(['success' => true, 'data' => $quizzes]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>