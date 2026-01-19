<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $theme = $_POST['theme'];
    setcookie('theme_' . $_SESSION['student_id'], $theme, time() + (86400 * 30), "/");
    header("Location: dashboard.php");
    exit();
}

$cookieName = 'theme_' . $_SESSION['student_id'];
$currentTheme = isset($_COOKIE[$cookieName]) ? $_COOKIE[$cookieName] : "light";
?>

<h2>Select Theme</h2>
<form method="POST">
    <label for="theme">Choose Theme:</label>
    <select name="theme" id="theme" required>
        <option value="light" <?php if($currentTheme=="light") echo "selected"; ?>>Light Mode</option>
        <option value="dark" <?php if($currentTheme=="dark") echo "selected"; ?>>Dark Mode</option>
    </select>
    <button type="submit">Save</button>
</form>
