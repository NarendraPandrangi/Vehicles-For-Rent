<?php
$servername = "localhost";
$username = "naren";
$password = "naren@2005";
$database = "new";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
