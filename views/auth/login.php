<?php
session_start();

if (isset($_SESSION['role'])) {
    header("Location: ../../public/index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include_once("../../config/database.php");
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];
            header("Location: ../../public/index.php");
            exit;
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}

ob_start();
?>

<div class="login-card">
    <div class="login-title">Login</div>

    <?php if (!empty($error)): ?>
        <div class="login-error" style="color:#c92a2a; margin-bottom: 16px; text-align:center;"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <input class="input-field" type="email" name="email" placeholder="Email" required>
        </div>
        <div class="form-group">
            <input class="input-field" type="password" name="password" placeholder="Password" required>
        </div>

        <div class="form-group checkbox-group">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Remember me</label>
        </div>

        <button class="login-btn" type="submit">Log In</button>
    </form>

    <div class="login-links">
        <p><a href="register.php">Not a member? Sign up now</a></p>
    </div>
</div>

<?php
$content = ob_get_clean();

// For login, no sidebar
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Faculty Evaluation System</title>
    <link rel="stylesheet" href="../../public/style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <?php echo $content; ?>
    </div>
    <script src="../../public/js/script.js"></script>
</body>
</html>