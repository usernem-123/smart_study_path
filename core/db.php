<?php
// db.php - Database connection

$servername = "localhost";   // usually "localhost"
$username   = "root";        // your MySQL username
$password   = "";            // your MySQL password
$database   = "study_path";  // your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: set charset to avoid encoding issues
$conn->set_charset("utf8mb4");

// Example usage:
// $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
// $stmt->bind_param("s", $email);
?>
