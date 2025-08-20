<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = md5($_POST['password']); // for learning only

    // ✅ Check if admin
    if ($email === "manikandanpro31@gmail.com" && $_POST['password'] === "manikandan") {
        $_SESSION['role'] = "admin";
        $_SESSION['fullname'] = "Administrator";
        header("Location: admin_home.php");
        exit();
    }

    // ✅ Check if student exists
    $sql = "SELECT * FROM students WHERE email = '$email' AND password = '$password' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['role'] = "student";
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['email'] = $row['email'];
        header("Location: student_home.php");
        exit();
    } else {
        $error = "Invalid login credentials!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="POST">
        Email: <input type="email" name="email" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
</body>
</html>
