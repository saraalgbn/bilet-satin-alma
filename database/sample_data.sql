-- Sample data for Bus Tickets

-- Insert companies
INSERT OR IGNORE INTO companies (name, description) VALUES
('Metro Bus Company', 'Leading bus transportation in the city'),
('Express Lines', 'Fast and reliable intercity travel'),
('City Connect', 'Local and regional bus services');

-- Insert demo users
-- Admin user
INSERT OR IGNORE INTO users (username,email, password, first_name, last_name, role, credit) VALUES
('admin','admin@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System', 'Admin', 'admin', 0.00);

-- Company admin for Metro Bus
INSERT OR IGNORE INTO users (username, email, password, first_name, last_name, role, credit, company_id) VALUES
('metro_admin', 'metro_admin@test.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Metro', 'Admin', 'company_admin', 0.00, 1);

-- Regular user
INSERT OR IGNORE INTO users (username, email, password, first_name, last_name, role, credit) VALUES
('testuser', 'testuser@test.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Test', 'User', 'user', 1000.00);

-- Insert sample trips
INSERT OR IGNORE INTO trips (company_id, origin, destination, departure_date, departure_time, arrival_time, price, available_seats, total_seats) VALUES
(1, 'New York', 'Boston', '2024-02-15', '08:00', '12:00', 45.00, 48, 50),
(1, 'New York', 'Boston', '2024-02-15', '14:00', '18:00', 45.00, 50, 50),
(1, 'Boston', 'New York', '2024-02-16', '09:00', '13:00', 45.00, 49, 50),
(2, 'New York', 'Washington DC', '2024-02-15', '07:30', '14:30', 75.00, 45, 50),
(2, 'Washington DC', 'New York', '2024-02-16', '08:00', '15:00', 75.00, 50, 50),
(3, 'New York', 'Philadelphia', '2024-02-15', '10:00', '12:30', 25.00, 47, 50),
(3, 'Philadelphia', 'New York', '2024-02-15', '13:00', '15:30', 25.00, 50, 50),
(1, 'New York', 'Boston', '2024-02-20', '08:00', '12:00', 45.00, 50, 50),
(2, 'New York', 'Washington DC', '2024-02-20', '07:30', '14:30', 75.00, 50, 50),
(3, 'New York', 'Philadelphia', '2024-02-20', '10:00', '12:30', 25.00, 50, 50);

-- Insert sample coupons
INSERT OR IGNORE INTO coupons (code, discount_type, discount_value, valid_from, valid_until, usage_limit) VALUES
('WELCOME10', 'percentage', 10.00, '2024-01-01', '2024-12-31', 100),
('SAVE20', 'fixed', 20.00, '2024-01-01', '2024-12-31', 50),
('FIRSTTRIP', 'percentage', 15.00, '2024-01-01', '2024-12-31', 200);