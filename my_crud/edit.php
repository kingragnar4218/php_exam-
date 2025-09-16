<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE student_id = $id");
$student = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['student_name'];
    $branch = $_POST['student_branch'];
    $department = $_POST['student_department'];
    $email = $_POST['student_email'];
    $phone = $_POST['student_phoneno'];
    $address = $_POST['student_add'];

    $sql = "UPDATE students SET student_name=?, student_branch=?, student_department=?, student_email=?, student_phoneno=?, student_add=? WHERE student_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssi", $name, $branch, $department, $email, $phone, $address, $id);
    $stmt->execute();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>
    <form method="post">
        Name: <input type="text" name="student_name" value="<?= $student['student_name'] ?>" required><br><br>
        Branch: <input type="text" name="student_branch" value="<?= $student['student_branch'] ?>" required><br><br>
        Department: <input type="text" name="student_department" value="<?= $student['student_department'] ?>" required><br><br>
        Email: <input type="email" name="student_email" value="<?= $student['student_email'] ?>" required><br><br>
        Phone: <input type="text" name="student_phoneno" value="<?= $student['student_phoneno'] ?>" required><br><br>
        Address: <textarea name="student_add" required><?= $student['student_add'] ?></textarea><br><br>
        <button type="submit">Update Student</button>
    </form>
    <a href="index.php">Back to list</a>
</body>
</html>
