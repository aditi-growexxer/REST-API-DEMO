<?php
// Route static files directly
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $fullPath = __DIR__ . $path;

    if (is_file($fullPath)) {
        return false; // serve the requested resource as-is
    }
}

// Fallback to main PHP file (API entry)
include_once __DIR__ . '/api/users.php';
