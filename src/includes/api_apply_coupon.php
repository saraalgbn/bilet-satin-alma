<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

$couponCode = $input['coupon_code'] ?? '';
$price = floatval($input['price'] ?? 0);

if (!$couponCode || !$price) {
    echo json_encode(['success' => false, 'error' => 'Coupon code and price are required']);
    exit;
}

$ticket = new Ticket();
$result = $ticket->applyCoupon($couponCode, $price);

echo json_encode($result);
?>