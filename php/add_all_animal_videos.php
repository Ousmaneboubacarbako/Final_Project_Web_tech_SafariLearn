<?php
// Add video URLs for multiple animals
require_once 'db.php';

try {
    // First, ensure the video_url column exists
    $sql = "ALTER TABLE animals ADD COLUMN IF NOT EXISTS video_url VARCHAR(255) AFTER image_url";
    $conn->exec($sql);
    echo "✓ Ensured video_url column exists\n\n";

    // Map of animal names to their YouTube video URLs
    // PLEASE ADD THE ACTUAL YOUTUBE URLs HERE
    $animalVideos = [
        'Lion' => 'PASTE_LIONS_101_URL_HERE',
        'Giraffe' => 'PASTE_GIRAFFES_101_URL_HERE',
        'Cheetah' => 'PASTE_CHEETAHS_101_URL_HERE',
        'Leopard' => 'PASTE_LEOPARD_POUNCER_URL_HERE',
        'Zebra' => 'PASTE_ZEBRAS_DOCUMENTARY_URL_HERE',
        'Nile Crocodile' => 'PASTE_NILE_CROCODILE_URL_HERE',
        'Ostrich' => 'PASTE_OSTRICH_URL_HERE',
        'African Fish Eagle' => 'PASTE_AFRICAN_FISH_EAGLE_URL_HERE',
        'Leopard Tortoise' => 'PASTE_LEOPARD_TORTOISE_URL_HERE',
        'Shoebill' => 'PASTE_SHOEBILL_URL_HERE',
        'Secretary Bird' => 'PASTE_SECRETARY_BIRD_URL_HERE',
        'Black Rhinoceros' => 'PASTE_BLACK_RHINO_URL_HERE',
        'Elephant' => 'https://www.youtube.com/watch?v=Aw6GkiCvcWs' // Already added
    ];

    $updated = 0;
    $notFound = 0;

    foreach ($animalVideos as $animalName => $videoUrl) {
        // Skip placeholder URLs
        if (strpos($videoUrl, 'PASTE_') !== false) {
            echo "⚠ Skipping $animalName - Please add actual YouTube URL\n";
            continue;
        }

        // Update animal with video URL
        $sql = "UPDATE animals 
                SET video_url = :video_url 
                WHERE name LIKE :animal_name";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':video_url' => $videoUrl,
            ':animal_name' => '%' . $animalName . '%'
        ]);
        
        $rowCount = $stmt->rowCount();
        if ($rowCount > 0) {
            echo "✓ Updated $animalName with video URL ($rowCount record(s))\n";
            $updated++;
        } else {
            echo "✗ No records found for $animalName\n";
            $notFound++;
        }
    }

    echo "\n========== SUMMARY ==========\n";
    echo "✓ Successfully updated: $updated animals\n";
    echo "✗ Not found in database: $notFound animals\n";
    echo "============================\n";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
