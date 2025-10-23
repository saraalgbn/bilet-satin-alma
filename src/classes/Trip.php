<?php
require_once __DIR__ . '/Database.php';

class Trip {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function searchTrips($origin = '', $destination = '', $date = '', $limit = 20, $offset = 0) {
        try {
            $whereClause = "WHERE t.is_active = 1";
            $params = [];
            
            if (!empty($origin)) {
                $whereClause .= " AND t.origin LIKE ?";
                $params[] = "%$origin%";
            }
            
            if (!empty($destination)) {
                $whereClause .= " AND t.destination LIKE ?";
                $params[] = "%$destination%";
            }
            
            if (!empty($date)) {
                $whereClause .= " AND t.departure_date = ?";
                $params[] = $date;
            } else {
                // Only show future trips if no specific date
                $whereClause .= " AND (t.departure_date > date('now') OR (t.departure_date = date('now') AND t.departure_time > time('now')))";
            }
            
            $sql = "
                SELECT t.*, 
                       c.name as company_name,
                       datetime(t.departure_date || ' ' || t.departure_time) as departure_time,
                       datetime(t.departure_date || ' ' || t.arrival_time) as arrival_time
                FROM trips t
                JOIN companies c ON t.company_id = c.id
                $whereClause
                ORDER BY t.departure_date ASC, t.departure_time ASC
                LIMIT ? OFFSET ?
            ";
            
            $params[] = $limit;
            $params[] = $offset;
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getTripById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT t.*, 
                       c.name as company_name, c.email as company_email, c.phone as company_phone,
                       datetime(t.departure_date || ' ' || t.departure_time) as departure_time,
                       datetime(t.departure_date || ' ' || t.arrival_time) as arrival_time
                FROM trips t
                JOIN companies c ON t.company_id = c.id
                WHERE t.id = ? AND t.is_active = 1
            ");
            $stmt->execute([$id]);
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }
    
