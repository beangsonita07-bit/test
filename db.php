<?php
// db.php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pro04_fack_cms";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add this line to handle special characters correctly
$conn->set_charset("utf8mb4");
?>