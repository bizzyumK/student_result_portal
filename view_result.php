<?php
include 'db.php';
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
</head>
<body>
    <div class="container">
        <h2>Search Student Result</h2>
        <form method="GET">
            <input type="text" name="roll" placeholder="Enter Roll Number">
            <button type="submit">Search</button>
        </form>
        <?php
        if (isset($_GET['roll'])) {
            $roll = $_GET['roll'];
            $q = mysqli_query(
                $conn,
                "
SELECT students.name, students.roll_no, subjects.subject_name, results.marks
FROM results
JOIN students ON results.student_id = students.id
JOIN subjects ON results.subject_id = subjects.id
WHERE students.roll_no='$roll'
"
            );
            $total = 0;
            $count = 0;
            echo "<table border='1' cellpadding='10'>";
            echo "<tr><th>Name</th><th>Roll</th><th>Subject</th><th>Marks</th></tr>";
            while ($row = mysqli_fetch_assoc($q)) {
                echo "<tr>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['roll_no'] . "</td>";
                echo "<td>" . $row['subject_name'] . "</td>";
                echo "<td>" . $row['marks'] . "</td>";
                echo "</tr>";
                $total += $row['marks'];
                $count++;
            }
            echo "</table>";
            if ($count > 0) {
                $percent = $total / $count;
                if ($percent >= 80) {
                    $grade = "A";
                } elseif ($percent >= 60) {
                    $grade = "B";
                } elseif ($percent >= 40) {
                    $grade = "C";
                } else {
                    $grade = "Fail";
                }
                echo "<h3>Percentage: $percent%</h3>";
                echo "<h3>Grade: $grade</h3>";
            }
        }
        ?>
        <a href="dashboard.php">Back</a>
    </div>
</body>
</html>