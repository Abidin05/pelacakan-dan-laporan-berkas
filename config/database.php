<?php
// Database configuration
$host = 'localhost';
$dbname = 'sistem_pelacakan_laporan';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // If database connection fails, we'll use sample data
    $pdo = null;
    error_log("Database connection failed: " . $e->getMessage());
}

// Function to get database connection
function getConnection() {
    global $pdo;
    return $pdo;
}
?>
