<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

include "../config/database.php";

$students = $conn->query(
    "SELECT COUNT(*) AS total FROM students"
)->fetch_assoc()["total"];

$subjects = $conn->query(
    "SELECT COUNT(*) AS total FROM subjects"
)->fetch_assoc()["total"];

$results = $conn->query(
    "SELECT COUNT(*) AS total FROM results"
)->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html>

<head>

<title>Admin Dashboard</title>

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

    <h1>Dashboard</h1>

    <p>
        Welcome,
        <strong><?= htmlspecialchars($_SESSION["username"]) ?></strong>
    </p>

    <div class="cards">

        <div class="card">
            <h3>Students</h3>
            <strong><?= $students ?></strong>
        </div>

        <div class="card">
            <h3>Subjects</h3>
            <strong><?= $subjects ?></strong>
        </div>

        <div class="card">
            <h3>Results</h3>
            <strong><?= $results ?></strong>
        </div>

    </div>

</div>

</body>
</html>