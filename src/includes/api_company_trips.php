<?php
header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn() || !$auth->hasRole(Config::ROLE_COMPANY_ADMIN)) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$currentUser = $auth->getCurrentUser();
$trip = new Trip();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        // Create new trip
        $tripData = [
            'company_id' => $currentUser['company_id'],
            'origin' => $_POST['origin'] ?? '',
            'destination' => $_POST['destination'] ?? '',
            'departure_time' => $_POST['departure_time'] ?? '',
            'arrival_time' => $_POST['arrival_time'] ?? '',
            'price' => floatval($_POST['price'] ?? 0),
            'total_seats' => intval($_POST['total_seats'] ?? 0),
            'bus_number' => $_POST['bus_number'] ?? '',
            'description' => $_POST['description'] ?? ''
        ];
        
        $result = $trip->createTrip($tripData);
        echo json_encode($result);
        break;
        
    case 'PUT':
        // Update trip
        parse_str(file_get_contents('php://input'), $_PUT);
        
        $tripId = intval($_GET['id'] ?? 0);
        if (!$tripId) {
            echo json_encode(['success' => false, 'errors' => ['Trip ID is required']]);
            exit;
        }
        
        $tripData = [
            'company_id' => $currentUser['company_id'], // For access control
            'origin' => $_PUT['origin'] ?? '',
            'destination' => $_PUT['destination'] ?? '',
            'departure_time' => $_PUT['departure_time'] ?? '',
            'arrival_time' => $_PUT['arrival_time'] ?? '',
            'price' => floatval($_PUT['price'] ?? 0),
            'total_seats' => intval($_PUT['total_seats'] ?? 0),
            'bus_number' => $_PUT['bus_number'] ?? '',
            'description' => $_PUT['description'] ?? ''
        ];
        
        $result = $trip->updateTrip($tripId, $tripData);
        echo json_encode($result);
        break;
        
    case 'DELETE':
        // Delete trip
        $tripId = intval($_GET['id'] ?? 0);
        if (!$tripId) {
            echo json_encode(['success' => false, 'errors' => ['Trip ID is required']]);
            exit;
        }
        
        $result = $trip->deleteTrip($tripId, $currentUser['company_id']);
        echo json_encode($result);
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'error' => 'Method not allowed']);
        break;
}
?>