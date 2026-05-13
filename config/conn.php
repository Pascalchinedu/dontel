<?php
// Configuration
$host = "localhost";
$username = "root";
$password = "";
$name = "dontel";

// Connection
$conn = new mysqli($host, $username, $password,  $name);

// Check connection
if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}
?>