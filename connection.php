<?php
$servername = "localhost";
$username = "root";
$password = "Dasun2005#";
$dbname = "subagems";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // If database doesn't exist, create it
    if ($conn->connect_errno == 1049) {
        die("Database 'subagems' not found. Please run setup.php first.");
    } else {
        die("Connection failed: " . $conn->connect_error);
    }
}
?>