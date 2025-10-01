<?php
// Database credentials
$host = "localhost";   // XAMPP default
$user = "root";        // XAMPP default
$pass = "";            // empty by default
$db   = "portal_db";   // your database name

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Database connected successfully!";
?>
