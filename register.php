<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Student Registration</title>
</head>
<body>
    <h2>Register Here</h2>
    <?php if (!empty($_GET['error'])): ?>
      <p style="color:red;"><strong><?php echo htmlspecialchars($_GET['error']); ?></strong></p>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        Full Name: <input type="text" name="fullname" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        Gender:
        <label><input type="radio" name="gender" value="Male" required> Male</label>
        <label><input type="radio" name="gender" value="Female"> Female</label>
        <br><br>
        City: <input type="text" name="city" required><br><br>
        Upload Photo: <input type="file" name="photo" accept="image/*" required><br><br>
        <input type="submit" name="submit" value="Register">
    </form>
</body>
</html>

<?php
// --------- HANDLE FORM SUBMISSION ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    // Read inputs safely
    $fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? md5($_POST['password']) : '';
    $gender   = isset($_POST['gender']) ? $_POST['gender'] : '';
    $city     = isset($_POST['city']) ? trim($_POST['city']) : '';

    // Validate gender
    if ($gender === '') {
        header("Location: register.php?error=" . urlencode("Please select gender."));
        exit;
    }

    // Validate photo
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        header("Location: register.php?error=" . urlencode("Photo upload failed."));
        exit;
    }

    // Ensure uploads folder exists
    $uploadDir = "uploads";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Build a safe unique filename
    $original = basename($_FILES['photo']['name']);
    $ext      = pathinfo($original, PATHINFO_EXTENSION);
    $base     = pathinfo($original, PATHINFO_FILENAME);
    $safeBase = preg_replace('/[^A-Za-z0-9_\-]/', '_', $base);
    $newName  = $safeBase . '_' . time() . ($ext ? "." . $ext : "");
    $destPath = $uploadDir . "/" . $newName;

    if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destPath)) {
        header("Location: register.php?error=" . urlencode("Photo upload failed while moving file."));
        exit;
    }

    // ✅ Check if email already exists
    $check = "SELECT * FROM students WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<p style='color:red;'>Email already registered! Please use another email or <a href='login.php'>Login here</a>.</p>";
    } else {
        // Insert into DB
        $sql = "INSERT INTO students (fullname, email, password, gender, city, photo) 
                VALUES ('$fullname', '$email', '$password', '$gender', '$city', '$destPath')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<p style='color:green;'>Registration successful! <a href='login.php'>Login here</a></p>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>
