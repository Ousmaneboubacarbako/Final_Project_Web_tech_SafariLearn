<?php
header('Content-Type: application/json');
require 'db.php';

$quiz_id = isset($_GET['quiz_id']) ? intval($_GET['quiz_id']) : null;

if (!$quiz_id) {
    echo json_encode(['success' => false, 'message' => 'Quiz ID is required']);
    exit;
}

try {
    // Get quiz details
    $stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
    $stmt->execute([$quiz_id]);
    $quiz = $stmt->fetch();

    if (!$quiz) {
        echo json_encode(['success' => false, 'message' => 'Quiz not found']);
        exit;
    }

    // Get questions for this quiz (without revealing correct answers yet)
    $stmt = $pdo->prepare("
        SELECT id, question_text, option_a, option_b, option_c, option_d, points
        FROM quiz_questions
        WHERE quiz_id = ?
        ORDER BY id
    ");
    $stmt->execute([$quiz_id]);
    $questions = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'quiz' => $quiz,
        'questions' => $questions
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>