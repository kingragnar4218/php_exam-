<?php
include 'db.php';
$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student List</title>
</head>
<body>
    <h1>Student List</h1>
    <a href="create.php">Add New Student</a>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Branch</th>
            <th>Department</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['student_id'] ?></td>
            <td><?= $row['student_name'] ?></td>
            <td><?= $row['student_branch'] ?></td>
            <td><?= $row['student_department'] ?></td>
            <td><?= $row['student_email'] ?></td>
            <td><?= $row['student_phoneno'] ?></td>
            <td><?= $row['student_add'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['student_id'] ?>">Edit</a> |
                <a href="delete.php?id=<?= $row['student_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
