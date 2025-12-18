<?php
// Execute SQL to add video_url column and update elephant video
require_once 'db.php';

try {
    // Add video_url column to animals table
    $sql1 = "ALTER TABLE animals ADD COLUMN IF NOT EXISTS video_url VARCHAR(255) AFTER image_url";
    $conn->exec($sql1);
    echo "✓ Added video_url column to animals table\n";

    // Update elephant with YouTube video
    $sql2 = "UPDATE animals 
             SET video_url = 'https://www.youtube.com/watch?v=Aw6GkiCvcWs'
             WHERE name LIKE '%Elephant%'";
    $stmt = $conn->prepare($sql2);
    $stmt->execute();
    $rowsAffected = $stmt->rowCount();
    
    echo "✓ Updated $rowsAffected elephant record(s) with video URL\n";
    echo "\nVideo successfully added to elephant profile!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
