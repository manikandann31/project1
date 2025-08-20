<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Home</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['fullname']; ?>!</h2>
    <p>You are logged in as <b>Admin</b>.</p>
    <a href="view_students.php">View All Students</a><br><br>
    <a href="logout.php">Logout</a>
</body>
</html>
