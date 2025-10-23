<?php
/**
 * Advanced Router Class for Bus Tickets
 * Supports dynamic routes, HTTP methods, middleware, and route groups
 */
class Router {
    private $routes = [];
    private $middlewares = [];
    private $groupPrefix = '';
    private $groupMiddlewares = [];
    private $namedRoutes = [];

    /**
     * Constructor
     */
    public function __construct() {
        $this->routes = [];
        $this->middlewares = [];
        $this->groupPrefix = '';
        $this->groupMiddlewares = [];
        $this->namedRoutes = [];
    }

    /**
     * Add a route
     */
    public function add($method, $path, $handler, $middlewares = [], $name = null) {
        $fullPath = $this->groupPrefix . $path;
        $routeKey = [
            'method' => strtoupper($method),
            'path' => $fullPath,
            'handler' => $handler,
            'middlewares' => array_merge($this->groupMiddlewares, $middlewares),
            'params' => []
        ];

        $this->routes[] = $routeKey;

        // Store named route
        if ($name) {
            $this->namedRoutes[$name] = $routeKey;
        }
    }

    /**
     * Add GET route
     */
    public function get($path, $handler, $middlewares = []) {
        $this->add('GET', $path, $handler, $middlewares);
    }

    /**
     * Add POST route
     */
    public function post($path, $handler, $middlewares = []) {
        $this->add('POST', $path, $handler, $middlewares);
    }

    /**
     * Add PUT route
     */
    public function put($path, $handler, $middlewares = []) {
        $this->add('PUT', $path, $handler, $middlewares);
    }

    /**
     * Add DELETE route
     */
    public function delete($path, $handler, $middlewares = []) {
        $this->add('DELETE', $path, $handler, $middlewares);
    }

    /**
     * Add ANY method route
     */
    public function any($path, $handler, $middlewares = []) {
        $this->add('ANY', $path, $handler, $middlewares);
    }

    /**
     * Add named route (fluent interface)
     */
    public function name($name) {
        if (!empty($this->routes)) {
            $lastRoute = end($this->routes);
            $this->namedRoutes[$name] = $lastRoute;
        }
        return $this;
    }

    /**
     * Generate URL for named route
     */
    public function url($name, $params = []) {
        if (!isset($this->namedRoutes[$name])) {
            throw new Exception("Named route '$name' not found");
        }

        $route = $this->namedRoutes[$name];
        $path = $route['path'];

        // Replace parameters in path
        foreach ($params as $key => $value) {
            $path = str_replace("{{$key}}", $value, $path);
            $path = str_replace("{{$key}?}", $value, $path);
        }

        // Remove optional parameters that weren't provided
        $path = preg_replace('/\{[^}]+\?\}/', '', $path);

        // Get base path from server variables or use default
        $basePath = '/bilet-satin-alma/public';
        if (isset($_SERVER['SCRIPT_NAME'])) {
            $scriptPath = dirname($_SERVER['SCRIPT_NAME']);
            if (strpos($scriptPath, '/bilet-satin-alma/public') !== false) {
                $basePath = $scriptPath;
            }
        }

        return $basePath . $path;
    }

    /**
     * Create a route group
     */
    public function group($prefix, $callback, $middlewares = []) {
        $previousPrefix = $this->groupPrefix;
        $previousMiddlewares = $this->groupMiddlewares;

        $this->groupPrefix .= $prefix;
        $this->groupMiddlewares = array_merge($this->groupMiddlewares, $middlewares);

        call_user_func($callback, $this);

        $this->groupPrefix = $previousPrefix;
        $this->groupMiddlewares = $previousMiddlewares;
    }

    /**
     * Add global middleware
     */
    public function middleware($middleware) {
        $this->middlewares[] = $middleware;
    }

    /**
     * Match a route against the current request
     */
    public function match($method, $uri) {
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method && $route['method'] !== 'ANY') {
                continue;
            }

