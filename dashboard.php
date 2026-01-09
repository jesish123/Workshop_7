<?php
session_start();

/* 1️⃣ Check login session */
if (!isset($_SESSION['logged_in'])) {
    /* 2️⃣ Redirect if not logged in */
    header("Location: login.php");
    exit();
}

/* 3️⃣ & 4️⃣ Check theme cookie */
$theme = $_COOKIE['theme'] ?? "light"; // default: light mode

/* 5️⃣ Apply CSS based on theme */
if ($theme === "dark") {
    $bgColor = "#000";
    $textColor = "#fff";
} else {
    $bgColor = "#fff";
    $textColor = "#000";
}
?>

<!DOCTYPE html>

<html>
<head>
    <title>Dashboard</title>
</head>
<body style="background-color: <?= $bgColor ?>; color: <?= $textColor ?>;">

<h2>Dashboard</h2>
<p>Welcome, Student ID: <?= $_SESSION['student_id']; ?></p>

<nav>
    <a href="dashboard.php">Dashboard</a> |
    <a href="preference.php">Change Theme</a> |
    <a href="logout.php">Logout</a>
</nav>

</body>
</html>
