
<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "career_restart";

// Create database connection
$conn = new mysqli($servername, $username, $password, $database);

// Check database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
