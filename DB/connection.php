<?php
// Database configuration
$host = 'localhost';        // or your server IP
$db   = 'mspportal_castlesdb';              // your database name
$user = 'mspportal_castles';             // your database username
$pass = 'G@X0_Fg.wae]';                 // your database password

// Create connection using MySQLi with error reporting
$mysqli = new mysqli($host, $user, $pass, $db);

// Check connection
if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
}

// Optional: Set charset to avoid charset issues (e.g., UTF-8)
$mysqli->set_charset("utf8mb3");

// Echo success message
//echo "Successfully connected to the database.";
?>