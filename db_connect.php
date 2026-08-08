<?php
$host = 'localhost';
$dbname = 'maxwell_db';
$username = 'root'; // Default for XAMPP
$password = '';     // Default for XAMPP (empty)

$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to handle special characters correctly
$conn->set_charset("utf8");
?>