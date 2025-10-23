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
$ticketId = intval($input['ticket_id'] ?? 0);

if (!$ticketId) {
    echo json_encode(['success' => false, 'error' => 'Ticket ID is required']);
    exit;
}

$currentUser = $auth->getCurrentUser();
$ticket = new Ticket();

$result = $ticket->cancelTicket($ticketId, $currentUser['id']);

echo json_encode($result);
?>