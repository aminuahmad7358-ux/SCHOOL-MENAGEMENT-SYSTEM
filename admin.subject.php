<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

include "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $subject = trim($_POST["subject_name"]);

    if ($subject !== "") {

        $stmt = $conn->prepare(
            "INSERT INTO subjects (subject_name) VALUES (?)"
        );

        $stmt->bind_param("s", $subject);
        $stmt->execute();
    }
}

$subjects = $conn->query(
    "SELECT * FROM subjects ORDER BY subject_name"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Subjects</title>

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

<h1>Subjects</h1>

<form method="POST">

<input
    type="text"
    name="subject_name"
    placeholder="Subject Name"
    required
>

<button type="submit">
Add Subject
</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Subject</th>
</tr>

<?php while ($subject = $subjects->fetch_assoc()): ?>

<tr>

<td><?= $subject["id"] ?></td>

<td>
<?= htmlspecialchars($subject["subject_name"]) ?>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>