<?php
header('Content-Type: application/json');
require 'db.php';

try {
    // Check if total_points column exists
    $stmt = $pdo->query("
        SELECT COUNT(*) as count
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = 'safarilearn_db'
        AND TABLE_NAME = 'users'
        AND COLUMN_NAME = 'total_points'
    ");
    $result = $stmt->fetch();

    if ($result['count'] > 0) {
        echo json_encode([
            'success' => true,
            'message' => 'Database is already up to date!',
            'details' => 'The total_points column already exists in the users table.'
        ]);
        exit;
    }

    // Add the total_points column
    $pdo->exec("ALTER TABLE users ADD COLUMN total_points INT DEFAULT 0 AFTER password_hash");

    // Initialize total_points for existing users by calculating from their quiz attempts
    $pdo->exec("
        UPDATE users u
        SET total_points = (
            SELECT COALESCE(SUM(score), 0)
            FROM user_quiz_attempts
            WHERE user_id = u.id
        )
    ");

    // Verify the column was added
    $stmt = $pdo->query("
        SELECT COLUMN_NAME, COLUMN_TYPE, COLUMN_DEFAULT
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = 'safarilearn_db'
        AND TABLE_NAME = 'users'
        AND COLUMN_NAME = 'total_points'
    ");
    $columnInfo = $stmt->fetch();

    if ($columnInfo) {
        echo json_encode([
            'success' => true,
            'message' => 'Database updated successfully!',
            'details' => 'Added total_points column to users table and initialized points from existing quiz attempts.'
        ]);
    } else {
        throw new Exception('Column was not added successfully');
    }

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred',
        'details' => $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred',
        'details' => $e->getMessage()
    ]);
}
?>