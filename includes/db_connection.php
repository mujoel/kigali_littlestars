<?php
/**
 * Database Connection
 * 
 * This file handles the database connection using PDO.
 * It includes error handling and connection testing.
 */

// Database configuration
$db_host = 'localhost';     // Database host
$db_name = 'nursery_school'; // Database name
$db_user = 'root';          // Database username (default for XAMPP)
$db_pass = '';              // Database password (default for XAMPP is empty)

// Error reporting (only in development)
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Create PDO connection
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    // Log the error to a file for security
    error_log("Database connection failed: " . $e->getMessage());
    
    // Show a generic error message to the user
    die("Connection to the database failed. Please try again later.");
}

// Function to safely close the database connection
function closeDatabaseConnection() {
    global $pdo;
    $pdo = null;
}

// Register the shutdown function to close the connection
register_shutdown_function('closeDatabaseConnection');
?>
