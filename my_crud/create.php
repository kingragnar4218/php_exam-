<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['student_name'];
    $branch = $_POST['student_branch'];
    $department = $_POST['student_department'];
    $email = $_POST['student_email'];
    $phone = $_POST['student_phoneno'];
    $address = $_POST['student_add'];

    $sql = "INSERT INTO students (student_name, student_branch, student_department, student_email, student_phoneno, student_add) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssssss", $name, $branch, $department, $email, $phone, $address);
    $stmt->execute();

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Student</title>
</head>
<body>
    <h1>Add New Student</h1>
    <form method="post">
        Name: <input type="text" name="student_name" required><br><br>
        Branch: <input type="text" name="student_branch" required><br><br>
        Department: <input type="text" name="student_department" required><br><br>
        Email: <input type="email" name="student_email" required><br><br>
        Phone: <input type="text" name="student_phoneno" required><br><br>
        Address: <textarea name="student_add" required></textarea><br><br>
        <button type="submit">Add Student</button>
    </form>
    <a href="index.php">Back to list</a>
</body>
</html>
