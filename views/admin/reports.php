<?php
session_start();
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../../public/index.php");
    exit;
}

include_once("../../config/database.php");
include_once("../../controllers/scoreController.php");

if (!isset($_GET['faculty_id'])) {
    ob_start();
    echo "Faculty ID missing.";
    $content = ob_get_clean();
    include_once("../layout.php");
    exit;
}

$faculty_id = intval($_GET['faculty_id']);
$faculty_result = $conn->query("SELECT * FROM faculty WHERE id = $faculty_id");
if ($faculty_result->num_rows === 0) {
    ob_start();
    echo "Faculty not found.";
    $content = ob_get_clean();
    include_once("../layout.php");
    exit;
}

$faculty = $faculty_result->fetch_assoc();

function get_avg_score_by_role($conn, $faculty_id, $role) {
    $stmt = $conn->prepare("SELECT AVG(avg_score) as avg_score FROM evaluations WHERE faculty_id = ? AND rater_role = ?");
    $stmt->bind_param("is", $faculty_id, $role);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return round($result['avg_score'] ?? 0, 2);
}

$student_avg = get_avg_score_by_role($conn, $faculty_id, 'student');
$ph_avg = get_avg_score_by_role($conn, $faculty_id, 'program_head');
$dean_avg = get_avg_score_by_role($conn, $faculty_id, 'dean');
$final_score = calculate_final_score($conn, $faculty_id);

ob_start();
?>

<h1>Report for <?php echo htmlspecialchars($faculty['name']); ?></h1>
<ul>
    <li>Student Average Score: <?php echo $student_avg; ?></li>
    <li>Program Head Average Score: <?php echo $ph_avg; ?></li>
    <li>Dean Average Score: <?php echo $dean_avg; ?></li>
    <li><strong>Final Weighted Score: <?php echo $final_score; ?></strong></li>
</ul>

<a href="faculty_list.php">Back to Faculty List</a>

<?php
$content = ob_get_clean();
include_once("../layout.php");
?>