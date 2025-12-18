-- Database Update Script
-- This script adds missing columns to existing database tables
-- Safe to run multiple times (uses IF NOT EXISTS checks where possible)

USE safarilearn_db;

-- Add total_points column to users table if it doesn't exist
-- MySQL doesn't support IF NOT EXISTS for ALTER TABLE, so we need to check first
SET @dbname = 'safarilearn_db';
SET @tablename = 'users';
SET @columnname = 'total_points';
SET @preparedStatement = (SELECT IF(
  (
    SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
    WHERE
      (TABLE_SCHEMA = @dbname)
      AND (TABLE_NAME = @tablename)
      AND (COLUMN_NAME = @columnname)
  ) > 0,
  'SELECT "Column already exists" AS message;',
  'ALTER TABLE users ADD COLUMN total_points INT DEFAULT 0 AFTER password_hash;'
));

PREPARE alterIfNotExists FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;

-- Verify the column was added
SELECT 'Users table updated successfully!' AS status;
SELECT COLUMN_NAME, COLUMN_TYPE, COLUMN_DEFAULT 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = 'safarilearn_db' 
  AND TABLE_NAME = 'users'
ORDER BY ORDINAL_POSITION;
