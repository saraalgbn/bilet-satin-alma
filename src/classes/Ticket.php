<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/../config/config.php';

class Ticket {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function purchaseTicket($tripId, $userId, $seatNumber, $couponCode = null) {
        try {
            $this->db->beginTransaction();
            
            // Get trip details
            $stmt = $this->db->prepare("SELECT * FROM trips WHERE id = ? AND is_active = 1");
            $stmt->execute([$tripId]);
            $trip = $stmt->fetch();
            
            if (!$trip) {
                $this->db->rollBack();
                return ['success' => false, 'error' => 'Trip not found'];
            }
            
            // Check if departure is in more than 1 hour
            $departureTime = strtotime($trip['departure_time']);
            if ($departureTime <= time() + 3600) { // 1 hour in seconds
                $this->db->rollBack();
                return ['success' => false, 'error' => 'Cannot book ticket less than 1 hour before departure'];
            }
            
            // Check if seat is available
            $stmt = $this->db->prepare("
                SELECT id FROM tickets 
                WHERE trip_id = ? AND seat_number = ? AND status = 'active'
            ");
            $stmt->execute([$tripId, $seatNumber]);
            
            if ($stmt->fetch()) {
                $this->db->rollBack();
                return ['success' => false, 'error' => 'Seat is already booked'];
            }
            
            // Get user credit
            $stmt = $this->db->prepare("SELECT virtual_credit FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if (!$user) {
                $this->db->rollBack();
                return ['success' => false, 'error' => 'User not found'];
            }
            
            $originalPrice = $trip['price'];
            $discountAmount = 0;
            $couponId = null;
            
            // Apply coupon if provided
            if ($couponCode) {
                $couponResult = $this->applyCoupon($couponCode, $originalPrice);
                if ($couponResult['success']) {
                    $discountAmount = $couponResult['discount'];
                    $couponId = $couponResult['coupon_id'];
                }
            }
            
            $finalPrice = $originalPrice - $discountAmount;
            
            // Check if user has enough credit
            if ($user['virtual_credit'] < $finalPrice) {
                $this->db->rollBack();
                return ['success' => false, 'error' => 'Insufficient credit balance'];
            }
            
            // Generate booking reference
            $bookingReference = $this->generateBookingReference();
            
            // Create ticket
            $stmt = $this->db->prepare("
                INSERT INTO tickets (trip_id, user_id, coupon_id, seat_number, original_price, discount_amount, final_price, booking_reference)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $result = $stmt->execute([
                $tripId, $userId, $couponId, $seatNumber, 
                $originalPrice, $discountAmount, $finalPrice, $bookingReference
            ]);
            
            if (!$result) {
                $this->db->rollBack();
                return ['success' => false, 'error' => 'Failed to create ticket'];
            }
            
            $ticketId = $this->db->lastInsertId();
            
            // Deduct credit from user
            $stmt = $this->db->prepare("UPDATE users SET virtual_credit = virtual_credit - ? WHERE id = ?");
            $stmt->execute([$finalPrice, $userId]);
            
            // Update available seats
            $stmt = $this->db->prepare("UPDATE trips SET available_seats = available_seats - 1 WHERE id = ?");
            $stmt->execute([$tripId]);
            
            // Update coupon usage if applied
            if ($couponId) {
                $stmt = $this->db->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?");
                $stmt->execute([$couponId]);
            }
            
            $this->db->commit();
            
            return [
                'success' => true,
                'ticket_id' => $ticketId,
                'booking_reference' => $bookingReference,
                'final_price' => $finalPrice,
                'discount_amount' => $discountAmount
            ];
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    public function cancelTicket($ticketId, $userId) {
        try {
            $this->db->beginTransaction();
            
            // Get ticket details
            $stmt = $this->db->prepare("
                SELECT t.*, tr.departure_time 
                FROM tickets t
                JOIN trips tr ON t.trip_id = tr.id
                WHERE t.id = ? AND t.user_id = ? AND t.status = 'active'
            ");
            $stmt->execute([$ticketId, $userId]);
            $ticket = $stmt->fetch();
            
            if (!$ticket) {
                $this->db->rollBack();
                return ['success' => false, 'error' => 'Ticket not found or already cancelled'];
            }
            
            // Check if cancellation is allowed (more than 1 hour before departure)
            $departureTime = strtotime($ticket['departure_time']);
            if ($departureTime <= time() + 3600) { // 1 hour in seconds
                $this->db->rollBack();
                return ['success' => false, 'error' => 'Cannot cancel ticket less than 1 hour before departure'];
            }
            
            // Cancel ticket
            $stmt = $this->db->prepare("
                UPDATE tickets SET status = 'cancelled', cancelled_at = CURRENT_TIMESTAMP 
                WHERE id = ?
            ");
            $stmt->execute([$ticketId]);
            
            // Refund credit to user
            $stmt = $this->db->prepare("UPDATE users SET virtual_credit = virtual_credit + ? WHERE id = ?");
            $stmt->execute([$ticket['final_price'], $userId]);
            
            // Update available seats
            $stmt = $this->db->prepare("UPDATE trips SET available_seats = available_seats + 1 WHERE id = ?");
            $stmt->execute([$ticket['trip_id']]);
            
            // Reduce coupon usage if it was used
            if ($ticket['coupon_id']) {
                $stmt = $this->db->prepare("UPDATE coupons SET used_count = used_count - 1 WHERE id = ?");
                $stmt->execute([$ticket['coupon_id']]);
            }
            
            $this->db->commit();
            
            return [
                'success' => true,
                'refund_amount' => $ticket['final_price'],
                'message' => 'Ticket cancelled successfully'
            ];
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    public function getUserTickets($userId, $status = null) {
        try {
            $whereClause = "WHERE t.user_id = ?";
            $params = [$userId];
            
            if ($status) {
                $whereClause .= " AND t.status = ?";
                $params[] = $status;
            }
            
            $stmt = $this->db->prepare("
                SELECT t.*, tr.origin, tr.destination, tr.departure_time, tr.arrival_time, tr.bus_number,
                       c.name as company_name, cp.code as coupon_code
                FROM tickets t
                JOIN trips tr ON t.trip_id = tr.id
                JOIN companies c ON tr.company_id = c.id
                LEFT JOIN coupons cp ON t.coupon_id = cp.id
                $whereClause
                ORDER BY tr.departure_time DESC
            ");
            $stmt->execute($params);
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getTicketByReference($bookingReference, $userId = null) {
        try {
            $whereClause = "WHERE t.booking_reference = ?";
            $params = [$bookingReference];
            
            if ($userId) {
                $whereClause .= " AND t.user_id = ?";
                $params[] = $userId;
            }
            
            $stmt = $this->db->prepare("
                SELECT t.*, tr.origin, tr.destination, tr.departure_time, tr.arrival_time, tr.bus_number,
                       c.name as company_name, c.email as company_email, c.phone as company_phone,
                       u.first_name, u.last_name, u.email as user_email, u.phone as user_phone,
                       cp.code as coupon_code
                FROM tickets t
                JOIN trips tr ON t.trip_id = tr.id
                JOIN companies c ON tr.company_id = c.id
                JOIN users u ON t.user_id = u.id
                LEFT JOIN coupons cp ON t.coupon_id = cp.id
                $whereClause
            ");
            $stmt->execute($params);
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }
    
    public function applyCoupon($couponCode, $price) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM coupons 
                WHERE code = ? AND is_active = 1 
                AND datetime('now') BETWEEN valid_from AND valid_until
                AND (usage_limit = 0 OR used_count < usage_limit)
                AND ? >= min_purchase
            ");
            $stmt->execute([$couponCode, $price]);
            $coupon = $stmt->fetch();
            
            if (!$coupon) {
                return ['success' => false, 'error' => 'Invalid or expired coupon'];
            }
            
            $discount = 0;
            
            if ($coupon['discount_type'] === 'percentage') {
                $discount = ($price * $coupon['discount_value']) / 100;
                
                // Apply max discount limit if set
                if ($coupon['max_discount'] && $discount > $coupon['max_discount']) {
                    $discount = $coupon['max_discount'];
                }
            } else {
                $discount = $coupon['discount_value'];
            }
            
            // Ensure discount doesn't exceed the price
            $discount = min($discount, $price);
            
            return [
                'success' => true,
                'discount' => $discount,
                'coupon_id' => $coupon['id'],
                'description' => $coupon['description']
            ];
            
        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Database error'];
        }
    }
    
    public function generatePDF($ticketId, $userId) {
        // Create tickets directory if it doesn't exist
        $ticketsDir = __DIR__ . '/../../tickets/';
        if (!is_dir($ticketsDir)) {
            mkdir($ticketsDir, 0777, true);
        }
        
        $ticket = $this->getTicketByReference($this->getTicketReference($ticketId), $userId);
        
        if (!$ticket) {
            return ['success' => false, 'error' => 'Ticket not found'];
        }
        
        $filename = 'ticket_' . $ticket['booking_reference'] . '.pdf';
        $filepath = $ticketsDir . $filename;
        
        // Simple PDF generation using HTML (for basic implementation)
        // In production, you might want to use a proper PDF library like TCPDF or FPDF
        $html = $this->generateTicketHTML($ticket);
        
        // For now, we'll save as HTML (you can implement actual PDF generation)
        file_put_contents(str_replace('.pdf', '.html', $filepath), $html);
        
        // Update ticket with PDF path
        $stmt = $this->db->prepare("UPDATE tickets SET pdf_path = ? WHERE id = ?");
        $stmt->execute([$filename, $ticketId]);
        
        return [
            'success' => true,
            'filename' => $filename,
            'filepath' => $filepath
        ];
    }
    
    private function generateTicketHTML($ticket) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <title>Bus Ticket - {$ticket['booking_reference']}</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .ticket { border: 2px solid #333; padding: 20px; max-width: 600px; }
                .header { text-align: center; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
                .details { margin: 20px 0; }
                .row { margin: 10px 0; }
                .label { font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='ticket'>
                <div class='header'>
                    <h1>" . Config::APP_NAME . "</h1>
                    <h2>Bus Ticket</h2>
                </div>
                <div class='details'>
                    <div class='row'><span class='label'>Booking Reference:</span> {$ticket['booking_reference']}</div>
                    <div class='row'><span class='label'>Passenger:</span> {$ticket['first_name']} {$ticket['last_name']}</div>
                    <div class='row'><span class='label'>Company:</span> {$ticket['company_name']}</div>
                    <div class='row'><span class='label'>Route:</span> {$ticket['origin']} → {$ticket['destination']}</div>
                    <div class='row'><span class='label'>Bus Number:</span> {$ticket['bus_number']}</div>
                    <div class='row'><span class='label'>Seat Number:</span> {$ticket['seat_number']}</div>
                    <div class='row'><span class='label'>Departure:</span> " . date('Y-m-d H:i', strtotime($ticket['departure_time'])) . "</div>
                    <div class='row'><span class='label'>Arrival:</span> " . date('Y-m-d H:i', strtotime($ticket['arrival_time'])) . "</div>
                    <div class='row'><span class='label'>Price:</span> $" . number_format($ticket['final_price'], 2) . "</div>
                    <div class='row'><span class='label'>Status:</span> " . ucfirst($ticket['status']) . "</div>
                </div>
            </div>
        </body>
        </html>";
    }
    
    private function getTicketReference($ticketId) {
        $stmt = $this->db->prepare("SELECT booking_reference FROM tickets WHERE id = ?");
        $stmt->execute([$ticketId]);
        $result = $stmt->fetch();
        return $result ? $result['booking_reference'] : null;
    }
    
    private function generateBookingReference() {
        return 'BT' . date('Ymd') . strtoupper(substr(uniqid(), -6));
    }
}