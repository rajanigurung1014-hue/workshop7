<?php
session_start();
include 'db.php';

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$cookieName = 'theme_' . $_SESSION['student_id'];
$theme = isset($_COOKIE[$cookieName]) ? $_COOKIE[$cookieName] : "light";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?php echo ($theme == "dark") ? "black" : "white"; ?>;
            color: <?php echo ($theme == "dark") ? "white" : "black"; ?>;
            font-family: Arial, sans-serif;
        }
        a, button {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['full_name']; ?> (<?php echo $_SESSION['student_id']; ?>)</h1>
    <p>This is your student dashboard.</p>
    <a href="preference.php">Change Theme</a><br><br>
    <form method="POST">
        <button type="submit" name="logout">Logout</button>
    </form>
</body>
</html>
