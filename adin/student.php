<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

include "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $admission = $_POST["admission_no"];
    $name = $_POST["name"];
    $gender = $_POST["gender"];
    $class = $_POST["class"];
    $parent = $_POST["parent_name"];
    $phone = $_POST["phone"];

    $stmt = $conn->prepare(
        "INSERT INTO students
        (admission_no,name,gender,class,parent_name,phone)
        VALUES (?,?,?,?,?,?)"
    );

    $stmt->bind_param(
        "ssssss",
        $admission,
        $name,
        $gender,
        $class,
        $parent,
        $phone
    );

    $stmt->execute();
}

$students = $conn->query(
    "SELECT * FROM students ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Students</title>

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

<h1>Student Management</h1>

<div class="form-box">

<form method="POST">

<input
    type="text"
    name="admission_no"
    placeholder="Admission Number"
    required
>

<input
    type="text"
    name="name"
    placeholder="Student Name"
    required
>

<select name="gender">

<option value="Male">Male</option>
<option value="Female">Female</option>

</select>

<input
    type="text"
    name="class"
    placeholder="Class"
    required
>

<input
    type="text"
    name="parent_name"
    placeholder="Parent Name"
>

<input
    type="text"
    name="phone"
    placeholder="Parent Phone"
>

<button type="submit">
Add Student
</button>

</form>

</div>

<table>

<tr>

<th>ID</th>
<th>Admission No</th>
<th>Name</th>
<th>Gender</th>
<th>Class</th>
<th>Parent</th>

</tr>

<?php while ($student = $students->fetch_assoc()): ?>

<tr>

<td><?= $student["id"] ?></td>

<td>
<?= htmlspecialchars($student["admission_no"]) ?>
</td>

<td>
<?= htmlspecialchars($student["name"]) ?>
</td>

<td>
<?= htmlspecialchars($student["gender"]) ?>
</td>

<td>
<?= htmlspecialchars($student["class"]) ?>
</td>

<td>
<?= htmlspecialchars($student["parent_name"]) ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>