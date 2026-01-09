<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST["student_id"];
    $name = $_POST["name"];
    $password = $_POST["password"];

    // 3️⃣ Password hashing
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // 4️⃣ Prepared statement (INSERT)
    $stmt = $conn->prepare(
        "INSERT INTO student (student_id, name, password) VALUES (?, ?, ?)"
    );
    $stmt->bind_param("sss", $student_id, $name, $hashed_password);

    if ($stmt->execute()) {
        // 5️⃣ Redirect to login page
        header("Location: login.php");
        exit();
    } else {
        echo "Registration failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>
<h2>Student Registration</h2>

<form method="POST">
    Student ID: <input type="text" name="student_id" required><br><br>
    Name: <input type="text" name="name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Register</button>
</form>

</body>
</html>
