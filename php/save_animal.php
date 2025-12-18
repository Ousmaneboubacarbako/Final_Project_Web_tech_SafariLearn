<?php
header('Content-Type: application/json');
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    $name = trim($data['name']);
    $scientific_name = trim($data['scientific_name']);
    $category = $data['category'];
    $conservation = $data['conservation'];
    $habitat = trim($data['habitat']);
    $diet = trim($data['diet']);
    $description = trim($data['description']);
    $behavior = trim($data['behavior'] ?? '');
    $conservation_efforts = trim($data['conservation_efforts'] ?? '');
    $threats = trim($data['threats'] ?? '');
    $lifespan = trim($data['lifespan'] ?? '');
    $weight = trim($data['weight'] ?? '');
    $size = trim($data['size'] ?? '');
    $speed = trim($data['speed'] ?? '');
    $population = trim($data['population'] ?? '');
    $gestation = trim($data['gestation'] ?? '');
    $image_url = trim($data['image_url']);

    if (empty($name) || empty($scientific_name)) {
        echo json_encode(['success' => false, 'message' => 'Name and Scientific Name are required.']);
        exit;
    }

    $sql = "INSERT INTO animals (name, scientific_name, category, conservation_status, habitat, diet, description, 
            behavior, conservation_efforts, threats, lifespan, weight, size, speed, population, gestation, image_url) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([
            $name,
            $scientific_name,
            $category,
            $conservation,
            $habitat,
            $diet,
            $description,
            $behavior,
            $conservation_efforts,
            $threats,
            $lifespan,
            $weight,
            $size,
            $speed,
            $population,
            $gestation,
            $image_url
        ]);
        echo json_encode(['success' => true, 'message' => 'Animal added successfully!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
}
?>