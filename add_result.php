<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
$message = "";
$students = mysqli_query($conn, "SELECT * FROM students");
$subjects = mysqli_query($conn, "SELECT * FROM subjects");
if (isset($_POST['save'])) {
    $roll = $_POST['student'];
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];
    $studentQuery = mysqli_query($conn, "SELECT id FROM students WHERE roll_no='$roll'");
    $studentData = mysqli_fetch_assoc($studentQuery);
    $student_id = $studentData['id'];
    mysqli_query($conn, "INSERT INTO results(student_id,subject_id,marks)
    VALUES('$student_id','$subject','$marks')");
    $message = "Saved successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="assets/style.css">
    <title>Add Result</title>
</head>
<body>
    <div class="container">
        <h2>Add Result</h2>
        <?php if ($message != "")
            echo "<p style='color:green;'>$message</p>"; ?>
        <form method="POST">
            <!-- Roll No instead of ID -->
            <select name="student" required>
                <option value="">Select Roll No</option>
                <?php while ($s = mysqli_fetch_assoc($students)) { ?>
                    <option value="<?php echo $s['roll_no']; ?>">
                        <?php echo $s['roll_no']; ?> - <?php echo $s['name']; ?>
                    </option>
                <?php } ?>
            </select>
            <!-- Subject dropdown -->
            <select name="subject" required>
                <option value="">Select Subject</option>
                <?php while ($sub = mysqli_fetch_assoc($subjects)) { ?>
                    <option value="<?php echo $sub['id']; ?>">
                        <?php echo $sub['subject_name']; ?>
                    </option>
                <?php } ?>
            </select>
            <input type="number" name="marks" placeholder="Marks" required>
            <button type="submit" name="save">Save</button>
        </form>
        <a href="dashboard.php">← Back</a>
    </div>
</body>
</html>