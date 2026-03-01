<?php
$host = "localhost";
$user = "root";
$pass = ""; // default in XAMPP
$db = "bakejoy"; // database name

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
