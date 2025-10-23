<?php
require_once __DIR__ . '/Database.php';

class Company {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAllCompanies() {
        try {
            $stmt = $this->db->prepare("SELECT * FROM companies ORDER BY name");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function getCompanyById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM companies WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }
    
    public function createCompany($data) {
        try {
            $errors = $this->validateCompanyData($data);
            if (!empty($errors)) {
                return ['success' => false, 'errors' => $errors];
            }
            
            $stmt = $this->db->prepare("
                INSERT INTO companies (name, email, phone, address) 
                VALUES (?, ?, ?, ?)
            ");
            
            $result = $stmt->execute([
                $data['name'],
                $data['email'],
                $data['phone'] ?? '',
                $data['address'] ?? ''
            ]);
            
            if ($result) {
                return ['success' => true, 'company_id' => $this->db->lastInsertId()];
            } else {
                return ['success' => false, 'errors' => ['Failed to create company']];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }
    
    public function updateCompany($id, $data) {
        try {
            $errors = $this->validateCompanyData($data);
            if (!empty($errors)) {
                return ['success' => false, 'errors' => $errors];
            }
            
            $stmt = $this->db->prepare("
                UPDATE companies SET name = ?, email = ?, phone = ?, address = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            
            $result = $stmt->execute([
                $data['name'],
                $data['email'],
                $data['phone'] ?? '',
                $data['address'] ?? '',
                $id
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Company updated successfully'];
            } else {
                return ['success' => false, 'errors' => ['Failed to update company']];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }
    
    public function deleteCompany($id) {
        try {
            // Check if company has trips
            $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM trips WHERE company_id = ?");
            $stmt->execute([$id]);
            $result = $stmt->fetch();
            
            if ($result['count'] > 0) {
                return ['success' => false, 'errors' => ['Cannot delete company with existing trips']];
            }
            
            // Check if company has admins
            $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM users WHERE company_id = ?");
            $stmt->execute([$id]);
            $result = $stmt->fetch();
            
            if ($result['count'] > 0) {
                return ['success' => false, 'errors' => ['Cannot delete company with existing admins']];
            }
            
            $stmt = $this->db->prepare("DELETE FROM companies WHERE id = ?");
            $result = $stmt->execute([$id]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Company deleted successfully'];
            } else {
                return ['success' => false, 'errors' => ['Failed to delete company']];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }
    
    private function validateCompanyData($data) {
        $errors = [];
        
        if (empty($data['name'])) {
            $errors[] = 'Company name is required';
        }
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Valid email address is required';
        }
        
        return $errors;
    }
}

class Coupon {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAllCoupons() {
        try {
            $stmt = $this->db->prepare("SELECT * FROM coupons ORDER BY created_at DESC");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function createCoupon($data) {
        try {
            $errors = $this->validateCouponData($data);
            if (!empty($errors)) {
                return ['success' => false, 'errors' => $errors];
            }
            
            $stmt = $this->db->prepare("
                INSERT INTO coupons (code, description, discount_type, discount_value, min_purchase, max_discount, usage_limit, valid_from, valid_until) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $result = $stmt->execute([
                $data['code'],
                $data['description'] ?? '',
                $data['discount_type'],
                $data['discount_value'],
                $data['min_purchase'] ?? 0,
                $data['max_discount'] ?? null,
                $data['usage_limit'] ?? 0,
                $data['valid_from'],
                $data['valid_until']
            ]);
            
            if ($result) {
                return ['success' => true, 'coupon_id' => $this->db->lastInsertId()];
            } else {
                return ['success' => false, 'errors' => ['Failed to create coupon']];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }
    
    public function updateCoupon($id, $data) {
        try {
            $errors = $this->validateCouponData($data);
            if (!empty($errors)) {
                return ['success' => false, 'errors' => $errors];
            }
            
            $stmt = $this->db->prepare("
                UPDATE coupons SET code = ?, description = ?, discount_type = ?, discount_value = ?, 
                min_purchase = ?, max_discount = ?, usage_limit = ?, valid_from = ?, valid_until = ?, 
                is_active = ?, updated_at = CURRENT_TIMESTAMP
                WHERE id = ?
            ");
            
            $result = $stmt->execute([
                $data['code'],
                $data['description'] ?? '',
                $data['discount_type'],
                $data['discount_value'],
                $data['min_purchase'] ?? 0,
                $data['max_discount'] ?? null,
                $data['usage_limit'] ?? 0,
                $data['valid_from'],
                $data['valid_until'],
                $data['is_active'] ?? 1,
                $id
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Coupon updated successfully'];
            } else {
                return ['success' => false, 'errors' => ['Failed to update coupon']];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }
    
    public function deleteCoupon($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM coupons WHERE id = ?");
            $result = $stmt->execute([$id]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Coupon deleted successfully'];
            } else {
                return ['success' => false, 'errors' => ['Failed to delete coupon']];
            }
            
        } catch (PDOException $e) {
            return ['success' => false, 'errors' => ['Database error: ' . $e->getMessage()]];
        }
    }
    
    private function validateCouponData($data) {
        $errors = [];
        
        if (empty($data['code'])) {
            $errors[] = 'Coupon code is required';
        }
        
        if (empty($data['discount_type']) || !in_array($data['discount_type'], ['percentage', 'fixed'])) {
            $errors[] = 'Valid discount type is required';
        }
        
        if (empty($data['discount_value']) || !is_numeric($data['discount_value']) || $data['discount_value'] <= 0) {
            $errors[] = 'Valid discount value is required';
        }
        
        if (empty($data['valid_from'])) {
            $errors[] = 'Valid from date is required';
        }
        
        if (empty($data['valid_until'])) {
            $errors[] = 'Valid until date is required';
        }
        
        if (!empty($data['valid_from']) && !empty($data['valid_until']) && 
            strtotime($data['valid_until']) <= strtotime($data['valid_from'])) {
            $errors[] = 'Valid until date must be after valid from date';
        }
        
        return $errors;
    }
}