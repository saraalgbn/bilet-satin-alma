<?php
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/../config/config.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
        
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Clean expired sessions
        $this->cleanExpiredSessions();
    }
    
    public function register($userData) {
        try {
            // Validate input
            $errors = $this->validateRegistrationData($userData);
            if (!empty($errors)) {
                return ['success' => false, 'errors' => $errors];
            }
            
            // Check if username or email already exists
            $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$userData['username'], $userData['email']]);
            
            if ($stmt->fetch()) {
                return ['success' => false, 'errors' => ['Username or email already exists']];
            }
            
            // Hash password
            $passwordHash = password_hash($userData['password'], PASSWORD_DEFAULT);
            
            // Insert user
            $stmt = $this->db->prepare("
                INSERT INTO users (username, email, password_hash, first_name, last_name, phone, role, virtual_credit) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $result = $stmt->execute([
                $userData['username'],
                $userData['email'],
                $passwordHash,
                $userData['first_name'],
                $userData['last_name'],
                $userData['phone'] ?? '',
                Config::ROLE_USER,
                Config::DEFAULT_USER_CREDIT
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Registration successful'];
            } else {
                return ['success' => false, 'errors' => ['Registration failed. Please try again.']];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }
    
    public function login($username, $password) {
        try {
            // Get user by username or email
            $stmt = $this->db->prepare("
                SELECT id, username, email, password_hash, first_name, last_name, role, company_id, virtual_credit, is_active 
                FROM users 
                WHERE (username = ? OR email = ?) AND is_active = 1
            ");
            $stmt->execute([$username, $username]);
            $user = $stmt->fetch();
            
            if (!$user || !password_verify($password, $user['password_hash'])) {
                return ['success' => false, 'error' => 'Invalid credentials'];
            }
            
            // Create session
            $sessionToken = $this->generateSessionToken();
            $expiresAt = date('Y-m-d H:i:s', time() + Config::SESSION_TIMEOUT);
            
            // Store session in database
            $stmt = $this->db->prepare("
                INSERT INTO user_sessions (user_id, session_token, expires_at) 
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$user['id'], $sessionToken, $expiresAt]);
            
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['company_id'] = $user['company_id'];
            $_SESSION['session_token'] = $sessionToken;
            $_SESSION['expires_at'] = time() + Config::SESSION_TIMEOUT;
            
            return [
                'success' => true, 
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'first_name' => $user['first_name'],
                    'last_name' => $user['last_name'],
                    'role' => $user['role'],
                    'company_id' => $user['company_id'],
                    'virtual_credit' => $user['virtual_credit']
                ]
            ];
            
        } catch (PDOException $e) {
            return ['success' => false, 'error' => 'Database error: ' . $e->getMessage()];
        }
    }
    
    public function logout() {
        if (isset($_SESSION['session_token'])) {
            // Remove session from database
            $stmt = $this->db->prepare("DELETE FROM user_sessions WHERE session_token = ?");
            $stmt->execute([$_SESSION['session_token']]);
        }
        
        // Clear session
        session_unset();
        session_destroy();
        
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    public function isLoggedIn() {
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['session_token']) || !isset($_SESSION['expires_at'])) {
            return false;
        }
        
        // Check if session has expired
        if (time() > $_SESSION['expires_at']) {
            $this->logout();
            return false;
        }
        
        // Verify session token in database
        $stmt = $this->db->prepare("
            SELECT id FROM user_sessions 
            WHERE session_token = ? AND expires_at > datetime('now') AND user_id = ?
        ");
        $stmt->execute([$_SESSION['session_token'], $_SESSION['user_id']]);
        
        if (!$stmt->fetch()) {
            $this->logout();
            return false;
        }
        
        return true;
    }
    
    public function getCurrentUser() {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        $stmt = $this->db->prepare("
            SELECT u.*, c.name as company_name 
            FROM users u 
            LEFT JOIN companies c ON u.company_id = c.id 
            WHERE u.id = ?
        ");
        $stmt->execute([$_SESSION['user_id']]);
        
        return $stmt->fetch();
    }
    
    public function hasRole($role) {
        return $this->isLoggedIn() && $_SESSION['role'] === $role;
    }
    
    public function hasAnyRole($roles) {
        if (!$this->isLoggedIn()) {
            return false;
        }
        return in_array($_SESSION['role'], $roles);
    }
    
    public function requireRole($role) {
        if (!$this->hasRole($role)) {
            $this->redirectToLogin();
        }
    }
    
    public function requireAnyRole($roles) {
        if (!$this->hasAnyRole($roles)) {
            $this->redirectToLogin();
        }
    }
    
    public function redirectToLogin() {
        header('Location: /bilet-satin-alma/public/login');
        exit;
    }
    
    private function validateRegistrationData($data) {
        $errors = [];
        
        if (empty($data['username']) || strlen($data['username']) < 3) {
            $errors[] = 'Username must be at least 3 characters long';
        }
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email address is required';
        }
        
        if (empty($data['password']) || strlen($data['password']) < Config::PASSWORD_MIN_LENGTH) {
            $errors[] = 'Password must be at least ' . Config::PASSWORD_MIN_LENGTH . ' characters long';
        }
        
        if (empty($data['first_name'])) {
            $errors[] = 'First name is required';
        }
        
        if (empty($data['last_name'])) {
            $errors[] = 'Last name is required';
        }
        
        return $errors;
    }
    
    private function generateSessionToken() {
        return bin2hex(random_bytes(32));
    }
    
    private function cleanExpiredSessions() {
        $stmt = $this->db->prepare("DELETE FROM user_sessions WHERE expires_at < datetime('now')");
        $stmt->execute();
    }
    
    public function updateUserCredit($userId, $amount) {
        try {
            $stmt = $this->db->prepare("UPDATE users SET virtual_credit = virtual_credit + ? WHERE id = ?");
            return $stmt->execute([$amount, $userId]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function getUserCredit($userId) {
        $stmt = $this->db->prepare("SELECT virtual_credit FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        return $result ? $result['virtual_credit'] : 0;
    }
}