<?php
session_start();
header('Content-Type: application/json');
require 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

// Get request method and action
$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents('php://input'), true);

try {
    switch ($method) {
        case 'PUT': // Update animal
            $animal_id = isset($data['id']) ? intval($data['id']) : 0;

            if ($animal_id <= 0) {
                throw new Exception('Invalid animal ID');
            }

            // Validate required fields
            if (empty($data['name']) || empty($data['category']) || empty($data['conservation_status'])) {
                throw new Exception('Name, category, and conservation status are required');
            }

            // Update animal
            $stmt = $pdo->prepare("
                UPDATE animals SET
                    name = ?,
                    scientific_name = ?,
                    category = ?,
                    conservation_status = ?,
                    habitat = ?,
                    diet = ?,
                    description = ?,
                    behavior = ?,
                    conservation_efforts = ?,
                    threats = ?,
                    lifespan = ?,
                    weight = ?,
                    size = ?,
                    speed = ?,
                    population = ?,
                    gestation = ?,
                    image_url = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $data['name'],
                $data['scientific_name'] ?? null,
                $data['category'],
                $data['conservation_status'],
                $data['habitat'] ?? null,
                $data['diet'] ?? null,
                $data['description'] ?? null,
                $data['behavior'] ?? null,
                $data['conservation_efforts'] ?? null,
                $data['threats'] ?? null,
                $data['lifespan'] ?? null,
                $data['weight'] ?? null,
                $data['size'] ?? null,
                $data['speed'] ?? null,
                $data['population'] ?? null,
                $data['gestation'] ?? null,
                $data['image_url'] ?? null,
                $animal_id
            ]);

            if ($stmt->rowCount() > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Animal updated successfully'
                ]);
            } else {
                // Check if animal exists
                $stmt = $pdo->prepare("SELECT id FROM animals WHERE id = ?");
                $stmt->execute([$animal_id]);
                if ($stmt->fetch()) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'No changes were made'
                    ]);
                } else {
                    throw new Exception('Animal not found');
                }
            }
            break;

        case 'DELETE': // Delete animal
            $animal_id = isset($data['id']) ? intval($data['id']) : 0;

            if ($animal_id <= 0) {
                throw new Exception('Invalid animal ID');
            }

            // Check if animal exists
            $stmt = $pdo->prepare("SELECT name FROM animals WHERE id = ?");
            $stmt->execute([$animal_id]);
            $animal = $stmt->fetch();

            if (!$animal) {
                throw new Exception('Animal not found');
            }

            // Delete animal
            $stmt = $pdo->prepare("DELETE FROM animals WHERE id = ?");
            $stmt->execute([$animal_id]);

            echo json_encode([
                'success' => true,
                'message' => "Animal '{$animal['name']}' deleted successfully"
            ]);
            break;

        case 'GET': // Get single animal for editing
            $animal_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

            if ($animal_id <= 0) {
                throw new Exception('Invalid animal ID');
            }

            $stmt = $pdo->prepare("SELECT * FROM animals WHERE id = ?");
            $stmt->execute([$animal_id]);
            $animal = $stmt->fetch();

            if (!$animal) {
                throw new Exception('Animal not found');
            }

            echo json_encode([
                'success' => true,
                'animal' => $animal
            ]);
            break;

        default:
            throw new Exception('Invalid request method');
    }

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>