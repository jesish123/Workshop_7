<?php
session_start();

/* Protect page */
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

/* Handle form submission */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $theme = $_POST["theme"];

    /* Set cookie for 30 days */
    setcookie("theme", $theme, time() + (86400 * 30), "/");

    /* Apply immediately */
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Theme Preference</title>
</head>
<body>

<h2>Select Theme</h2>

<form method="POST">
    <label>
        <input type="radio" name="theme" value="light" checked>
        Light Mode
    </label><br><br>

    <label>
        <input type="radio" name="theme" value="dark">
        Dark Mode
    </label><br><br>

    <button type="submit">Save Preference</button>
</form>

</body>
</html>
