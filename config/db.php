<?php
$host = "localhost";       // Hostname
$user = "root";            // Default MySQL user for XAMPP
$pass = "manibharathy@2012";                // No password in default XAMPP
$db   = "chatbot";         // Your database name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Uncomment this line to test connection:
// echo "Database connected successfully!";
?>
