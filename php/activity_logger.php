<?php
// Simple Activity Logger
// Include this file wherever you need to log activities

require_once 'db.php';

class ActivityLogger
{
    private static $pdo;

    private static function init()
    {
        global $pdo;
        self::$pdo = $pdo;
    }

    /**
     * Log an activity
     * 
     * @param string $action_type - Type of action (login, logout, quiz_complete, etc.)
     * @param string $action_details - Details about the action
     * @param int|null $user_id - User ID (optional, defaults to session user)
     * @param string|null $username - Username (optional, defaults to session user)
     */
    public static function log($action_type, $action_details = '', $user_id = null, $username = null)
    {
        try {
            self::init();

            // Get user info from session if not provided
            if ($user_id === null && isset($_SESSION['user_id'])) {
                $user_id = $_SESSION['user_id'];
            }
            if ($username === null && isset($_SESSION['username'])) {
                $username = $_SESSION['username'];
            }

            // Get IP address
            $ip_address = self::getClientIP();

            // Insert log entry
            $stmt = self::$pdo->prepare("
                INSERT INTO activity_log (user_id, username, action_type, action_details, ip_address)
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $user_id,
                $username,
                $action_type,
                $action_details,
                $ip_address
            ]);

            return true;

        } catch (Exception $e) {
            // Silently fail - don't break the app if logging fails
            error_log("Activity log error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get client IP address
     */
    private static function getClientIP()
    {
        $ip = '';

        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        }

        return $ip;
    }

    /**
     * Get recent activity logs
     * 
     * @param int $limit - Number of records to fetch
     * @param string $action_type - Filter by action type (optional)
     * @param int $user_id - Filter by user ID (optional)
     */
    public static function getRecent($limit = 100, $action_type = null, $user_id = null)
    {
        try {
            self::init();

            $sql = "SELECT * FROM activity_log WHERE 1=1";
            $params = [];

            if ($action_type) {
                $sql .= " AND action_type = ?";
                $params[] = $action_type;
            }

            if ($user_id) {
                $sql .= " AND user_id = ?";
                $params[] = $user_id;
            }

            $sql .= " ORDER BY created_at DESC LIMIT ?";
            $params[] = $limit;

            $stmt = self::$pdo->prepare($sql);
            $stmt->execute($params);

            return $stmt->fetchAll();

        } catch (Exception $e) {
            error_log("Error fetching activity logs: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get activity statistics
     */
    public static function getStats()
    {
        try {
            self::init();

            // Total activities today
            $stmt = self::$pdo->query("
                SELECT COUNT(*) as count 
                FROM activity_log 
                WHERE DATE(created_at) = CURDATE()
            ");
            $today = $stmt->fetchColumn();

            // Total activities this week
            $stmt = self::$pdo->query("
                SELECT COUNT(*) as count 
                FROM activity_log 
                WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            ");
            $week = $stmt->fetchColumn();

            // Most active user
            $stmt = self::$pdo->query("
                SELECT username, COUNT(*) as count 
                FROM activity_log 
                WHERE username IS NOT NULL
                GROUP BY username 
                ORDER BY count DESC 
                LIMIT 1
            ");
            $active_user = $stmt->fetch();

            // Most common action
            $stmt = self::$pdo->query("
                SELECT action_type, COUNT(*) as count 
                FROM activity_log 
                GROUP BY action_type 
                ORDER BY count DESC 
                LIMIT 1
            ");
            $common_action = $stmt->fetch();

            return [
                'today_count' => $today,
                'week_count' => $week,
                'most_active_user' => $active_user['username'] ?? 'N/A',
                'most_active_user_count' => $active_user['count'] ?? 0,
                'most_common_action' => $common_action['action_type'] ?? 'N/A',
                'most_common_action_count' => $common_action['count'] ?? 0
            ];

        } catch (Exception $e) {
            error_log("Error getting activity stats: " . $e->getMessage());
            return null;
        }
    }
}

// Convenience function
function logActivity($action_type, $action_details = '', $user_id = null, $username = null)
{
    return ActivityLogger::log($action_type, $action_details, $user_id, $username);
}
?>