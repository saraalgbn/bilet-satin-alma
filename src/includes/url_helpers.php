<?php
/**
 * URL Helper Functions for Bus Tickets
 * Provides easy URL generation using named routes
 */

// Global function to generate URLs using named routes
function route($name, $params = []) {
    global $router;
    if (!$router) {
        throw new Exception('Router not initialized');
    }
    return $router->url($name, $params);
}

// Alternative function name for consistency
function url($name, $params = []) {
    return route($name, $params);
}
?>