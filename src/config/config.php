<?php
class Config {
    // Database configuration
    const DB_PATH = __DIR__ . '/../../database/bus_tickets.db';
    
    // Application settings
    const APP_NAME = 'Bus Tickets';
    const BASE_URL = 'http://localhost:8080';
    
    // Security settings
    const SESSION_TIMEOUT = 3600; // 1 hour in seconds
    const PASSWORD_MIN_LENGTH = 6;
    
    // Business rules
    const CANCELLATION_HOURS_LIMIT = 1; // Minimum hours before departure to cancel
    const DEFAULT_USER_CREDIT = 100.00; // Default credit for new users
    
    // Roles
    const ROLE_VISITOR = 'visitor';
    const ROLE_USER = 'user';
    const ROLE_COMPANY_ADMIN = 'company_admin';
    const ROLE_ADMIN = 'admin';
    
    // PDF settings
    const TICKETS_DIR = __DIR__ . '/../../tickets/';
    
    public static function getDatabasePath() {
        return self::DB_PATH;
    }
    
    public static function getBaseUrl() {
        return self::BASE_URL;
    }
}