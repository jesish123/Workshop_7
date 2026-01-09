<?php
include "db.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST["student_id"];
    $password = $_POST["password"];

    // 7️⃣ Check if student exists
    $stmt = $conn->prepare(
        "SELECT password FROM student WHERE student_id = ?"
    );
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($storedhash);
        $stmt->fetch();

        // 8️⃣ Verify password
        if (password_verify($password, $storedhash)) {

            // 9️⃣ Start session
            $_SESSION["logged_in"] = true;
            $_SESSION["student_id"] = $student_id;

            // 11️⃣ Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "Student ID not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
<h2>Student Login</h2>

<form method="POST">
    Student ID: <input type="text" name="student_id" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>

</body>
</html>
