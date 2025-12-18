<?php
header('Content-Type: application/json');
session_start();
require 'db.php';
require 'activity_logger.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    $email = trim($data['email']);
    $password = $data['password'];

    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Please enter verify email and password.']);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // Password correct
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Log successful login
        logActivity('login', 'Successful login', $user['id'], $user['username']);

        echo json_encode(['success' => true, 'message' => 'Login successful!']);
    } else {
        // Log failed login attempt
        logActivity('login_failed', "Failed login attempt for email: $email", null, $email);

        echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
    }
}
?>