<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

include "../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $student_id = intval($_POST["student_id"]);
    $subject_id = intval($_POST["subject_id"]);

    $ca1 = floatval($_POST["ca1"]);
    $ca2 = floatval($_POST["ca2"]);
    $exam = floatval($_POST["exam"]);

    $total = $ca1 + $ca2 + $exam;

    if ($total >= 70) {
        $grade = "A";
        $remark = "Excellent";
    } elseif ($total >= 60) {
        $grade = "B";
        $remark = "Very Good";
    } elseif ($total >= 50) {
        $grade = "C";
        $remark = "Good";
    } elseif ($total >= 45) {
        $grade = "D";
        $remark = "Pass";
    } else {
        $grade = "F";
        $remark = "Fail";
    }

    $stmt = $conn->prepare(
        "INSERT INTO results
        (student_id,subject_id,ca1,ca2,exam,total,grade,remark)
        VALUES (?,?,?,?,?,?,?,?)"
    );

    $stmt->bind_param(
        "iiddddds",
        $student_id,
        $subject_id,
        $ca1,
        $ca2,
        $exam,
        $total,
        $grade,
        $remark
    );

    $stmt->execute();

    $message = "Result saved successfully.";
}

$students = $conn->query(
    "SELECT id,name,admission_no FROM students"
);

$subjects = $conn->query(
    "SELECT id,subject_name FROM subjects"
);

$results = $conn->query(
    "SELECT
        students.name,
        students.admission_no,
        subjects.subject_name,
        results.ca1,
        results.ca2,
        results.exam,
        results.total,
        results.grade,
        results.remark
     FROM results
     JOIN students ON students.id = results.student_id
     JOIN subjects ON subjects.id = results.subject_id
     ORDER BY results.id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Result Management</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="sidebar">

<h2>School Admin</h2>

<a href="dashboard.php">Dashboard</a>
<a href="students.php">Students</a>
<a href="subjects.php">Subjects</a>
<a href="results.php">Results</a>
<a href="../logout.php">Logout</a>

</div>

<div class="main">

<h1>Result Management</h1>

<?php if ($message): ?>

<div class="success">
<?= $message ?>
</div>

<?php endif; ?>

<div class="form-box">

<form method="POST">

<label>Student</label>

<select name="student_id" required>

<option value="">Select Student</option>

<?php while ($student = $students->fetch_assoc()): ?>

<option value="<?= $student["id"] ?>">

<?= htmlspecialchars(
    $student["admission_no"] . " - " . $student["name"]
) ?>

</option>

<?php endwhile; ?>

</select>

<label>Subject</label>

<select name="subject_id" required>

<option value="">Select Subject</option>

<?php while ($subject = $subjects->fetch_assoc()): ?>

<option value="<?= $subject["id"] ?>">

<?= htmlspecialchars($subject["subject_name"]) ?>

</option>

<?php endwhile; ?>

</select>

<input
    type="number"
    name="ca1"
    id="ca1"
    placeholder="CA 1"
    min="0"
    max="20"
    required
>

<input
    type="number"
    name="ca2"
    id="ca2"
    placeholder="CA 2"
    min="0"
    max="20"
    required
>

<input
    type="number"
    name="exam"
    id="exam"
    placeholder="Examination"
    min="0"
    max="60"
    required
>

<button type="submit">
Save Result
</button>

</form>

</div>

<table>

<tr>

<th>Student</th>
<th>Subject</th>
<th>CA1</th>
<th>CA2</th>
<th>Exam</th>
<th>Total</th>
<th>Grade</th>
<th>Remark</th>

</tr>

<?php while ($result = $results->fetch_assoc()): ?>

<tr>

<td>
<?= htmlspecialchars($result["name"]) ?>
</td>

<td>
<?= htmlspecialchars($result["subject_name"]) ?>
</td>

<td><?= $result["ca1"] ?></td>

<td><?= $result["ca2"] ?></td>

<td><?= $result["exam"] ?></td>

<td><strong><?= $result["total"] ?></strong></td>

<td><?= $result["grade"] ?></td>

<td><?= $result["remark"] ?></td>

</tr>

<?php endwhile; ?>

</table>

</div>

<script src="../assets/js/script.js"></script>

</body>
</html>