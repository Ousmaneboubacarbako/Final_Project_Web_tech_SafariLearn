<?php
header('Content-Type: application/json');
require 'db.php';

// Check if a specific ID is requested
$id = isset($_GET['id']) ? intval($_GET['id']) : null;

if ($id) {
    // Fetch single animal details
    $stmt = $pdo->prepare("SELECT * FROM animals WHERE id = ?");
    $stmt->execute([$id]);
    $animal = $stmt->fetch();

    if ($animal) {
        echo json_encode(['success' => true, 'data' => $animal]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Animal not found']);
    }
} else {
    // Fetch all animals
    $stmt = $pdo->query("SELECT * FROM animals ORDER BY name ASC");
    $animals = $stmt->fetchAll();
    echo json_encode(['success' => true, 'data' => $animals]);
}
?>