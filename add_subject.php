<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
$message = "";
if (isset($_POST['save'])) {
    $sub = $_POST['subject'];
    mysqli_query($conn, "INSERT INTO subjects(subject_name)
    VALUES('$sub')");
    $message = "Subject added!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Add Subject</title>
</head>
<body>
    <div class="container">
        <h2>Add Subject</h2>
        <?php if ($message != "")
            echo "<p style='color:green;'>$message</p>"; ?>
        <form method="POST">
            <input type="text" name="subject" placeholder="Subject Name" required>
            <button type="submit" name="save">Save</button>
        </form>
        <a href="dashboard.php">← Back</a>
    </div>
</body>
</html>