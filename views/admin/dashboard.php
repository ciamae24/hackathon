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
echo "<h1>Admin Dashboard - Faculty Scores</h1>";

while ($row = $result->fetch_assoc()) {
    $faculty_id = $row['id'];
    $final_score = calculate_final_score($conn, $faculty_id);
    echo "<h3>" . htmlspecialchars($row['name']) . "</h3>";
    echo "Final Weighted Score: " . $final_score . "<br><hr>";
}
$content = ob_get_clean();

include_once("../layout.php");
?>