            $pattern = $this->convertToRegex($route['path']);
            if (preg_match($pattern, $uri, $matches)) {
                // Extract parameters
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = $value;
                    }
                }

                return [
                    'route' => $route,
                    'params' => $params
                ];
            }
        }

        return null;
    }

    /**
     * Convert route path to regex pattern
     */
    private function convertToRegex($path) {
        // Replace {param} with named capture groups
        $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', '(?P<$1>[^/]+)', $path);

        // Replace {param?} with optional named capture groups
        $pattern = preg_replace('/\{([a-zA-Z_][a-zA-Z0-9_]*)\?\}/', '(?P<$1>[^/]+)?', $pattern);

        // Escape forward slashes
        $pattern = str_replace('/', '\/', $pattern);

        return '/^' . $pattern . '$/';
    }

    /**
     * Dispatch the request
     */
    public function dispatch($method, $uri) {
        $method = strtoupper($method);

        // Run global middlewares
        foreach ($this->middlewares as $middleware) {
            if (!$this->runMiddleware($middleware)) {
                return;
            }
        }

        $match = $this->match($method, $uri);

        if ($match) {
            $route = $match['route'];
            $params = $match['params'];

            // Run route middlewares
            foreach ($route['middlewares'] as $middleware) {
                if (!$this->runMiddleware($middleware)) {
                    return;
                }
            }

            // Call the handler
            if (is_callable($route['handler'])) {
                call_user_func($route['handler'], $params);
            } elseif (is_string($route['handler'])) {
                $this->handleStringHandler($route['handler'], $params);
            } else {
                throw new Exception('Invalid route handler');
            }
        } else {
            $this->handle404();
        }
    }

    /**
     * Run middleware
     */
    private function runMiddleware($middleware) {
        if (is_callable($middleware)) {
            return call_user_func($middleware);
        } elseif (is_string($middleware)) {
            return $this->runNamedMiddleware($middleware);
        }
        return true;
    }

    /**
     * Run named middleware
     */
    private function runNamedMiddleware($name) {
        // You can extend this to support named middlewares
        switch ($name) {
            case 'auth':
                return $this->authMiddleware();
            case 'admin':
                return $this->adminMiddleware();
            case 'company_admin':
                return $this->companyAdminMiddleware();
            default:
                return true;
        }
    }

    /**
     * Authentication middleware
     */
    private function authMiddleware() {
        global $auth;
        if (!$auth->isLoggedIn()) {
            header('Location: ' . $this->url('login'));
            exit;
        }
        return true;
    }

    /**
     * Admin middleware
     */
    private function adminMiddleware() {
        global $auth;
        if (!$auth->hasRole(Config::ROLE_ADMIN)) {
            $this->handle403();
            return false;
        }
        return true;
    }

    /**
     * Company admin middleware
     */
    private function companyAdminMiddleware() {
        global $auth;
        if (!$auth->hasRole(Config::ROLE_COMPANY_ADMIN)) {
            $this->handle403();
            return false;
        }
        return true;
    }

    /**
     * Handle string-based handlers (file includes)
     */
    private function handleStringHandler($handler, $params) {
        // Extract directory and file
        $parts = explode('@', $handler);
        if (count($parts) === 2) {
            $file = $parts[0];
            $function = $parts[1];

            // Include the file if it exists
            $filePath = __DIR__ . '/../../' . $file;
            if (file_exists($filePath)) {
                require_once $filePath;
                if (function_exists($function)) {
                    call_user_func($function, $params);
                    return;
                }
            }
        }

        // Fallback to direct file include
        $filePath = __DIR__ . '/../../' . $handler;
        if (file_exists($filePath)) {
            // Make params available to the included file
            $_ROUTE_PARAMS = $params;
            require_once $filePath;
        } else {
            $this->handle404();
        }
    }

    /**
     * Handle 404 errors
     */
    private function handle404() {
        http_response_code(404);

        // Check if we're in a web context (not CLI/testing)
        if (!defined('STDIN') && function_exists('route')) {
            include __DIR__ . '/../../templates/404.php';
        } else {
            // Fallback for CLI/testing context
            echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - Bus Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container text-center py-5">
        <i class="fas fa-exclamation-triangle fa-4x text-warning mb-4"></i>
        <h1 class="display-1 text-muted">404</h1>
        <h2>Page Not Found</h2>
        <p class="lead text-muted">The page you\'re looking for doesn\'t exist.</p>
        <a href="/bilet-satin-alma/public/" class="btn btn-primary">Go Home</a>
    </div>
</body>
</html>';
        }
    }

    /**
     * Handle 403 errors
     */
    private function handle403() {
        http_response_code(403);
        echo '<h1>403 Forbidden</h1><p>You do not have permission to access this resource.</p>';
    }

    /**
     * Get all routes (for debugging)
     */
    public function getRoutes() {
        return $this->routes;
    }
}
?>