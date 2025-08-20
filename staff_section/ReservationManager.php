<?php
/**
 * Reservation Manager Class
 * Handles reservation operations for staff members
 * 
 * @author SKYLAB BISTRO Development Team
 * @version 1.0.0
 */

class ReservationManager {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    /**
     * Get pending reservations for staff review
     * 
     * @return array Pending reservations
     */
    public function getPendingReservations() {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    r.id,
                    r.customer_name,
                    r.customer_email,
                    r.customer_phone,
                    r.reservation_date,
                    r.reservation_time,
                    r.party_size,
                    r.special_requests,
                    r.status,
                    r.created_at,
                    r.table_id,
                    t.table_number,
                    t.capacity
                FROM reservations r
                LEFT JOIN tables t ON r.table_id = t.id
                WHERE r.status = 'pending'
                AND r.reservation_date >= CURDATE()
                ORDER BY r.reservation_date ASC, r.reservation_time ASC
                LIMIT 20
            ");
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting pending reservations: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get today's reservations for staff schedule
     * 
     * @return array Today's reservations
     */
    public function getTodayReservations() {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    r.id,
                    r.customer_name,
                    r.customer_email,
                    r.customer_phone,
                    r.reservation_date,
                    r.reservation_time,
                    r.party_size,
                    r.special_requests,
                    r.status,
                    r.table_id,
                    t.table_number,
                    t.capacity,
                    r.arrival_time,
                    r.departure_time
                FROM reservations r
                LEFT JOIN tables t ON r.table_id = t.id
                WHERE DATE(r.reservation_date) = CURDATE()
                AND r.status IN ('confirmed', 'seated', 'completed')
                ORDER BY r.reservation_time ASC
            ");
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting today's reservations: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get reservations by date range
     * 
     * @param string $startDate Start date (Y-m-d)
     * @param string $endDate End date (Y-m-d)
     * @return array Reservations in date range
     */
    public function getReservationsByDateRange($startDate, $endDate) {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    r.id,
                    r.customer_name,
                    r.customer_email,
                    r.customer_phone,
                    r.reservation_date,
                    r.reservation_time,
                    r.party_size,
                    r.special_requests,
                    r.status,
                    r.table_id,
                    t.table_number,
                    t.capacity,
                    r.created_at
                FROM reservations r
                LEFT JOIN tables t ON r.table_id = t.id
                WHERE r.reservation_date BETWEEN ? AND ?
                ORDER BY r.reservation_date ASC, r.reservation_time ASC
            ");
            $stmt->execute([$startDate, $endDate]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting reservations by date range: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Create a new reservation (staff can book for customers)
     * 
     * @param array $reservationData Reservation data
     * @return array Result with success status and message
     */
    public function createReservation($reservationData) {
        try {
            // Validate required fields
            $requiredFields = ['customer_name', 'reservation_date', 'reservation_time', 'party_size'];
            foreach ($requiredFields as $field) {
                if (empty($reservationData[$field])) {
                    return [
                        'success' => false,
                        'message' => "Missing required field: {$field}"
                    ];
                }
            }
            
            // Check table availability
            $availableTable = $this->findAvailableTable(
                $reservationData['reservation_date'],
                $reservationData['reservation_time'],
                $reservationData['party_size']
            );
            
            if (!$availableTable) {
                return [
                    'success' => false,
                    'message' => 'No suitable table available for the requested time and party size'
                ];
            }
            
            // Insert reservation
            $stmt = $this->conn->prepare("
                INSERT INTO reservations (
                    customer_name, customer_email, customer_phone,
                    reservation_date, reservation_time, party_size,
                    special_requests, status, table_id, staff_id,
                    created_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed', ?, ?, NOW())
            ");
            
            $stmt->execute([
                $reservationData['customer_name'],
                $reservationData['customer_email'] ?? null,
                $reservationData['customer_phone'] ?? null,
                $reservationData['reservation_date'],
                $reservationData['reservation_time'],
                $reservationData['party_size'],
                $reservationData['special_requests'] ?? null,
                $availableTable['id'],
                $_SESSION['user_id'] ?? null
            ]);
            
            $reservationId = $this->conn->lastInsertId();
            
            return [
                'success' => true,
                'message' => 'Reservation created successfully',
                'reservation_id' => $reservationId,
                'table_number' => $availableTable['table_number']
            ];
            
        } catch (Exception $e) {
            error_log("Error creating reservation: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to create reservation: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Update reservation status
     * 
     * @param int $reservationId Reservation ID
     * @param string $status New status
     * @param array $additionalData Additional data to update
     * @return array Result with success status and message
     */
    public function updateReservationStatus($reservationId, $status, $additionalData = []) {
        try {
            $validStatuses = ['pending', 'confirmed', 'seated', 'completed', 'cancelled', 'no_show'];
            
            if (!in_array($status, $validStatuses)) {
                return [
                    'success' => false,
                    'message' => 'Invalid status provided'
                ];
            }
            
            $updateFields = ['status = ?'];
            $params = [$status];
            
            // Add additional fields if provided
            if (!empty($additionalData['table_id'])) {
                $updateFields[] = 'table_id = ?';
                $params[] = $additionalData['table_id'];
            }
            
            if (!empty($additionalData['arrival_time'])) {
                $updateFields[] = 'arrival_time = ?';
                $params[] = $additionalData['arrival_time'];
            }
            
            if (!empty($additionalData['departure_time'])) {
                $updateFields[] = 'departure_time = ?';
                $params[] = $additionalData['departure_time'];
            }
            
            if (!empty($additionalData['notes'])) {
                $updateFields[] = 'notes = ?';
                $params[] = $additionalData['notes'];
            }
            
            $updateFields[] = 'updated_at = NOW()';
            $params[] = $reservationId;
            
            $stmt = $this->conn->prepare("
                UPDATE reservations 
                SET " . implode(', ', $updateFields) . "
                WHERE id = ?
            ");
            
            $stmt->execute($params);
            
            if ($stmt->rowCount() > 0) {
                return [
                    'success' => true,
                    'message' => 'Reservation status updated successfully'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Reservation not found or no changes made'
                ];
            }
            
        } catch (Exception $e) {
            error_log("Error updating reservation status: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to update reservation: ' . $e->getMessage()
            ];
        }
    }
    
    /**
     * Find available table for reservation
     * 
     * @param string $date Reservation date
     * @param string $time Reservation time
     * @param int $partySize Number of guests
     * @return array|null Available table or null
     */
    private function findAvailableTable($date, $time, $partySize) {
        try {
            // Get all tables that can accommodate the party size
            $stmt = $this->conn->prepare("
                SELECT id, table_number, capacity, location
                FROM tables 
                WHERE capacity >= ? 
                AND is_active = 1
                ORDER BY capacity ASC
            ");
            $stmt->execute([$partySize]);
            $suitableTables = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Check which tables are available at the requested time
            foreach ($suitableTables as $table) {
                if ($this->isTableAvailable($table['id'], $date, $time, $partySize)) {
                    return $table;
                }
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log("Error finding available table: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Check if a specific table is available
     * 
     * @param int $tableId Table ID
     * @param string $date Reservation date
     * @param string $time Reservation time
     * @param int $partySize Number of guests
     * @return bool True if table is available
     */
    private function isTableAvailable($tableId, $date, $time, $partySize) {
        try {
            // Check for overlapping reservations
            $stmt = $this->conn->prepare("
                SELECT COUNT(*) as count
                FROM reservations 
                WHERE table_id = ?
                AND reservation_date = ?
                AND status IN ('confirmed', 'seated')
                AND (
                    (reservation_time <= ? AND reservation_time + INTERVAL 2 HOUR > ?)
                    OR (reservation_time >= ? AND reservation_time < ? + INTERVAL 2 HOUR)
                )
            ");
            
            $stmt->execute([
                $tableId, $date, $time, $time, $time, $time
            ]);
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int) ($result['count'] ?? 0) === 0;
            
        } catch (Exception $e) {
            error_log("Error checking table availability: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get reservation details by ID
     * 
     * @param int $reservationId Reservation ID
     * @return array|null Reservation details or null
     */
    public function getReservationById($reservationId) {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    r.*,
                    t.table_number,
                    t.capacity,
                    t.location
                FROM reservations r
                LEFT JOIN tables t ON r.table_id = t.id
                WHERE r.id = ?
            ");
            $stmt->execute([$reservationId]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error getting reservation by ID: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Search reservations by customer name or phone
     * 
     * @param string $searchTerm Search term
     * @return array Matching reservations
     */
    public function searchReservations($searchTerm) {
        try {
            $searchPattern = "%{$searchTerm}%";
            
            $stmt = $this->conn->prepare("
                SELECT 
                    r.id,
                    r.customer_name,
                    r.customer_email,
                    r.customer_phone,
                    r.reservation_date,
                    r.reservation_time,
                    r.party_size,
                    r.status,
                    r.table_id,
                    t.table_number
                FROM reservations r
                LEFT JOIN tables t ON r.table_id = t.id
                WHERE r.customer_name LIKE ? 
                OR r.customer_phone LIKE ?
                OR r.customer_email LIKE ?
                ORDER BY r.reservation_date DESC, r.reservation_time DESC
                LIMIT 50
            ");
            
            $stmt->execute([$searchPattern, $searchPattern, $searchPattern]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (Exception $e) {
            error_log("Error searching reservations: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get table status overview
     * 
     * @return array Table status information
     */
    public function getTableStatus() {
        try {
            $stmt = $this->conn->prepare("
                SELECT 
                    t.id,
                    t.table_number,
                    t.capacity,
                    t.location,
                    t.is_active,
                    r.id as reservation_id,
                    r.customer_name,
                    r.reservation_time,
                    r.party_size,
                    r.status
                FROM tables t
                LEFT JOIN reservations r ON t.id = r.table_id 
                    AND DATE(r.reservation_date) = CURDATE()
                    AND r.status IN ('confirmed', 'seated')
                WHERE t.is_active = 1
                ORDER BY t.table_number
            ");
            $stmt->execute();
            
            $tables = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $tableId = $row['id'];
                
                if (!isset($tables[$tableId])) {
                    $tables[$tableId] = [
                        'id' => $row['id'],
                        'table_number' => $row['table_number'],
                        'capacity' => $row['capacity'],
                        'location' => $row['location'],
                        'is_active' => $row['is_active'],
                        'status' => 'available',
                        'current_reservation' => null
                    ];
                }
                
                if ($row['reservation_id']) {
                    $tables[$tableId]['status'] = 'occupied';
                    $tables[$tableId]['current_reservation'] = [
                        'id' => $row['reservation_id'],
                        'customer_name' => $row['customer_name'],
                        'reservation_time' => $row['reservation_time'],
                        'party_size' => $row['party_size'],
                        'status' => $row['status']
                    ];
                }
            }
            
            return array_values($tables);
            
        } catch (Exception $e) {
            error_log("Error getting table status: " . $e->getMessage());
            return [];
        }
    }
}
?>
