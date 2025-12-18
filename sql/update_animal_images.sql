-- ========================================================
-- UPDATE SCRIPT: Replace Animal Images with Local Files
-- ========================================================
-- Run this AFTER you've imported the main database.sql
-- This will update animals to use your custom images
-- Total: 10 custom images
-- ========================================================

USE safarilearn_db;

-- ==================== BATCH 1: Reptiles & Birds ====================

-- Update Leopard Tortoise
UPDATE animals 
SET image_url = '../images/animals/leopard_tortoise.jpg'
WHERE name = 'Leopard Tortoise';

-- Update Panther Chameleon
UPDATE animals 
SET image_url = '../images/animals/chameleon.jpg'
WHERE name = 'Chameleon (Panther)';

-- Update Shoebill Stork
UPDATE animals 
SET image_url = '../images/animals/shoebill_stork.jpg'
WHERE name = 'Shoebill Stork';

-- Update African Rock Python
UPDATE animals 
SET image_url = '../images/animals/african_rock_python.jpg'
WHERE name = 'African Rock Python';

-- Update Ostrich
UPDATE animals 
SET image_url = '../images/animals/ostrich.jpg'
WHERE name = 'Ostrich';

-- ==================== BATCH 2: Mammals & Birds ====================

-- Update Grey Crowned Crane
UPDATE animals 
SET image_url = '../images/animals/grey_crowned_crane.jpg'
WHERE name = 'Grey Crowned Crane';

-- Update Zebra
UPDATE animals 
SET image_url = '../images/animals/zebra.jpg'
WHERE name = 'Zebra';

-- Update African Leopard
UPDATE animals 
SET image_url = '../images/animals/african_leopard.jpg'
WHERE name = 'African Leopard';

-- Update Black Rhinoceros
UPDATE animals 
SET image_url = '../images/animals/black_rhinoceros.jpg'
WHERE name = 'Black Rhinoceros';

-- Update African Fish Eagle
UPDATE animals 
SET image_url = '../images/animals/african_fish_eagle.jpg'
WHERE name = 'African Fish Eagle';

-- ==================== VERIFICATION ====================

-- Verify all changes
SELECT id, name, category, conservation_status, image_url 
FROM animals 
WHERE name IN (
    'Leopard Tortoise', 
    'Chameleon (Panther)', 
    'Shoebill Stork', 
    'African Rock Python', 
    'Ostrich',
    'Grey Crowned Crane',
    'Zebra',
    'African Leopard',
    'Black Rhinoceros',
    'African Fish Eagle'
)
ORDER BY category, name;
