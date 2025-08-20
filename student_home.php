<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "student") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Home</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['fullname']; ?>!</h2>
    <p>You are logged in as a <b>Student</b>.</p>
    <a href="logout.php">Logout</a>
</body>
</html>
