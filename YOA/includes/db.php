<?php
$servername = "localhost";
$username = "yoa_user";
$password = "yoa_password";
$dbname = "yoa_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
