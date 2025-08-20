<?php
class LoginRecord
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    
    public function getAll()
    {
        $sql = 'SELECT lh.id, lh.user_id, lh.username, lh.`role`, lh.login_time, lh.ip_address, lh.status, u.Username as `current_username`, u.`Role` as `current_role`
                FROM login_history lh
                LEFT JOIN users u ON lh.user_id = u.User_ID
                ORDER BY lh.login_time DESC';
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get unique users with their login statistics
     */
    public function getUniqueUsers()
    {
        $sql = 'SELECT 
                    lh.user_id,
                    lh.username,
                    lh.`role`,
                    u.Username as `current_username`,
                    u.`Role` as `current_role`,
                    COUNT(*) as login_count,
                    MAX(lh.login_time) as last_login,
                    MIN(lh.login_time) as first_login,
                    SUM(CASE WHEN LOWER(lh.status) = "success" THEN 1 ELSE 0 END) as successful_logins,
                    SUM(CASE WHEN LOWER(lh.status) != "success" THEN 1 ELSE 0 END) as failed_logins
                FROM login_history lh
                LEFT JOIN users u ON lh.user_id = u.User_ID
                GROUP BY lh.user_id, lh.username, lh.`role`
                ORDER BY last_login DESC';
        
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get detailed login history for a specific user
     */
    public function getUserLoginHistory($userId)
    {
        $sql = 'SELECT 
                    lh.id,
                    lh.user_id,
                    lh.username,
                    lh.`role`,
                    lh.login_time,
                    lh.ip_address,
                    lh.status,
                    u.Username as `current_username`,
                    u.`Role` as `current_role`
                FROM login_history lh
                LEFT JOIN users u ON lh.user_id = u.User_ID
                WHERE lh.user_id = :user_id
                ORDER BY lh.login_time DESC';
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get user statistics for dashboard
     */
    public function getUserStats()
    {
        $sql = 'SELECT 
                    COUNT(DISTINCT user_id) as unique_users,
                    COUNT(*) as total_logins,
                    SUM(CASE WHEN LOWER(status) = "success" THEN 1 ELSE 0 END) as successful_logins,
                    SUM(CASE WHEN LOWER(status) != "success" THEN 1 ELSE 0 END) as failed_logins,
                    MAX(login_time) as latest_login
                FROM login_history';
        
        $stmt = $this->conn->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
