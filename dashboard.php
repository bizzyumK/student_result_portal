<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Dashboard</title>
</head>
<body>
    <div class="container">
        <h1>Welcome Admin</h1>
        <a href="add_student.php">Add Student</a>
        <a href="add_subject.php">Add Subject</a>
        <a href="add_result.php">Add Result</a>
        <a href="view_result.php">View Results</a>
        <a style="color: red" href="logout.php">Logout</a>
    </div>
</body>
</html>