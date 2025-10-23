<?php
require_once __DIR__ . '/../config/config.php';

class Database {
    private static $instance = null;
    private $pdo;
    
    private function __construct() {
        try {
            // Create database directory if it doesn't exist
            $dbDir = dirname(Config::getDatabasePath());
            if (!is_dir($dbDir)) {
                mkdir($dbDir, 0777, true);
            }
            
            $this->pdo = new PDO('sqlite:' . Config::getDatabasePath());
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            
            // Enable foreign key constraints
            $this->pdo->exec('PRAGMA foreign_keys = ON');
            
            $this->initializeTables();
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->pdo;
    }
    
    private function initializeTables() {
        $this->createTables();
        $this->insertDefaultData();
    }
    
    private function createTables() {
        $sql = "
        -- Companies table
        CREATE TABLE IF NOT EXISTS companies (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name VARCHAR(255) NOT NULL UNIQUE,
            email VARCHAR(255) NOT NULL UNIQUE,
            phone VARCHAR(20),
            address TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        
        -- Users table
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(255) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            role VARCHAR(20) NOT NULL DEFAULT 'user',
            company_id INTEGER,
            virtual_credit DECIMAL(10,2) DEFAULT 100.00,
            is_active BOOLEAN DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (company_id) REFERENCES companies(id)
        );
        
        -- Trips table
        CREATE TABLE IF NOT EXISTS trips (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            company_id INTEGER NOT NULL,
            origin VARCHAR(255) NOT NULL,
            destination VARCHAR(255) NOT NULL,
            departure_date DATE NOT NULL,
            departure_time TIME NOT NULL,
            arrival_time TIME NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            total_seats INTEGER NOT NULL DEFAULT 40,
            available_seats INTEGER NOT NULL DEFAULT 40,
            bus_number VARCHAR(50),
            description TEXT,
            status VARCHAR(20) DEFAULT 'active',
            is_active BOOLEAN DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (company_id) REFERENCES companies(id)
        );
        
        -- Discount coupons table
        CREATE TABLE IF NOT EXISTS coupons (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            code VARCHAR(50) NOT NULL UNIQUE,
            description TEXT,
            discount_type VARCHAR(20) NOT NULL DEFAULT 'percentage', -- percentage or fixed
            discount_value DECIMAL(10,2) NOT NULL,
            min_purchase DECIMAL(10,2) DEFAULT 0,
            max_discount DECIMAL(10,2),
            usage_limit INTEGER DEFAULT 0, -- 0 means unlimited
            used_count INTEGER DEFAULT 0,
            valid_from DATETIME NOT NULL,
            valid_until DATETIME NOT NULL,
            is_active BOOLEAN DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
        
        -- Tickets table
        CREATE TABLE IF NOT EXISTS tickets (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            trip_id INTEGER NOT NULL,
            user_id INTEGER NOT NULL,
            coupon_id INTEGER,
            seat_number INTEGER NOT NULL,
            original_price DECIMAL(10,2) NOT NULL,
            discount_amount DECIMAL(10,2) DEFAULT 0,
            final_price DECIMAL(10,2) NOT NULL,
            status VARCHAR(20) DEFAULT 'active', -- active, cancelled, used
            booking_reference VARCHAR(50) NOT NULL UNIQUE,
            purchased_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            cancelled_at DATETIME,
            pdf_path VARCHAR(255),
            FOREIGN KEY (trip_id) REFERENCES trips(id),
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (coupon_id) REFERENCES coupons(id),
            UNIQUE(trip_id, seat_number)
        );
        
        -- User sessions table
        CREATE TABLE IF NOT EXISTS user_sessions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            user_id INTEGER NOT NULL,
            session_token VARCHAR(255) NOT NULL UNIQUE,
            expires_at DATETIME NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id)
        );
        
        -- Create indexes for better performance
        CREATE INDEX IF NOT EXISTS idx_trips_company_id ON trips(company_id);
        CREATE INDEX IF NOT EXISTS idx_trips_departure_date ON trips(departure_date);
        CREATE INDEX IF NOT EXISTS idx_trips_departure_time ON trips(departure_time);
        CREATE INDEX IF NOT EXISTS idx_trips_origin_destination ON trips(origin, destination);
        CREATE INDEX IF NOT EXISTS idx_tickets_trip_id ON tickets(trip_id);
        CREATE INDEX IF NOT EXISTS idx_tickets_user_id ON tickets(user_id);
        CREATE INDEX IF NOT EXISTS idx_tickets_booking_reference ON tickets(booking_reference);
        CREATE INDEX IF NOT EXISTS idx_users_email ON users(email);
        CREATE INDEX IF NOT EXISTS idx_users_username ON users(username);
        CREATE INDEX IF NOT EXISTS idx_coupons_code ON coupons(code);
        CREATE INDEX IF NOT EXISTS idx_sessions_token ON user_sessions(session_token);
        CREATE INDEX IF NOT EXISTS idx_sessions_expires ON user_sessions(expires_at);
        ";
        
        $this->pdo->exec($sql);
    }
    
