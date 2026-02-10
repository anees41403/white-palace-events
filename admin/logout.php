<?php
require_once '../includes/config.php';

// Log the logout
if (isLoggedIn()) {
    logActivity('logout', 'User logged out: ' . $_SESSION['username']);
}

// Clear all session data
$_SESSION = array();

// Destroy session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy session
session_destroy();

// Redirect to login page
redirect('index.php');
?>
