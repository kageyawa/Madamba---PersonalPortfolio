<?php
$host = "127.0.0.1";       // Changed to IP for Windows compatibility
$username = "root";        // Your DB username
$password = "";            // Your DB password
$dbname = "portfolio_db";  // Your database name

// Create connection
$conn = new mysqli($host, $username, $password, $dbname, 3306); // Specify port 3306

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