    private function insertDefaultData() {
        // Check if data already exists
        $stmt = $this->pdo->query("SELECT COUNT(*) as count FROM companies");
        $result = $stmt->fetch();
        
        if ($result['count'] == 0) {
            // Insert default companies
            $this->pdo->exec("
                INSERT INTO companies (name, email, phone, address) VALUES 
                ('Metro Bus Lines', 'info@metrobus.com', '+1-555-0101', '123 Metro Street, City Center'),
                ('Express Transport', 'contact@express.com', '+1-555-0102', '456 Express Avenue, Downtown'),
                ('City Connect', 'hello@cityconnect.com', '+1-555-0103', '789 Connect Road, Suburbs')
            ");
            
            // Insert default admin user
            $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $this->pdo->exec("
                INSERT INTO users (username, email, password_hash, first_name, last_name, role, virtual_credit) VALUES 
                ('admin', 'admin@bustickets.com', '$adminPassword', 'System', 'Administrator', 'admin', 1000.00)
            ");
            
            // Insert sample company admins
            $companyAdminPassword = password_hash('company123', PASSWORD_DEFAULT);
            $this->pdo->exec("
                INSERT INTO users (username, email, password_hash, first_name, last_name, role, company_id, virtual_credit) VALUES 
                ('metro_admin', 'admin@metrobus.com', '$companyAdminPassword', 'Metro', 'Admin', 'company_admin', 1, 500.00),
                ('express_admin', 'admin@express.com', '$companyAdminPassword', 'Express', 'Admin', 'company_admin', 2, 500.00)
            ");
            
            // Insert sample regular user
            $userPassword = password_hash('user123', PASSWORD_DEFAULT);
            $this->pdo->exec("
                INSERT INTO users (username, email, password_hash, first_name, last_name, role, virtual_credit) VALUES 
                ('testuser', 'user@example.com', '$userPassword', 'Test', 'User', 'user', 200.00)
            ");
            
            // Insert sample trips
            $this->pdo->exec("
                INSERT INTO trips (company_id, origin, destination, departure_date, departure_time, arrival_time, price, total_seats, available_seats, bus_number, description) VALUES 
                (1, 'New York', 'Washington DC', '2025-10-07', '08:00:00', '12:00:00', 45.00, 40, 40, 'MB-001', 'Comfortable express service'),
                (1, 'Washington DC', 'New York', '2025-10-07', '14:00:00', '18:00:00', 45.00, 40, 40, 'MB-002', 'Return service'),
                (2, 'Boston', 'Philadelphia', '2025-10-07', '09:30:00', '15:30:00', 55.00, 45, 45, 'EX-101', 'Premium express service'),
                (2, 'Philadelphia', 'Boston', '2025-10-07', '16:00:00', '22:00:00', 55.00, 45, 45, 'EX-102', 'Evening service'),
                (3, 'Chicago', 'Detroit', '2025-10-07', '07:00:00', '11:30:00', 35.00, 38, 38, 'CC-201', 'Budget friendly option')
            ");
            
            // Insert sample coupons
            $this->pdo->exec("
                INSERT INTO coupons (code, description, discount_type, discount_value, min_purchase, valid_from, valid_until) VALUES 
                ('WELCOME10', 'Welcome discount for new users', 'percentage', 10.00, 20.00, '2025-01-01 00:00:00', '2025-12-31 23:59:59'),
                ('SAVE5', 'Save \$5 on any trip', 'fixed', 5.00, 30.00, '2025-01-01 00:00:00', '2025-12-31 23:59:59'),
                ('STUDENT15', 'Student discount', 'percentage', 15.00, 25.00, '2025-01-01 00:00:00', '2025-12-31 23:59:59')
            ");
        }
    }
}