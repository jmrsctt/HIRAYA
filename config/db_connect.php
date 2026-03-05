<?php 
/* --- 1. Database Credentials --- */
// Change these if your hosting or local setup uses a different password/dbname
$servername = "localhost";
$username   = "root";     // Default for XAMPP
$password   = "";         // Default for XAMPP is empty
$database   = "hiraya_db";

/* --- 2. Create Connection --- */
// Using the MySQLi class to establish the link
$conn = new mysqli($servername, $username, $password, $database);

/* --- 3. Check Connection --- */
// If the connection fails, the script stops and shows the error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* --- 4. Set Character Set --- */
// Ensures that names with special characters (like ñ) are handled correctly
$conn->set_charset("utf8mb4");
?>