<?php
// Configuration settings
define('SITE_NAME', 'IPTV Player');
define('SITE_URL', 'http://localhost/github/');

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'iptv_player');
define('DB_USER', 'root');
define('DB_PASS', '');

// Security
define('ENCRYPTION_KEY', 'your-secret-key-here');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>