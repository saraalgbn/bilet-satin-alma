<?php
session_start();

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include required files
require_once __DIR__ . '/../src/config/config.php';
require_once __DIR__ . '/../src/classes/Database.php';
require_once __DIR__ . '/../src/classes/Router.php';
require_once __DIR__ . '/../src/classes/Auth.php';
require_once __DIR__ . '/../src/classes/Trip.php';
require_once __DIR__ . '/../src/classes/Ticket.php';
require_once __DIR__ . '/../src/classes/Utils.php';
require_once __DIR__ . '/../src/includes/url_helpers.php';
require_once __DIR__ . '/../src/includes/translations.php';

// Initialize database
Database::getInstance();

// Handle language switching
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'tr'])) {
    setLanguage($_GET['lang']);
}

// Initialize Auth
$auth = new Auth();
$GLOBALS['auth'] = $auth;

// Initialize Router
$router = new Router();
$GLOBALS['router'] = $router;

// Load routes configuration
require_once __DIR__ . '/../src/config/routes.php';

// Get the request URI and remove query string
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Remove the base path (/bilet-satin-alma/public) from the URI
$basePath = '/bilet-satin-alma/public';
if (strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
}
$requestUri = $requestUri ?: '/';

// Dispatch the request
try {
    $router->dispatch($_SERVER['REQUEST_METHOD'], $requestUri);
} catch (Exception $e) {
    error_log('Router error: ' . $e->getMessage());
    http_response_code(500);
    echo '<h1>500 Internal Server Error</h1><p>Something went wrong. Please try again later.</p>';
}
?>