    public function getTripsByCompany($companyId, $limit = 50, $offset = 0) {
        try {
            $stmt = $this->db->prepare("
                SELECT t.*, 
                       c.name as company_name,
                       datetime(t.departure_date || ' ' || t.departure_time) as departure_time,
                       datetime(t.departure_date || ' ' || t.arrival_time) as arrival_time
                FROM trips t
                JOIN companies c ON t.company_id = c.id
                WHERE t.company_id = ?
                ORDER BY t.departure_date DESC, t.departure_time DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$companyId, $limit, $offset]);
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function createTrip($tripData) {
        try {
            $errors = $this->validateTripData($tripData);
            if (!empty($errors)) {
                return ['success' => false, 'errors' => $errors];
            }
            
            // Split departure_time into date and time
            $departureDateTime = new DateTime($tripData['departure_time']);
            $departureDate = $departureDateTime->format('Y-m-d');
            $departureTime = $departureDateTime->format('H:i:s');
            
            // Split arrival_time into time only (assuming same day)
            $arrivalDateTime = new DateTime($tripData['arrival_time']);
            $arrivalTime = $arrivalDateTime->format('H:i:s');
            
            $stmt = $this->db->prepare("
                INSERT INTO trips (company_id, origin, destination, departure_date, departure_time, arrival_time, price, total_seats, available_seats, bus_number, description, status, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', 1)
            ");
            
            $result = $stmt->execute([
                $tripData['company_id'],
                $tripData['origin'],
                $tripData['destination'],
                $departureDate,
                $departureTime,
                $arrivalTime,
                $tripData['price'],
                $tripData['total_seats'],
                $tripData['total_seats'], // available_seats starts equal to total_seats
                $tripData['bus_number'],
                $tripData['description'] ?? ''
            ]);
            
            if ($result) {
                return ['success' => true, 'trip_id' => $this->db->lastInsertId()];
            } else {
                return ['success' => false, 'errors' => ['Failed to create trip']];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }
    
    public function updateTrip($id, $tripData) {
        try {
            $errors = $this->validateTripData($tripData);
            if (!empty($errors)) {
                return ['success' => false, 'errors' => $errors];
            }
            
            // Check if trip belongs to the company (for company admin access control)
            if (isset($tripData['company_id'])) {
                $stmt = $this->db->prepare("SELECT company_id FROM trips WHERE id = ?");
                $stmt->execute([$id]);
                $trip = $stmt->fetch();
                
                if (!$trip || $trip['company_id'] != $tripData['company_id']) {
                    return ['success' => false, 'errors' => ['Unauthorized to modify this trip']];
                }
            }
            
            // Split departure_time into date and time
            $departureDateTime = new DateTime($tripData['departure_time']);
            $departureDate = $departureDateTime->format('Y-m-d');
            $departureTime = $departureDateTime->format('H:i:s');
            
            // Split arrival_time into time only (assuming same day)
            $arrivalDateTime = new DateTime($tripData['arrival_time']);
            $arrivalTime = $arrivalDateTime->format('H:i:s');
            
            $stmt = $this->db->prepare("
                UPDATE trips SET 
                    origin = ?, destination = ?, departure_date = ?, departure_time = ?, arrival_time = ?, 
                    price = ?, total_seats = ?, bus_number = ?, description = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            
            $result = $stmt->execute([
                $tripData['origin'],
                $tripData['destination'],
                $departureDate,
                $departureTime,
                $arrivalTime,
                $tripData['price'],
                $tripData['total_seats'],
                $tripData['bus_number'],
                $tripData['description'] ?? '',
                $id
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Trip updated successfully'];
            } else {
                return ['success' => false, 'errors' => ['Failed to update trip']];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }
    
    public function deleteTrip($id, $companyId = null) {
        try {
            // Check if trip has active tickets
            $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM tickets WHERE trip_id = ? AND status = 'active'");
            $stmt->execute([$id]);
            $result = $stmt->fetch();
            
            if ($result['count'] > 0) {
                return ['success' => false, 'errors' => ['Cannot delete trip with active tickets']];
            }
            
            $whereClause = "WHERE id = ?";
            $params = [$id];
            
            // Add company restriction for company admins
            if ($companyId !== null) {
                $whereClause .= " AND company_id = ?";
                $params[] = $companyId;
            }
            
            $stmt = $this->db->prepare("UPDATE trips SET is_active = 0, updated_at = CURRENT_TIMESTAMP $whereClause");
            $result = $stmt->execute($params);
            
            if ($result && $stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Trip deleted successfully'];
            } else {
                return ['success' => false, 'errors' => ['Trip not found or unauthorized']];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }
    
    public function getAvailableSeats($tripId) {
        try {
            $stmt = $this->db->prepare("
                SELECT t.total_seats, COUNT(tk.id) as booked_seats
                FROM trips t
                LEFT JOIN tickets tk ON t.id = tk.trip_id AND tk.status = 'active'
                WHERE t.id = ?
                GROUP BY t.id, t.total_seats
            ");
            $stmt->execute([$tripId]);
            $result = $stmt->fetch();
            
            if ($result) {
                $availableSeats = [];
                $bookedSeats = $this->getBookedSeats($tripId);
                
                for ($i = 1; $i <= $result['total_seats']; $i++) {
                    if (!in_array($i, $bookedSeats)) {
                        $availableSeats[] = $i;
                    }
                }
                
                return $availableSeats;
            }
            
            return [];
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getBookedSeats($tripId) {
        try {
            $stmt = $this->db->prepare("
                SELECT seat_number 
                FROM tickets 
                WHERE trip_id = ? AND status = 'active'
                ORDER BY seat_number
            ");
            $stmt->execute([$tripId]);
            
            return array_column($stmt->fetchAll(), 'seat_number');
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function isSeatAvailable($tripId, $seatNumber) {
        try {
            $stmt = $this->db->prepare("
                SELECT id FROM tickets 
                WHERE trip_id = ? AND seat_number = ? AND status = 'active'
            ");
            $stmt->execute([$tripId, $seatNumber]);
            
            return !$stmt->fetch();
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function getAvailableCities() {
        try {
            $stmt = $this->db->prepare("
                SELECT DISTINCT origin as city FROM trips WHERE is_active = 1
                UNION
                SELECT DISTINCT destination as city FROM trips WHERE is_active = 1
                ORDER BY city ASC
            ");
            $stmt->execute();
            
            return array_column($stmt->fetchAll(), 'city');
        } catch (PDOException $e) {
            return [];
        }
    }
    
    private function validateTripData($data) {
        $errors = [];
        
        if (empty($data['origin'])) {
            $errors[] = 'Origin is required';
        }
        
        if (empty($data['destination'])) {
            $errors[] = 'Destination is required';
        }
        
        if (empty($data['departure_time'])) {
            $errors[] = 'Departure time is required';
        }
        
        if (empty($data['arrival_time'])) {
            $errors[] = 'Arrival time is required';
        }
        
        if (empty($data['price']) || !is_numeric($data['price']) || $data['price'] <= 0) {
            $errors[] = 'Valid price is required';
        }
        
        if (empty($data['total_seats']) || !is_numeric($data['total_seats']) || $data['total_seats'] <= 0) {
            $errors[] = 'Valid number of total seats is required';
        }
        
        // Validate departure time is in the future
        if (!empty($data['departure_time']) && strtotime($data['departure_time']) <= time()) {
            $errors[] = 'Departure time must be in the future';
        }
        
        // Validate arrival time is after departure time
        if (!empty($data['departure_time']) && !empty($data['arrival_time']) && 
            strtotime($data['arrival_time']) <= strtotime($data['departure_time'])) {
            $errors[] = 'Arrival time must be after departure time';
        }
        
        return $errors;
    }
}