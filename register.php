<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $full_name  = $_POST['full_name'];
    $password   = $_POST['password'];

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO students (student_id, full_name, password_hash) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $student_id, $full_name, $hash);
    $stmt->execute();
    $stmt->close();

    $_SESSION['logged_in'] = true;
    $_SESSION['student_id'] = $student_id;
    $_SESSION['full_name']  = $full_name;

    header("Location: dashboard.php");
    exit();
}
?>

<h2>Register</h2>
<form method="POST">
    Student ID: <input type="text" name="student_id" required><br>
    Full Name: <input type="text" name="full_name" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Register</button>
</form>
<p>Already registered? <a href="login.php">Login here</a></p>
