<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$auth = new Auth();
if (!$auth->isLoggedIn() || !$auth->hasRole(Config::ROLE_USER)) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$tripId = intval($input['trip_id'] ?? 0);
$seatNumber = intval($input['seat_number'] ?? 0);
$couponCode = $input['coupon_code'] ?? '';

if (!$tripId || !$seatNumber) {
    echo json_encode(['success' => false, 'error' => 'Trip ID and seat number are required']);
    exit;
}

$currentUser = $auth->getCurrentUser();
$ticket = new Ticket();

$result = $ticket->purchaseTicket($tripId, $currentUser['id'], $seatNumber, $couponCode);

echo json_encode($result);
?>