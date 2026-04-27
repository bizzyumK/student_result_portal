<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
$message = "";
if (isset($_POST['save'])) {
    $roll = $_POST['roll'];
    $name = $_POST['name'];
    $class = $_POST['class'];
    mysqli_query($conn, "INSERT INTO students(roll_no,name,class)
    VALUES('$roll','$name','$class')");
    $message = "Student added!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Add Student</title>
</head>
<body>
    <div class="container">
        <h2>Add Student</h2>
        <?php if ($message != "")
            echo "<p style='color:green;'>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="roll" placeholder="Roll No" required>
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="class" placeholder="Class" required>
            <button type="submit" name="save">Save</button>
        </form>
        <a href="dashboard.php">← Back</a>
    </div>
</body>
</html>