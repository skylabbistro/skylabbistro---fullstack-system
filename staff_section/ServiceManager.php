<?php
/**
 * Service Manager Class
 * Handles service management operations for staff members
 * 
 * @author SKYLAB BISTRO Development Team
 * @version 1.0.0
 */

class ServiceManager {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Get upcoming services for staff dashboard
     * 
     * @return array Upcoming services
     */
    public function getUpcomingServices() {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    s.id,
                    s.service_name,
                    s.description,
                    s.start_time,
                    s.end_time,
                    s.service_date,
                    s.status,
                    s.max_capacity,
                    s.current_bookings,
                    s.location,
                    s.staff_assigned
                FROM services s
                WHERE s.service_date >= CURDATE()
                AND s.status IN ('scheduled', 'active')
                ORDER BY s.service_date ASC, s.start_time ASC
                LIMIT 10
            ");
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting upcoming services: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get all services with filtering options
     * 
     * @param array $filters Filter options
     * @return array Services matching filters
     */
    public function getServices($filters = []) {
        try {
            $whereConditions = ['1=1'];
            $params = [];
            
            // Date filter
            if (!empty($filters['date'])) {
                $whereConditions[] = 'DATE(s.service_date) = ?';
                $params[] = $filters['date'];
            }
            
            // Date range filter
            if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
                $whereConditions[] = 's.service_date BETWEEN ? AND ?';
                $params[] = $filters['start_date'];
                $params[] = $filters['end_date'];
            }
            
            // Status filter
            if (!empty($filters['status'])) {
                $whereConditions[] = 's.status = ?';
                $params[] = $filters['status'];
            }
            
            // Service type filter
            if (!empty($filters['service_type'])) {
                $whereConditions[] = 's.service_type = ?';
                $params[] = $filters['service_type'];
            }
            
            $stmt = $this->conn->prepare("
                SELECT 
                    s.*,
                    COUNT(b.id) as total_bookings,
                    COUNT(CASE WHEN b.status = 'confirmed' THEN 1 END) as confirmed_bookings
                FROM services s
                LEFT JOIN service_bookings b ON s.id = b.service_id
                WHERE " . implode(' AND ', $whereConditions) . "
                GROUP BY s.id
                ORDER BY s.service_date DESC, s.start_time DESC
                LIMIT ?
            ");
            
            $limit = $filters['limit'] ?? 50;
            $params[] = $limit;
            $stmt->execute($params);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting services: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Create new service (staff can manage services)
     * 
     * @param array $serviceData Service data
     * @return array Result with success status and message
     */
    public function createService($serviceData) {
        try {
            // Validate required fields
            $requiredFields = ['service_name', 'service_date', 'start_time', 'end_time'];
            foreach ($requiredFields as $field) {
                if (empty($serviceData[$field])) {
                    return [
                        'success' => false,
                        'message' => "Missing required field: {$field}"
                    ];
                }
            }
            
            // Check for time conflicts
            if ($this->hasTimeConflict($serviceData['service_date'], $serviceData['start_time'], $serviceData['end_time'])) {
                return [
                    'success' => false,
                    'message' => 'Service time conflicts with existing services'
                ];
            }
            
            // Insert service
            $stmt = $this->conn->prepare("
                INSERT INTO services (
                    service_name, description, service_type,
                    service_date, start_time, end_time,
                    max_capacity, location, staff_assigned,
                    status, created_at, created_by
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'scheduled', NOW(), ?)
            ");
            
            $stmt->execute([
                $serviceData['service_name'],
                $serviceData['description'] ?? null,
                $serviceData['service_type'] ?? 'general',
                $serviceData['service_date'],
                $serviceData['start_time'],
                $serviceData['end_time'],
                $serviceData['max_capacity'] ?? null,
                $serviceData['location'] ?? null,
                $serviceData['staff_assigned'] ?? null,
                $_SESSION['user_id'] ?? null
            ]);
            
            $serviceId = $this->conn->lastInsertId();
            
            return [
                'success' => true,
                'message' => 'Service created successfully',
                'service_id' => $serviceId
            ];
            
        } catch (Exception $e) {
            error_log("Error creating service: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to create service: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update service information
     * 
     * @param int $serviceId Service ID
     * @param array $updateData Data to update
     * @return array Result with success status and message
     */
    public function updateService($serviceId, $updateData) {
        try {
            // Validate service exists
            $existingService = $this->getServiceById($serviceId);
            if (!$existingService) {
                return [
                    'success' => false,
                    'message' => 'Service not found'
                ];
            }
            
            // Check for time conflicts if time is being updated
            if (isset($updateData['start_time']) || isset($updateData['end_time']) || isset($updateData['service_date'])) {
                $startTime = $updateData['start_time'] ?? $existingService['start_time'];
                $endTime = $updateData['end_time'] ?? $existingService['end_time'];
                $serviceDate = $updateData['service_date'] ?? $existingService['service_date'];
                
                if ($this->hasTimeConflict($serviceDate, $startTime, $endTime, $serviceId)) {
                    return [
                        'success' => false,
                        'message' => 'Updated service time conflicts with existing services'
                    ];
                }
            }
            
            // Build update query dynamically
            $updateFields = [];
            $params = [];
            
            $allowedFields = [
                'service_name', 'description', 'service_type',
                'service_date', 'start_time', 'end_time',
                'max_capacity', 'location', 'staff_assigned', 'status'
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
            $params[] = $serviceId;
            
            $stmt = $this->conn->prepare("
                UPDATE services 
                SET " . implode(', ', $updateFields) . "
                WHERE id = ?
            ");
            
            $stmt->execute($params);
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => true,
                    'message' => 'Service updated successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'No changes made to service'
                ];
            }
            
        } catch (Exception $e) {
            error_log("Error updating service: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to update service: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Get service by ID
     * 
     * @param int $serviceId Service ID
     * @return array|null Service details or null
     */
    public function getServiceById($serviceId) {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    s.*,
                    COUNT(b.id) as total_bookings,
                    COUNT(CASE WHEN b.status = 'confirmed' THEN 1 END) as confirmed_bookings
                FROM services s
                LEFT JOIN service_bookings b ON s.id = b.service_id
                WHERE s.id = ?
                GROUP BY s.id
            ");
            $stmt->execute([$serviceId]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting service by ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Get service bookings
     * 
     * @param int $serviceId Service ID
     * @return array Service bookings
     */
    public function getServiceBookings($serviceId) {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    b.*,
                    c.name as customer_name,
                    c.email as customer_email,
                    c.phone as customer_phone
                FROM service_bookings b
                LEFT JOIN customers c ON b.customer_id = c.id
                WHERE b.service_id = ?
                ORDER BY b.booking_date ASC
            ");
            $stmt->execute([$serviceId]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting service bookings: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Book customer for service
     * 
     * @param int $serviceId Service ID
     * @param int $customerId Customer ID
     * @param array $bookingData Additional booking data
     * @return array Result with success status and message
     */
    public function bookCustomerForService($serviceId, $customerId, $bookingData = []) {
        try {
            // Check if service exists and has capacity
            $service = $this->getServiceById($serviceId);
            if (!$service) {
                return [
                    'success' => false,
                    'message' => 'Service not found'
                ];
            }
            
            if ($service['status'] !== 'scheduled' && $service['status'] !== 'active') {
                return [
                    'success' => false,
                    'message' => 'Service is not available for booking'
                ];
            }
            
            // Check capacity
            if ($service['max_capacity'] && $service['confirmed_bookings'] >= $service['max_capacity']) {
                return [
                    'success' => false,
                    'message' => 'Service is at full capacity'
                ];
            }
            
            // Check if customer is already booked
            if ($this->isCustomerBooked($serviceId, $customerId)) {
                return [
                    'success' => false,
                    'message' => 'Customer is already booked for this service'
                ];
            }
            
            // Create booking
            $stmt = $this->conn->prepare("
                INSERT INTO service_bookings (
                    service_id, customer_id, booking_date,
                    special_requests, status, created_at, created_by
                ) VALUES (?, ?, NOW(), ?, 'confirmed', NOW(), ?)
            ");
            
            $stmt->execute([
                $serviceId,
                $customerId,
                $bookingData['special_requests'] ?? null,
                $_SESSION['user_id'] ?? null
            ]);
            
            $bookingId = $this->conn->lastInsertId();
            
            return [
                'success' => true,
                'message' => 'Customer booked successfully for service',
                'booking_id' => $bookingId
            ];
            
        } catch (Exception $e) {
            error_log("Error booking customer for service: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to book customer: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update service booking status
     * 
     * @param int $bookingId Booking ID
     * @param string $status New status
     * @return array Result with success status and message
     */
    public function updateBookingStatus($bookingId, $status) {
        try {
            $validStatuses = ['confirmed', 'cancelled', 'completed', 'no_show'];
            
            if (!in_array($status, $validStatuses)) {
                return [
                    'success' => false,
                    'message' => 'Invalid status provided'
                ];
            }
            
            $stmt = $this->conn->prepare("
                UPDATE service_bookings 
                SET status = ?, updated_at = NOW(), updated_by = ?
                WHERE id = ?
            ");
            
            $stmt->execute([$status, $_SESSION['user_id'] ?? null, $bookingId]);
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => true,
                    'message' => 'Booking status updated successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Booking not found or no changes made'
                ];
            }
            
        } catch (Exception $e) {
            error_log("Error updating booking status: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to update booking status: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Check for time conflicts with existing services
     * 
     * @param string $date Service date
     * @param string $startTime Start time
     * @param string $endTime End time
     * @param int $excludeServiceId Service ID to exclude from conflict check
     * @return bool True if there's a time conflict
     */
    private function hasTimeConflict($date, $startTime, $endTime, $excludeServiceId = null) {
        try {
            $whereConditions = [
                'DATE(service_date) = ?',
                'status IN (?, ?)',
                '((start_time < ? AND end_time > ?) OR (start_time < ? AND end_time > ?) OR (start_time >= ? AND start_time < ?))'
            ];
            
            $params = [
                $date,
                'scheduled', 'active',
                $endTime, $startTime,
                $endTime, $startTime,
                $startTime, $endTime
            ];
            
            if ($excludeServiceId) {
                $whereConditions[] = 'id != ?';
                $params[] = $excludeServiceId;
            }
            
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as count
                FROM services 
                WHERE " . implode(' AND ', $whereConditions)
            );
            
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) ($result['count'] ?? 0) > 0;
            
        } catch (Exception $e) {
            error_log("Error checking time conflicts: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if customer is already booked for a service
     * 
     * @param int $serviceId Service ID
     * @param int $customerId Customer ID
     * @return bool True if customer is already booked
     */
    private function isCustomerBooked($serviceId, $customerId) {
        try {
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as count
                FROM service_bookings 
                WHERE service_id = ? AND customer_id = ? AND status != 'cancelled'
            ");
            $stmt->execute([$serviceId, $customerId]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) ($result['count'] ?? 0) > 0;
            
        } catch (Exception $e) {
            error_log("Error checking if customer is booked: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get service statistics for dashboard
     * 
     * @return array Service statistics
     */
    public function getServiceStatistics() {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    COUNT(*) as total_services,
                    COUNT(CASE WHEN DATE(service_date) = CURDATE() THEN 1 END) as today_services,
                    COUNT(CASE WHEN status = 'scheduled' THEN 1 END) as scheduled_services,
                    COUNT(CASE WHEN status = 'active' THEN 1 END) as active_services,
                    COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_services,
                    AVG(CASE WHEN status = 'completed' THEN 
                        TIMESTAMPDIFF(MINUTE, start_time, end_time) END) as avg_duration_minutes
                FROM services 
                WHERE service_date >= CURDATE() - INTERVAL 30 DAY
            ");
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return [
                'total_services' => (int) ($result['total_services'] ?? 0),
                'today_services' => (int) ($result['today_services'] ?? 0),
                'scheduled_services' => (int) ($result['scheduled_services'] ?? 0),
                'active_services' => (int) ($result['active_services'] ?? 0),
                'completed_services' => (int) ($result['completed_services'] ?? 0),
                'avg_duration_minutes' => round((float) ($result['avg_duration_minutes'] ?? 0), 1)
            ];
            
        } catch (Exception $e) {
            error_log("Error getting service statistics: " . $e->getMessage());
            return [
                'total_services' => 0,
                'today_services' => 0,
                'scheduled_services' => 0,
                'active_services' => 0,
                'completed_services' => 0,
                'avg_duration_minutes' => 0.0
            ];
        }
    }
}
?>
