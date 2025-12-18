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
$data = json_decode(file_get_contents('php://input'), true);

$quiz_id = isset($data['quiz_id']) ? intval($data['quiz_id']) : null;
$answers = isset($data['answers']) ? $data['answers'] : [];

if (!$quiz_id || empty($answers)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

try {
    // Get the quiz details
    $stmt = $pdo->prepare("SELECT * FROM quizzes WHERE id = ?");
    $stmt->execute([$quiz_id]);
    $quiz = $stmt->fetch();

    if (!$quiz) {
        echo json_encode(['success' => false, 'message' => 'Quiz not found']);
        exit;
    }

    // Get all questions with correct answers
    $stmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ?");
    $stmt->execute([$quiz_id]);
    $questions = $stmt->fetchAll();

    // Calculate score
    $total_points = 0;
    $earned_points = 0;
    $correct_count = 0;
    $results = [];

    foreach ($questions as $question) {
        $question_id = $question['id'];
        $total_points += $question['points'];

        $user_answer = isset($answers[$question_id]) ? strtoupper($answers[$question_id]) : '';
        $is_correct = ($user_answer === $question['correct_answer']);

        if ($is_correct) {
            $earned_points += $question['points'];
            $correct_count++;
        }

        $results[] = [
            'question_id' => $question_id,
            'question' => $question['question_text'],
            'user_answer' => $user_answer,
            'correct_answer' => $question['correct_answer'],
            'is_correct' => $is_correct,
            'points_earned' => $is_correct ? $question['points'] : 0
        ];
    }

    $percentage = ($total_points > 0) ? round(($earned_points / $total_points) * 100, 2) : 0;
    $passed = $percentage >= $quiz['passing_score'];

    // Save quiz attempt
    $stmt = $pdo->prepare("
        INSERT INTO user_quiz_attempts (user_id, quiz_id, score, total_questions, percentage)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $quiz_id, $earned_points, count($questions), $percentage]);

    // Check for badge eligibility and award badges
    $badges_earned = [];

    // Wildlife Explorer - Complete first quiz
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_quiz_attempts WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $attempt_count = $stmt->fetchColumn();

    if ($attempt_count == 1) {
        awardBadge($pdo, $user_id, 1, $badges_earned); // Wildlife Explorer
    }

    // Difficulty-based badges
    if ($quiz['difficulty'] === 'beginner' && $percentage >= 70) {
        awardBadge($pdo, $user_id, 2, $badges_earned); // Conservation Rookie
    } elseif ($quiz['difficulty'] === 'intermediate' && $percentage >= 80) {
        awardBadge($pdo, $user_id, 3, $badges_earned); // Animal Expert
    } elseif ($quiz['difficulty'] === 'advanced' && $percentage >= 90) {
        awardBadge($pdo, $user_id, 4, $badges_earned); // Wildlife Guardian
    }

    // Perfect Score
    if ($percentage == 100) {
        awardBadge($pdo, $user_id, 5, $badges_earned); // Perfect Score
    }

    // Quick Learner - 3 quizzes in one day
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM user_quiz_attempts 
        WHERE user_id = ? AND DATE(completed_at) = CURDATE()
    ");
    $stmt->execute([$user_id]);
    $today_count = $stmt->fetchColumn();

    if ($today_count >= 3) {
        awardBadge($pdo, $user_id, 10, $badges_earned); // Quick Learner
    }

    // Update user total points
    $stmt = $pdo->prepare("UPDATE users SET total_points = total_points + ? WHERE id = ?");
    $stmt->execute([$earned_points, $user_id]);

    echo json_encode([
        'success' => true,
        'score' => $earned_points,
        'total_points' => $total_points,
        'percentage' => $percentage,
        'passed' => $passed,
        'correct_count' => $correct_count,
        'total_questions' => count($questions),
        'results' => $results,
        'badges_earned' => $badges_earned
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}

function awardBadge($pdo, $user_id, $badge_id, &$badges_earned)
{
    try {
        // Check if user already has this badge
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM user_badges WHERE user_id = ? AND badge_id = ?");
        $stmt->execute([$user_id, $badge_id]);
        $has_badge = $stmt->fetchColumn() > 0;

        if (!$has_badge) {
            // Award the badge
            $stmt = $pdo->prepare("INSERT INTO user_badges (user_id, badge_id) VALUES (?, ?)");
            $stmt->execute([$user_id, $badge_id]);

            // Get badge details
            $stmt = $pdo->prepare("SELECT * FROM badges WHERE id = ?");
            $stmt->execute([$badge_id]);
            $badge = $stmt->fetch();

            if ($badge) {
                $badges_earned[] = $badge;
            }
        }
    } catch (PDOException $e) {
        // Silently fail badge award, don't interrupt quiz submission
    }
}
?>