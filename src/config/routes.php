<?php
/**
 * Routes Configuration for Bus Tickets
 *
 * This file demonstrates the advanced routing features:
 * - Dynamic routes with parameters
 * - Route groups
 * - Middleware
 * - HTTP method routing
 */

// Language switcher
$router->get('/set-language', function() {
    if (isset($_GET['lang'])) {
        setLanguage($_GET['lang']);
    }
    $redirect = $_GET['redirect'] ?? '/';
    header('Location: ' . route('home') . (isset($_GET['lang']) ? '?lang=' . $_GET['lang'] : ''));
    exit;
});
$router->name('set.language');

// Web Routes
$router->get('/', 'templates/home.php');
$router->name('home');
$router->get('/login', 'templates/login.php');
$router->name('login');
$router->get('/register', 'templates/register.php');
$router->name('register');
$router->get('/logout', function() {
    global $auth;
    $auth->logout();
    header('Location: ' . route('home'));
    exit;
});
$router->name('logout');

// Trip Routes with dynamic parameters
$router->get('/search', 'templates/search.php');
$router->name('search');
$router->get('/trip/{id}', 'templates/trip_details.php');
$router->name('trip.details'); // /trip/123
$router->get('/trip', 'templates/trip_details.php');
$router->name('trip.details.fallback'); // /trip?id=123 (fallback)

// Protected Routes
$router->group('', function($router) {
    $router->get('/my-tickets', 'templates/my_tickets.php');
    $router->name('my.tickets');
    $router->get('/download-ticket', 'templates/download_ticket.php');
    $router->name('download.ticket');
    $router->post('/book', 'templates/book_ticket.php');
    $router->name('book.ticket');
}, ['auth']);

$router->group('', function($router) {
    $router->get('/company-admin', 'templates/company_admin.php');
    $router->name('company.admin');
}, ['company_admin']);

$router->group('', function($router) {
    $router->get('/admin', 'templates/admin.php');
    $router->name('admin');
}, ['admin']);

// API Routes Group
$router->group('/api', function($router) {
    $router->post('/login', 'src/includes/api_login.php');
    $router->name('api.login');
    $router->post('/register', 'src/includes/api_register.php');
    $router->name('api.register');
    $router->post('/book-ticket', 'src/includes/api_book_ticket.php');
    $router->name('api.book.ticket');
    $router->post('/cancel-ticket', 'src/includes/api_cancel_ticket.php');
    $router->name('api.cancel.ticket');
    $router->post('/apply-coupon', 'src/includes/api_apply_coupon.php');
    $router->name('api.apply.coupon');
    $router->get('/trips', 'src/includes/api_trips.php');
    $router->name('api.trips');

    // Company admin API
    $router->any('/company-trips', 'src/includes/api_company_trips.php');
    $router->name('api.company.trips');

    // Admin API
    $router->any('/admin', 'src/includes/api_admin.php');
    $router->name('api.admin');
});

// Example of advanced routes (commented out but available for future use):
/*
// User profile routes
$router->get('/user/{id}', function($params) {
    $userId = $params['id'];
    // Show user profile
});

// Optional parameters
$router->get('/search/{from?}/{to?}', function($params) {
    $from = $params['from'] ?? null;
    $to = $params['to'] ?? null;
    // Search with optional parameters
});

// Admin routes with multiple middleware
$router->group('/admin', function($router) {
    $router->get('/dashboard', 'templates/admin_dashboard.php');
    $router->get('/users', 'templates/admin_users.php');
    $router->get('/reports', 'templates/admin_reports.php');
}, ['auth', 'admin']);

// API versioning
$router->group('/api/v1', function($router) {
    $router->get('/trips', 'src/includes/api_v1_trips.php');
    $router->post('/bookings', 'src/includes/api_v1_bookings.php');
});
*/
?>