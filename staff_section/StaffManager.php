<?php
/**
 * Staff Manager Class
 * Handles staff dashboard operations and data management
 * 
 * @author SKYLAB BISTRO Development Team
 * @version 1.0.0
 */

class StaffManager {
    private $conn;
    private $tablePrefix = 'staff_';
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Get comprehensive dashboard data for staff
     * 
     * @return array Dashboard statistics and data
     */
    public function getDashboardData() {
        try {
            $data = [
                'today_reservations' => $this->getTodayReservationsCount(),
                'pending_reservations' => $this->getPendingReservationsCount(),
                'new_customers' => $this->getNewCustomersTodayCount(),
                'active_orders' => $this->getActiveOrdersCount(),
                'total_revenue_today' => $this->getTodayRevenue(),
                'average_party_size' => $this->getAveragePartySize(),
                'peak_hours' => $this->getPeakHours(),
                'table_utilization' => $this->getTableUtilization()
            ];
            
            return $data;
            
        } catch (Exception $e) {
            error_log("Error getting dashboard data: " . $e->getMessage());
            return $this->getDefaultDashboardData();
        }
    }
    
    /**
     * Get count of today's reservations
     * 
     * @return int Number of reservations today
     */
    private function getTodayReservationsCount() {
        try {
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as count 
                FROM reservations 
                WHERE DATE(reservation_date) = CURDATE()
                AND status IN ('confirmed', 'pending', 'seated')
            ");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) ($result['count'] ?? 0);
            
        } catch (Exception $e) {
            error_log("Error getting today's reservations count: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get count of pending reservations
     * 
     * @return int Number of pending reservations
     */
    private function getPendingReservationsCount() {
        try {
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as count 
                FROM reservations 
                WHERE status = 'pending'
                AND reservation_date >= CURDATE()
            ");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) ($result['count'] ?? 0);
            
        } catch (Exception $e) {
            error_log("Error getting pending reservations count: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get count of new customers today
     * 
     * @return int Number of new customers today
     */
    private function getNewCustomersTodayCount() {
        try {
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as count 
                FROM customers 
                WHERE DATE(created_at) = CURDATE()
            ");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) ($result['count'] ?? 0);
            
        } catch (Exception $e) {
            error_log("Error getting new customers count: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get count of active orders
     * 
     * @return int Number of active orders
     */
    private function getActiveOrdersCount() {
        try {
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as count 
                FROM orders 
                WHERE status IN ('pending', 'preparing', 'ready')
                AND DATE(created_at) = CURDATE()
            ");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) ($result['count'] ?? 0);
            
        } catch (Exception $e) {
            error_log("Error getting active orders count: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get today's revenue
     * 
     * @return float Today's total revenue
     */
    private function getTodayRevenue() {
        try {
            $stmt = $this->conn->prepare("
                SELECT COALESCE(SUM(total_amount), 0) as total 
                FROM orders 
                WHERE DATE(created_at) = CURDATE()
                AND status = 'completed'
            ");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (float) ($result['total'] ?? 0.00);
            
        } catch (Exception $e) {
            error_log("Error getting today's revenue: " . $e->getMessage());
            return 0.00;
        }
    }
    
    /**
     * Get average party size for today
     * 
     * @return float Average party size
     */
    private function getAveragePartySize() {
        try {
            $stmt = $this->conn->prepare("
                SELECT COALESCE(AVG(party_size), 0) as average 
                FROM reservations 
                WHERE DATE(reservation_date) = CURDATE()
                AND status IN ('confirmed', 'seated')
            ");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return round((float) ($result['average'] ?? 0), 1);
            
        } catch (Exception $e) {
            error_log("Error getting average party size: " . $e->getMessage());
            return 0.0;
        }
    }
    
    /**
     * Get peak hours for today
     * 
     * @return array Peak hours data
     */
    private function getPeakHours() {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    HOUR(reservation_time) as hour,
                    COUNT(*) as count
                FROM reservations 
                WHERE DATE(reservation_date) = CURDATE()
                AND status IN ('confirmed', 'seated')
                GROUP BY HOUR(reservation_time)
                ORDER BY count DESC
                LIMIT 3
            ");
            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $peakHours = [];
            foreach ($results as $row) {
                $peakHours[] = [
                    'hour' => $row['hour'],
                    'count' => (int) $row['count'],
                    'time_range' => $this->formatHourRange($row['hour'])
                ];
            }
            
            return $peakHours;
            
        } catch (Exception $e) {
            error_log("Error getting peak hours: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get table utilization percentage
     * 
     * @return float Table utilization percentage
     */
    private function getTableUtilization() {
        try {
            // Get total tables
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as total_tables 
                FROM tables 
                WHERE is_active = 1
            ");
            $stmt->execute();
            $totalTables = $stmt->fetch(PDO::FETCH_ASSOC);
            $totalTables = (int) ($totalTables['total_tables'] ?? 1);
            
            // Get occupied tables
            $stmt = $this->conn->prepare("
                SELECT COUNT(DISTINCT table_id) as occupied_tables 
                FROM reservations 
                WHERE DATE(reservation_date) = CURDATE()
                AND status IN ('confirmed', 'seated')
                AND table_id IS NOT NULL
            ");
            $stmt->execute();
            $occupiedTables = $stmt->fetch(PDO::FETCH_ASSOC);
            $occupiedTables = (int) ($occupiedTables['occupied_tables'] ?? 0);
            
            if ($totalTables > 0) {
                return round(($occupiedTables / $totalTables) * 100, 1);
            }
            
            return 0.0;
            
        } catch (Exception $e) {
            error_log("Error getting table utilization: " . $e->getMessage());
            return 0.0;
        }
    }
    
    /**
     * Format hour range for display
     * 
     * @param int $hour Hour in 24-hour format
     * @return string Formatted time range
     */
    private function formatHourRange($hour) {
        $startHour = $hour;
        $endHour = $hour + 1;
        
        $startTime = sprintf('%02d:00', $startHour);
        $endTime = sprintf('%02d:00', $endHour);
        
        return $startTime . ' - ' . $endTime;
    }
    
    /**
     * Get default dashboard data when errors occur
     * 
     * @return array Default dashboard data
     */
    private function getDefaultDashboardData() {
        return [
            'today_reservations' => 0,
            'pending_reservations' => 0,
            'new_customers' => 0,
            'active_orders' => 0,
            'total_revenue_today' => 0.00,
            'average_party_size' => 0.0,
            'peak_hours' => [],
            'table_utilization' => 0.0
        ];
    }
    
    /**
     * Get staff member information
     * 
     * @param int $staffId Staff member ID
     * @return array Staff member data
     */
    public function getStaffMember($staffId) {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    id, name, email, role, phone, 
                    created_at, last_login, is_active
                FROM staff 
                WHERE id = ? AND is_active = 1
            ");
            $stmt->execute([$staffId]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting staff member: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Update staff member last login
     * 
     * @param int $staffId Staff member ID
     * @return bool Success status
     */
    public function updateLastLogin($staffId) {
        try {
            $stmt = $this->conn->prepare("
                UPDATE staff 
                SET last_login = NOW() 
                WHERE id = ?
            ");
            
            return $stmt->execute([$staffId]);
            
        } catch (Exception $e) {
            error_log("Error updating staff last login: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get staff performance metrics
     * 
     * @param int $staffId Staff member ID
     * @param string $period Period (today, week, month)
     * @return array Performance metrics
     */
    public function getStaffPerformance($staffId, $period = 'today') {
        try {
            $dateCondition = $this->getDateCondition($period);
            
            $stmt = $this->conn->prepare("
                SELECT 
                    COUNT(*) as total_reservations,
                    COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_reservations,
                    COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled_reservations,
                    AVG(CASE WHEN status = 'completed' THEN party_size END) as avg_party_size
                FROM reservations 
                WHERE staff_id = ? 
                AND {$dateCondition}
            ");
            $stmt->execute([$staffId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_reservations' => (int) ($result['total_reservations'] ?? 0),
                'completed_reservations' => (int) ($result['completed_reservations'] ?? 0),
                'cancelled_reservations' => (int) ($result['cancelled_reservations'] ?? 0),
                'avg_party_size' => round((float) ($result['avg_party_size'] ?? 0), 1),
                'completion_rate' => $this->calculateCompletionRate(
                    $result['total_reservations'] ?? 0,
                    $result['completed_reservations'] ?? 0
                )
            ];
            
        } catch (Exception $e) {
            error_log("Error getting staff performance: " . $e->getMessage());
            return $this->getDefaultPerformanceData();
        }
    }
    
    /**
     * Get date condition for different periods
     * 
     * @param string $period Period type
     * @return string SQL date condition
     */
    private function getDateCondition($period) {
        switch ($period) {
            case 'week':
                return 'reservation_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)';
            case 'month':
                return 'reservation_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)';
            case 'today':
            default:
                return 'DATE(reservation_date) = CURDATE()';
        }
    }
    
    /**
     * Calculate completion rate percentage
     * 
     * @param int $total Total reservations
     * @param int $completed Completed reservations
     * @return float Completion rate percentage
     */
    private function calculateCompletionRate($total, $completed) {
        if ($total > 0) {
            return round(($completed / $total) * 100, 1);
        }
        return 0.0;
    }
    
    /**
     * Get default performance data
     * 
     * @return array Default performance data
     */
    private function getDefaultPerformanceData() {
        return [
            'total_reservations' => 0,
            'completed_reservations' => 0,
            'cancelled_reservations' => 0,
            'avg_party_size' => 0.0,
            'completion_rate' => 0.0
        ];
    }
}
?>
