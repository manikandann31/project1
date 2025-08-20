<?php
session_start();
include("db.php");

// ✅ Allow only admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {
    header("Location: login.php");
    exit();
}

$sql = "SELECT fullname, email, gender, city, photo FROM students";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
        }
        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Registered Students</h2>
    <table>
        <tr>
            <th>Full Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>City</th>
            <th>Photo</th>
        </tr>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                        <td>{$row['fullname']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['gender']}</td>
                        <td>{$row['city']}</td>
                        <td><img src='{$row['photo']}' alt='photo'></td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No students found</td></tr>";
        }
        ?>
    </table>
    <div style="text-align:center;">
        <a href="admin_home.php">Back to Admin Home</a> | 
        <a href="logout.php">Logout</a>
    </div>
</body>
</html>
