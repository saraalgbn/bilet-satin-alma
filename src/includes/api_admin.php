<?php
header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isLoggedIn() || !$auth->hasRole(Config::ROLE_ADMIN)) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

$company = new Company();
$coupon = new Coupon();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'POST':
        switch ($action) {
            case 'add_company':
                $companyData = [
                    'name' => $_POST['name'] ?? '',
                    'email' => $_POST['email'] ?? '',
                    'phone' => $_POST['phone'] ?? '',
                    'address' => $_POST['address'] ?? ''
                ];
                
                $result = $company->createCompany($companyData);
                echo json_encode($result);
                break;
            
            case 'add_company_admin':
                $adminData = [
                    'username' => $_POST['username'] ?? '',
                    'email' => $_POST['email'] ?? '',
                    'password' => $_POST['password'] ?? '',
                    'first_name' => $_POST['first_name'] ?? '',
                    'last_name' => $_POST['last_name'] ?? '',
                    'phone' => $_POST['phone'] ?? '',
                    'company_id' => intval($_POST['company_id'] ?? 0)
                ];
                
                if (!$adminData['company_id']) {
                    echo json_encode(['success' => false, 'errors' => ['Company ID is required']]);
                    exit;
                }
                
                // Create company admin user
                $auth = new Auth();
                $userData = $adminData;
                $userData['role'] = Config::ROLE_COMPANY_ADMIN;
                $result = $auth->register($userData);
                
                echo json_encode($result);
                break;
                
            case 'add_coupon':
                $couponData = [
                    'code' => $_POST['code'] ?? '',
                    'description' => $_POST['description'] ?? '',
                    'discount_type' => $_POST['discount_type'] ?? 'percentage',
                    'discount_value' => floatval($_POST['discount_value'] ?? 0),
                    'min_purchase' => floatval($_POST['min_purchase'] ?? 0),
                    'usage_limit' => intval($_POST['usage_limit'] ?? 0),
                    'valid_from' => $_POST['valid_from'] ?? '',
                    'valid_until' => $_POST['valid_until'] ?? ''
                ];
                
                $result = $coupon->createCoupon($couponData);
                echo json_encode($result);
                break;
                
            default:
                echo json_encode(['success' => false, 'error' => 'Invalid action']);
                break;
        }
        break;
        
    case 'PUT':
        switch ($action) {
            case 'update_company':
                parse_str(file_get_contents('php://input'), $_PUT);
                
                $companyId = intval($_GET['id'] ?? 0);
                if (!$companyId) {
                    echo json_encode(['success' => false, 'errors' => ['Company ID is required']]);
                    exit;
                }
                
                $companyData = [
                    'name' => $_PUT['name'] ?? '',
                    'email' => $_PUT['email'] ?? '',
                    'phone' => $_PUT['phone'] ?? '',
                    'address' => $_PUT['address'] ?? ''
                ];
                
                $result = $company->updateCompany($companyId, $companyData);
                echo json_encode($result);
                break;
                
            case 'update_coupon':
                parse_str(file_get_contents('php://input'), $_PUT);
                
                $couponId = intval($_GET['id'] ?? 0);
                if (!$couponId) {
                    echo json_encode(['success' => false, 'errors' => ['Coupon ID is required']]);
                    exit;
                }
                
                $couponData = [
                    'code' => $_PUT['code'] ?? '',
                    'description' => $_PUT['description'] ?? '',
                    'discount_type' => $_PUT['discount_type'] ?? 'percentage',
                    'discount_value' => floatval($_PUT['discount_value'] ?? 0),
                    'min_purchase' => floatval($_PUT['min_purchase'] ?? 0),
                    'usage_limit' => intval($_PUT['usage_limit'] ?? 0),
                    'valid_from' => $_PUT['valid_from'] ?? '',
                    'valid_until' => $_PUT['valid_until'] ?? '',
                    'is_active' => intval($_PUT['is_active'] ?? 1)
                ];
                
                $result = $coupon->updateCoupon($couponId, $couponData);
                echo json_encode($result);
                break;
                
            default:
                echo json_encode(['success' => false, 'error' => 'Invalid action']);
                break;
        }
        break;
        
    case 'GET':
        switch ($action) {
            case 'get_company_admins':
                $companyId = intval($_GET['company_id'] ?? 0);
                if (!$companyId) {
                    echo json_encode(['success' => false, 'error' => 'Company ID is required']);
                    exit;
                }
                
                try {
                    $db = Database::getInstance()->getConnection();
                    $stmt = $db->prepare("
                        SELECT id, username, email, first_name, last_name, phone 
                        FROM users 
                        WHERE company_id = ? AND role = ?
                        ORDER BY created_at DESC
                    ");
                    $stmt->execute([$companyId, Config::ROLE_COMPANY_ADMIN]);
                    $admins = $stmt->fetchAll();
                    
                    echo json_encode(['success' => true, 'admins' => $admins]);
                } catch (PDOException $e) {
                    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
                }
                break;
                
            default:
                echo json_encode(['success' => false, 'error' => 'Invalid action']);
                break;
        }
        break;
    
    case 'DELETE':
        switch ($action) {
            case 'delete_company':
                $companyId = intval($_GET['id'] ?? 0);
                if (!$companyId) {
                    echo json_encode(['success' => false, 'errors' => ['Company ID is required']]);
                    exit;
                }
                
                $result = $company->deleteCompany($companyId);
                echo json_encode($result);
                break;
            
            case 'remove_company_admin':
                $adminId = intval($_GET['id'] ?? 0);
                if (!$adminId) {
                    echo json_encode(['success' => false, 'error' => 'Admin ID is required']);
                    exit;
                }
                
                try {
                    $db = Database::getInstance()->getConnection();
                    
                    // Verify user is company admin before deleting
                    $stmt = $db->prepare("SELECT role FROM users WHERE id = ?");
                    $stmt->execute([$adminId]);
                    $user = $stmt->fetch();
                    
                    if (!$user || $user['role'] !== Config::ROLE_COMPANY_ADMIN) {
                        echo json_encode(['success' => false, 'error' => 'User is not a company admin']);
                        exit;
                    }
                    
                    // Delete the admin user
                    $stmt = $db->prepare("DELETE FROM users WHERE id = ? AND role = ?");
                    $stmt->execute([$adminId, Config::ROLE_COMPANY_ADMIN]);
                    
                    echo json_encode(['success' => true, 'message' => 'Admin removed successfully']);
                } catch (PDOException $e) {
                    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
                }
                break;
                
            case 'delete_coupon':
                $couponId = intval($_GET['id'] ?? 0);
                if (!$couponId) {
                    echo json_encode(['success' => false, 'errors' => ['Coupon ID is required']]);
                    exit;
                }
                
                $result = $coupon->deleteCoupon($couponId);
                echo json_encode($result);
                break;
                
            default:
                echo json_encode(['success' => false, 'error' => 'Invalid action']);
                break;
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'error' => 'Method not allowed']);
        break;
}
?>