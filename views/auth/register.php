<?php
session_start();

if (isset($_SESSION['role'])) {
    header("Location: ../../public/index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include_once("../../config/database.php");
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $conn->real_escape_string($_POST['role']);

    // Check if email already exists
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($check->num_rows > 0) {
        $error = "Email already registered.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);
        if ($stmt->execute()) {
            $success = "Registration successful. You can now login.";
        } else {
            $error = "Registration failed.";
        }
        $stmt->close();
    }
}

ob_start();
?>

<div class="login-card">
    <div class="login-title">Register</div>

    <?php if (!empty($error)): ?>
        <div class="login-error" style="color:#c92a2a; margin-bottom: 16px; text-align:center;"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="login-success" style="color:#1e4620; margin-bottom: 16px; text-align:center;"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <input class="input-field" type="text" name="name" placeholder="Full Name" required>
        </div>
        <div class="form-group">
            <input class="input-field" type="email" name="email" placeholder="Email" required>
        </div>
        <div class="form-group">
            <input class="input-field" type="password" name="password" placeholder="Password" required>
        </div>
        <div class="form-group">
            <select class="input-field" name="role" required>
                <option value="" disabled selected>Select role</option>
                <option value="student">Student</option>
                <option value="program_head">Program Head</option>
                <option value="dean">Dean</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <button class="login-btn" type="submit">Register</button>
    </form>

    <div class="login-links">
        <p><a href="login.php">Already have an account? Login</a></p>
    </div>
</div>

<?php
$content = ob_get_clean();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Faculty Evaluation System</title>
    <link rel="stylesheet" href="../../public/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <?php echo $content; ?>
    </div>
    <script src="../../public/js/script.js"></script>
</body>
</html>