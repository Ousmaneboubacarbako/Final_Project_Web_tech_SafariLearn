-- Activity Log System
-- Simple table to track important user and admin actions

-- Create activity_log table
CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    username VARCHAR(50),
    action_type VARCHAR(50) NOT NULL,
    action_details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_action_type (action_type),
    INDEX idx_created_at (created_at)
);

-- Add some indexes for better performance
CREATE INDEX idx_user_action ON activity_log(user_id, action_type);
CREATE INDEX idx_date_action ON activity_log(created_at, action_type);

-- Sample data to show what it looks like (optional)
-- INSERT INTO activity_log (user_id, username, action_type, action_details, ip_address) VALUES
-- (1, 'admin', 'login', 'Successful login', '127.0.0.1'),
-- (1, 'admin', 'animal_add', 'Added animal: African Elephant', '127.0.0.1'),
-- (2, 'john', 'quiz_complete', 'Completed Wildlife Basics quiz - Score: 85%', '127.0.0.1'),
-- (2, 'john', 'badge_earned', 'Earned badge: Wildlife Explorer', '127.0.0.1');

-- Query to view recent activity (useful for testing)
-- SELECT 
--     al.id,
--     al.username,
--     al.action_type,
--     al.action_details,
--     al.ip_address,
--     DATE_FORMAT(al.created_at, '%Y-%m-%d %H:%i:%s') as timestamp
-- FROM activity_log al
-- ORDER BY al.created_at DESC
-- LIMIT 100;

-- Query to view activity by user
-- SELECT 
--     al.username,
--     COUNT(*) as total_actions,
--     al.action_type,
--     MAX(al.created_at) as last_action
-- FROM activity_log al
-- GROUP BY al.username, al.action_type
-- ORDER BY last_action DESC;

-- Clean up old logs (older than 90 days) - run this periodically
-- DELETE FROM activity_log WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);
