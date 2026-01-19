<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $password   = $_POST['password'];

    $stmt = $conn->prepare("SELECT password_hash, full_name FROM students WHERE student_id=?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->bind_result($storedhash, $full_name);
    $stmt->fetch();
    $stmt->close();

    if ($storedhash && password_verify($password, $storedhash)) {
        $_SESSION['logged_in'] = true;
        $_SESSION['student_id'] = $student_id;
        $_SESSION['full_name']  = $full_name;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
?>

<h2>Login</h2>
<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST">
    Student ID: <input type="text" name="student_id" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>
<p>Don’t have an account? <a href="register.php">Register here</a></p>
