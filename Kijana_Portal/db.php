<?php
/**
 * Database Connection Configuration
 * For XAMPP default setup (root user with no password)
 */

// ================== CHANGE THESE ONLY IF NEEDED ==================
$host     = "localhost";          // Usually "localhost" or "127.0.0.1"
$username = "root";               // Default XAMPP MySQL user
$password = "";                   // Default XAMPP: empty password
$database = "StudentPortalDB";    // Must match the database name you created in phpMyAdmin
// =================================================================

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    // In production: log error instead of showing to user
    die("Database connection failed: " . $conn->connect_error);
}

// Set charset to support special characters (important for names, etc.)
$conn->set_charset("utf8mb4");

// Optional: show success in development (remove in production)
# echo "<!-- Connected to database successfully -->";

?>