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
CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100),
    student_branch VARCHAR(50),
    student_department VARCHAR(50),
    student_email VARCHAR(100),
    student_phoneno VARCHAR(15),
    student_add TEXT
);

