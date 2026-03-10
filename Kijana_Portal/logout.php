<?php
/**
 * Logout Script
 * Destroys the session and redirects back to the login page
 */

session_start();

// Unset all session variables
$_SESSION = array();

// If you want to be extra thorough (optional but recommended)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Completely destroy the session
session_destroy();

// Redirect to student portal login page
header("Location: student_portal.php");
exit;
?>