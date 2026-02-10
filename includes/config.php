<?php
/**
 * White Palace Events - Configuration File
 * Developer: Anees Abbasi (Computer Scientist)
 * For: Mr. Sarmad Saleem - White Palace Events
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session configuration
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'whitepalace');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application configuration
define('SITE_URL', 'http://localhost/white-palace-events');
define('SITE_TITLE', 'White Palace Events');
define('ADMIN_EMAIL', 'admin@whitepalace.com');

// WhatsApp configuration
define('WHATSAPP_NUMBER', '+923001234567');
define('WHATSAPP_MANAGER_NAME', 'Mr. Sarmad Saleem');

// Security configuration
define('CSRF_TOKEN_NAME', 'whitepalace_csrf_token');
define('SESSION_TIMEOUT', 3600); // 1 hour

// File upload configuration
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('UPLOAD_ALLOWED_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('UPLOAD_PATH', __DIR__ . '/../uploads/');

// Date/Time configuration
date_default_timezone_set('Asia/Karachi');

// Create database connection using PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}

// Helper function to get settings
function getSetting($key, $default = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $result = $stmt->fetch();
        return $result ? $result['setting_value'] : $default;
    } catch (PDOException $e) {
        return $default;
    }
}

// CSRF Token generation
function generateCSRFToken() {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

// CSRF Token validation
function validateCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

// Sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Generate booking code
function generateBookingCode() {
    $prefix = 'WP';
    $date = date('Ymd');
    $random = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 4));
    return $prefix . $date . $random;
}

// Format currency
function formatCurrency($amount) {
    $symbol = getSetting('currency_symbol', 'Rs.');
    return $symbol . ' ' . number_format($amount, 2);
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Check if admin
function isAdmin() {
    return isLoggedIn() && $_SESSION['user_role'] === 'admin';
}

// Redirect function
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Flash message
function setFlashMessage($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

// WhatsApp link generator
function generateWhatsAppLink($phone, $message = '') {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    $url = "https://wa.me/" . $phone;
    if (!empty($message)) {
        $url .= "?text=" . urlencode($message);
    }
    return $url;
}

// Log activity
function logActivity($action, $details = '') {
    global $pdo;
    try {
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        $ip = $_SERVER['REMOTE_ADDR'];
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $action, $details, $ip]);
    } catch (PDOException $e) {
        error_log("Activity log failed: " . $e->getMessage());
    }
}
?>
