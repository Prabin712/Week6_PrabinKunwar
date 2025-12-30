<?php
require 'db.php';
$con = dbConnect();

// Fetch all students
$sql = "SELECT * FROM students";
$stmt = $con->prepare($sql);
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
</head>
<body>

<h2>Student List</h2>
<a href="add.php">Add New Student</a>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($students as $student): ?>
    <tr>
        <td><?= htmlspecialchars($student['name']); ?></td>
        <td><?= htmlspecialchars($student['email']); ?></td>
        <td><?= htmlspecialchars($student['course']); ?></td>
        <td>
            <a href="edit.php?id=<?= $student['id']; ?>">Edit</a> |
            <a href="delete.php?id=<?= $student['id']; ?>" 
               onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
