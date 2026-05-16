<?php
// Database configuration
define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_NAME', getenv('DB_NAME') ?: 'sdatt');
define('DB_USER', getenv('DB_USER') ?: 'sdatt');
define('DB_PASS', getenv('DB_PASS') ?: '123456');

// SMTP configuration
define('SMTP_HOST', getenv('SMTP_HOST') ?: 'smtp.qq.com');
define('SMTP_PORT', getenv('SMTP_PORT') ?: 587);
define('SMTP_USER', getenv('SMTP_USER') ?: '11867112@qq.com');
define('SMTP_PASS', getenv('SMTP_PASS') ?: 'rkplyjydpnhjbgfi');
define('SMTP_FROM', getenv('SMTP_FROM') ?: '11867112@qq.com');
define('SMTP_FROM_NAME', getenv('SMTP_FROM_NAME') ?: 'Chat System');

// Email sending configuration
define('ENABLE_EMAIL', filter_var(getenv('ENABLE_EMAIL') ?: true, FILTER_VALIDATE_BOOLEAN));

// Other configs
define('CODE_EXPIRY_MINUTES', 10);

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper function for DB connection
function get_db_connection() {
    try {
        error_log("Attempting DB connection to " . DB_HOST);
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        // Set a short timeout (2 seconds) to avoid hangs
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 2,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        error_log("DB connection successful");
        return $pdo;
    } catch (PDOException $e) {
        error_log("DB connection failed: " . $e->getMessage());
        header('Content-Type: application/json', true, 500);
        die(json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()]));
    }
}
?>
