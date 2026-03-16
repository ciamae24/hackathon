<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../../public/index.php");
    exit;
}

include_once("../../config/database.php");
include_once("../../controllers/scoreController.php");

$result = $conn->query("SELECT * FROM faculty");

ob_start();
?>

<h1>Faculty List</h1>
<div class="search-bar">
    <input id="facultySearch" type="text" placeholder="Search teacher..." aria-label="Search teacher">
</div>
<ul id="facultyList">
    <?php while ($row = $result->fetch_assoc()):
        $faculty_id = $row['id'];
        $name = htmlspecialchars($row['name']);
    ?>
        <li><?php echo $name; ?> - <a href="reports.php?faculty_id=<?php echo $faculty_id; ?>">View Report</a></li>
    <?php endwhile; ?>
</ul>

<a href="dashboard.php">Back to Dashboard</a>

<?php
$content = ob_get_clean();

include_once("../layout.php");
?>