<?php session_start();
if ($_SESSION['role'] !== 'student') {
    header("Location: ../../public/index.php");
    exit;
}

ob_start();
?>

<h2>Student Evaluation Form</h2>
<div class="progress-wrapper">
    <div class="progress-label">Completion: <span id="progressPercent">0%</span></div>
    <div class="progress-bar"><div class="progress-fill" id="progressFill"></div></div>
</div>
<form id="evaluationForm" data-autosave-id="student-eval" method="POST" action="../../controllers/evaluationController.php">
    <div class="form-group">
        <input class="input-field" type="text" inputmode="numeric" maxlength="12" name="faculty_id" placeholder="Faculty ID (0000-00-00000)" data-format="faculty-id" required>
        <div class="field-error"></div>
    </div>
    <div class="form-group">
        <input class="input-field" type="number" name="score1" min="1" max="5" placeholder="Teaching Clarity (1-5)" required>
    </div>  
    <div class="form-group">
        <input class="input-field" type="number" name="score2" min="1" max="5" placeholder="Engagement (1-5)" required>
    </div>
    <div class="form-group">
        <input class="input-field" type="number" name="score3" min="1" max="5" placeholder="Fairness (1-5)" required>
    </div>
    <div class="form-group">
        <textarea class="comment-box" name="comments" placeholder="Leave feedback or comments (autosaved)"></textarea>
    </div>
    <button class="login-btn" type="submit">Submit Evaluation</button>
</form>


<?php
$content = ob_get_clean();
include_once("../layout.php");
?>