<?php if (session_status() == PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Evaluation System</title>
    <link rel="stylesheet" href="../../public/style.css">
</head>
<body>
    <div class="sidebar">
        <h2>Menu</h2>
        <ul>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li><a href="../admin/dashboard.php">Dashboard</a></li>
                <li><a href="../admin/faculty_list.php">Faculty List</a></li>
                <li><a href="../admin/reports.php">Reports</a></li>
            <?php elseif ($_SESSION['role'] === 'student'): ?>
                <li><a href="../student/student_form.php">Student Evaluation</a></li>
            <?php elseif ($_SESSION['role'] === 'program_head'): ?>
                <li><a href="../program_head/program_head_form.php">Program Head Evaluation</a></li>
            <?php elseif ($_SESSION['role'] === 'dean'): ?>
                <li><a href="../dean/dean_form.php">Dean Evaluation</a></li>
            <?php endif; ?>
            <li><a href="../auth/logout.php">Logout</a></li>
        </ul>
    </div>
    <div class="main-content">
        <?php echo $content; ?>
    </div>
    <script src="../../public/js/script.js"></script>
</body>
</html>