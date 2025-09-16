<?php
$host = "localhost";
$port = 3307;
$username = "root";
$password = "";
$database = "exam_data";

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
