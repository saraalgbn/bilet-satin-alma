<?php
/**
 * Middleware Examples for Bus Tickets Router
 *
 * Middleware functions can be:
 * 1. Closures/anonymous functions
 * 2. Named middleware strings (handled in Router::runNamedMiddleware)
 * 3. Class methods
 */

// Example 1: Simple authentication middleware (closure)
$authMiddleware = function() {
    global $auth;
    if (!$auth->isLoggedIn()) {
        header('Location: ' . route('login'));
        exit;
    }
    return true;
};

// Example 2: Role-based middleware
$adminMiddleware = function() {
    global $auth;
    if (!$auth->hasRole(Config::ROLE_ADMIN)) {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>Admin access required.</p>';
        return false;
    }
    return true;
};

// Example 3: Rate limiting middleware
$rateLimitMiddleware = function() {
    $ip = $_SERVER['REMOTE_ADDR'];
    $key = "rate_limit_$ip";

    // Simple in-memory rate limiting (in production, use Redis or database)
    static $requests = [];

    $now = time();
    $window = 60; // 1 minute window
    $limit = 100; // 100 requests per minute

    if (!isset($requests[$ip])) {
        $requests[$ip] = [];
    }

    // Remove old requests outside the window
    $requests[$ip] = array_filter($requests[$ip], function($timestamp) use ($now, $window) {
        return ($now - $timestamp) < $window;
    });

    if (count($requests[$ip]) >= $limit) {
        http_response_code(429);
        echo '<h1>429 Too Many Requests</h1><p>Please slow down.</p>';
        return false;
    }

    $requests[$ip][] = $now;
    return true;
};

// Example 4: Logging middleware
$loggingMiddleware = function() {
    $method = $_SERVER['REQUEST_METHOD'];
    $uri = $_SERVER['REQUEST_URI'];
    $ip = $_SERVER['REMOTE_ADDR'];
    $timestamp = date('Y-m-d H:i:s');

    error_log("[$timestamp] $method $uri from $ip");
    return true;
};

// Example 5: CORS middleware for API routes
$corsMiddleware = function() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }

    return true;
};

// Example 6: JSON response middleware for API routes
$jsonResponseMiddleware = function() {
    header('Content-Type: application/json');
    return true;
};

// Example 7: Maintenance mode middleware
$maintenanceMiddleware = function() {
    if (file_exists(__DIR__ . '/../../maintenance.flag')) {
        http_response_code(503);
        echo '<h1>503 Service Unavailable</h1><p>Site is under maintenance.</p>';
        return false;
    }
    return true;
};

// Usage examples:
/*
// Apply global middlewares
$router->middleware($loggingMiddleware);
$router->middleware($maintenanceMiddleware);

// Apply to specific routes
$router->get('/api/data', 'api_handler.php', [$authMiddleware, $jsonResponseMiddleware]);

// Apply to route groups
$router->group('/api', function($router) {
    $router->get('/users', 'api_users.php');
    $router->post('/users', 'api_create_user.php');
}, [$authMiddleware, $corsMiddleware, $jsonResponseMiddleware]);
*/
?>