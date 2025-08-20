<?php
/**
 * Customer Manager Class
 * Handles customer management operations for staff members
 * 
 * @author SKYLAB BISTRO Development Team
 * @version 1.0.0
 */

class CustomerManager {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Get recent customers for staff dashboard
     * 
     * @return array Recent customers
     */
    public function getRecentCustomers() {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    c.id,
                    c.name,
                    c.email,
                    c.phone,
                    c.profile_image,
                    c.created_at,
                    c.last_visit,
                    COUNT(r.id) as total_reservations,
                    COUNT(CASE WHEN r.status = 'completed' THEN 1 END) as completed_reservations
                FROM customers c
                LEFT JOIN reservations r ON c.id = r.customer_id
                WHERE c.is_active = 1
                GROUP BY c.id
                ORDER BY c.last_visit DESC, c.created_at DESC
                LIMIT 10
            ");
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting recent customers: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get customer by ID with detailed information
     * 
     * @param int $customerId Customer ID
     * @return array|null Customer details or null
     */
    public function getCustomerById($customerId) {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    c.*,
                    COUNT(r.id) as total_reservations,
                    COUNT(CASE WHEN r.status = 'completed' THEN 1 END) as completed_reservations,
                    COUNT(CASE WHEN r.status = 'cancelled' THEN 1 END) as cancelled_reservations,
                    AVG(r.party_size) as avg_party_size,
                    MAX(r.reservation_date) as last_reservation_date,
                    SUM(CASE WHEN o.status = 'completed' THEN o.total_amount ELSE 0 END) as total_spent
                FROM customers c
                LEFT JOIN reservations r ON c.id = r.customer_id
                LEFT JOIN orders o ON c.id = o.customer_id
                WHERE c.id = ? AND c.is_active = 1
                GROUP BY c.id
            ");
            $stmt->execute([$customerId]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting customer by ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Search customers by name, email, or phone
     * 
     * @param string $searchTerm Search term
     * @return array Matching customers
     */
    public function searchCustomers($searchTerm) {
        try {
            $searchPattern = "%{$searchTerm}%";
            
            $stmt = $this->conn->prepare("
                SELECT 
                    c.id,
                    c.name,
                    c.email,
                    c.phone,
                    c.profile_image,
                    c.created_at,
                    c.last_visit,
                    COUNT(r.id) as total_reservations
                FROM customers c
                LEFT JOIN reservations r ON c.id = r.customer_id
                WHERE c.is_active = 1
                AND (c.name LIKE ? OR c.email LIKE ? OR c.phone LIKE ?)
                GROUP BY c.id
                ORDER BY c.name ASC
                LIMIT 50
            ");
            
            $stmt->execute([$searchPattern, $searchPattern, $searchPattern]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error searching customers: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Create new customer (staff can add customers)
     * 
     * @param array $customerData Customer data
     * @return array Result with success status and message
     */
    public function createCustomer($customerData) {
        try {
            // Validate required fields
            $requiredFields = ['name', 'email', 'phone'];
            foreach ($requiredFields as $field) {
                if (empty($customerData[$field])) {
                    return [
                        'success' => false,
                        'message' => "Missing required field: {$field}"
                    ];
                }
            }
            
            // Check if customer already exists
            if ($this->customerExists($customerData['email'], $customerData['phone'])) {
                return [
                    'success' => false,
                    'message' => 'Customer with this email or phone already exists'
                ];
            }
            
            // Insert customer
            $stmt = $this->conn->prepare("
                INSERT INTO customers (
                    name, email, phone, address, 
                    date_of_birth, preferences, notes,
                    created_at, created_by
                ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?)
            ");
            
            $stmt->execute([
                $customerData['name'],
                $customerData['email'],
                $customerData['phone'],
                $customerData['address'] ?? null,
                $customerData['date_of_birth'] ?? null,
                $customerData['preferences'] ?? null,
                $customerData['notes'] ?? null,
                $_SESSION['user_id'] ?? null
            ]);
            
            $customerId = $this->conn->lastInsertId();
            
            return [
                'success' => true,
                'message' => 'Customer created successfully',
                'customer_id' => $customerId
            ];
            
        } catch (Exception $e) {
            error_log("Error creating customer: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to create customer: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update customer information
     * 
     * @param int $customerId Customer ID
     * @param array $updateData Data to update
     * @return array Result with success status and message
     */
    public function updateCustomer($customerId, $updateData) {
        try {
            // Validate customer exists
            $existingCustomer = $this->getCustomerById($customerId);
            if (!$existingCustomer) {
                return [
                    'success' => false,
                    'message' => 'Customer not found'
                ];
            }
            
            // Build update query dynamically
            $updateFields = [];
            $params = [];
            
            $allowedFields = [
                'name', 'email', 'phone', 'address', 
                'date_of_birth', 'preferences', 'notes'
            ];
            
            foreach ($allowedFields as $field) {
                if (isset($updateData[$field])) {
                    $updateFields[] = "{$field} = ?";
                    $params[] = $updateData[$field];
                }
            }
            
            if (empty($updateFields)) {
                return [
                    'success' => false,
                    'message' => 'No valid fields to update'
                ];
            }
            
            $updateFields[] = 'updated_at = NOW()';
            $updateFields[] = 'updated_by = ?';
            $params[] = $_SESSION['user_id'] ?? null;
            $params[] = $customerId;
            
            $stmt = $this->conn->prepare("
                UPDATE customers 
                SET " . implode(', ', $updateFields) . "
                WHERE id = ?
            ");
            
            $stmt->execute($params);
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => true,
                    'message' => 'Customer updated successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'No changes made to customer'
                ];
            }
            
        } catch (Exception $e) {
            error_log("Error updating customer: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to update customer: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get customer reservation history
     * 
     * @param int $customerId Customer ID
     * @param int $limit Number of reservations to return
     * @return array Reservation history
     */
    public function getCustomerReservations($customerId, $limit = 20) {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    r.id,
                    r.reservation_date,
                    r.reservation_time,
                    r.party_size,
                    r.status,
                    r.special_requests,
                    r.table_id,
                    t.table_number,
                    r.created_at
                FROM reservations r
                LEFT JOIN tables t ON r.table_id = t.id
                WHERE r.customer_id = ?
                ORDER BY r.reservation_date DESC, r.reservation_time DESC
                LIMIT ?
            ");
            $stmt->execute([$customerId, $limit]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting customer reservations: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get customer order history
     * 
     * @param int $customerId Customer ID
     * @param int $limit Number of orders to return
     * @return array Order history
     */
    public function getCustomerOrders($customerId, $limit = 20) {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    o.id,
                    o.order_date,
                    o.total_amount,
                    o.status,
                    o.payment_method,
                    o.created_at
                FROM orders o
                WHERE o.customer_id = ?
                ORDER BY o.created_at DESC
                LIMIT ?
            ");
            $stmt->execute([$customerId, $limit]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting customer orders: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get customer preferences and notes
     * 
     * @param int $customerId Customer ID
     * @return array Customer preferences and notes
     */
    public function getCustomerPreferences($customerId) {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    preferences,
                    notes,
                    dietary_restrictions,
                    favorite_dishes,
                    preferred_seating,
                    special_requests
                FROM customers 
                WHERE id = ? AND is_active = 1
            ");
            $stmt->execute([$customerId]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting customer preferences: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Update customer preferences
     * 
     * @param int $customerId Customer ID
     * @param array $preferences Preferences data
     * @return array Result with success status and message
     */
    public function updateCustomerPreferences($customerId, $preferences) {
        try {
            $stmt = $this->conn->prepare("
                UPDATE customers 
                SET 
                    preferences = ?,
                    dietary_restrictions = ?,
                    favorite_dishes = ?,
                    preferred_seating = ?,
                    special_requests = ?,
                    updated_at = NOW(),
                    updated_by = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $preferences['preferences'] ?? null,
                $preferences['dietary_restrictions'] ?? null,
                $preferences['favorite_dishes'] ?? null,
                $preferences['preferred_seating'] ?? null,
                $preferences['special_requests'] ?? null,
                $_SESSION['user_id'] ?? null,
                $customerId
            ]);
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => true,
                    'message' => 'Customer preferences updated successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'No changes made to preferences'
                ];
            }
            
        } catch (Exception $e) {
            error_log("Error updating customer preferences: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to update preferences: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Check if customer already exists
     * 
     * @param string $email Customer email
     * @param string $phone Customer phone
     * @return bool True if customer exists
     */
    private function customerExists($email, $phone) {
        try {
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as count 
                FROM customers 
                WHERE (email = ? OR phone = ?) AND is_active = 1
            ");
            $stmt->execute([$email, $phone]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) ($result['count'] ?? 0) > 0;
            
        } catch (Exception $e) {
            error_log("Error checking customer existence: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get customer statistics for dashboard
     * 
     * @return array Customer statistics
     */
    public function getCustomerStatistics() {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    COUNT(*) as total_customers,
                    COUNT(CASE WHEN DATE(created_at) = CURDATE() THEN 1 END) as new_today,
                    COUNT(CASE WHEN DATE(last_visit) = CURDATE() THEN 1 END) as visited_today,
                    COUNT(CASE WHEN last_visit >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 1 END) as active_monthly,
                    AVG(CASE WHEN last_visit IS NOT NULL THEN DATEDIFF(CURDATE(), last_visit) END) as avg_days_since_visit
                FROM customers 
                WHERE is_active = 1
            ");
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_customers' => (int) ($result['total_customers'] ?? 0),
                'new_today' => (int) ($result['new_today'] ?? 0),
                'visited_today' => (int) ($result['visited_today'] ?? 0),
                'active_monthly' => (int) ($result['active_monthly'] ?? 0),
                'avg_days_since_visit' => round((float) ($result['avg_days_since_visit'] ?? 0), 1)
            ];
            
        } catch (Exception $e) {
            error_log("Error getting customer statistics: " . $e->getMessage());
            return [
                'total_customers' => 0,
                'new_today' => 0,
                'visited_today' => 0,
                'active_monthly' => 0,
                'avg_days_since_visit' => 0.0
            ];
        }
    }
}
?>
