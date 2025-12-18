-- Add video_url column to animals table
ALTER TABLE animals ADD COLUMN video_url VARCHAR(255) AFTER image_url;

-- Update elephant with YouTube video
UPDATE animals 
SET video_url = 'https://www.youtube.com/watch?v=Aw6GkiCvcWs'
WHERE name = 'African Elephant' OR name = 'Elephant' OR name LIKE '%Elephant%';
