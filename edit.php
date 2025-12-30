<?php
require 'db.php';
$con = dbConnect();

$id = $_GET['id'];

// Get existing data
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->execute([$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $update = "UPDATE students SET name=?, email=?, course=? WHERE id=?";
    $stmt = $con->prepare($update);
    $stmt->execute([$name, $email, $course, $id]);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>

<h2>Edit Student</h2>

<form method="post">
    <input type="text" name="name" value="<?= $student['name']; ?>" required><br><br>
    <input type="email" name="email" value="<?= $student['email']; ?>" required><br><br>
    <input type="text" name="course" value="<?= $student['course']; ?>" required><br><br>
    <input type="submit" value="Update Student">
</form>

</body>
</html>
