<?php
header('Content-Type: application/json');
session_start();

// Destroy all session data
$_SESSION = array();
session_destroy();

echo json_encode(['success' => true, 'message' => 'Logged out successfully']);
?>