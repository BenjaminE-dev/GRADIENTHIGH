<?php
@session_start();
require_once "_db.php";

// Ensure teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$teacher_id = $_SESSION['teacher_id'];
$teacher = $conn->query("SELECT * FROM teachers WHERE id = '$teacher_id'")->fetch_assoc();

if (!isset($_GET['student_id'])) {
    die("Error: No student selected.");
}

$student_id = intval($_GET['student_id']);

// Fetch student info with class details
$studentQuery = $conn->query("
    SELECT a.*, c.id as class_id, c.class_name, c.category, sa.stream
    FROM applications a
    JOIN student_assignments sa ON sa.student_id = a.id
    JOIN classes c ON sa.class_id = c.id
    WHERE a.id = '$student_id'
    LIMIT 1
");

if ($studentQuery->num_rows === 0) {
    die("Error: Student not found.");
}

$student = $studentQuery->fetch_assoc();
$class_id = $student['class_id'];
$class_name = $student['class_name'];
$class_category = strtolower($student['category'] ?? '');
$photo = !empty($student['photo']) ? "uploads/students/{$student['photo']}" : "uploads/students/default.png";

// Determine if Primary or Nursery (can enter all subjects) vs JSS/SSS (only assigned subjects)
$isPrimaryOrNursery = (strpos($class_category, 'primary') !== false || 
                       strpos($class_category, 'nursery') !== false ||
                       strpos(strtolower($class_name), 'primary') !== false ||
                       strpos(strtolower($class_name), 'nursery') !== false ||
                       strpos(strtolower($class_name), 'pn') !== false ||
                       strpos(strtolower($class_name), 'ns') !== false ||
                       strpos(strtolower($class_name), 'ps') !== false);

$isJuniorOrSenior = (strpos(strtolower($class_name), 'jss') !== false || 
                     strpos(strtolower($class_name), 'sss') !== false ||
                     strpos(strtolower($class_name), 'ss1') !== false ||
                     strpos(strtolower($class_name), 'ss2') !== false ||
                     strpos(strtolower($class_name), 'ss3') !== false);

// Get subjects based on school level
if ($isJuniorOrSenior) {
    // JSS/SSS: Only teacher's assigned subjects for this class
    $subjectsQuery = $conn->query("
        SELECT s.id, s.subject_name, ta.id as assignment_id
        FROM teacher_assignments ta
        JOIN subjects s ON ta.subject_id = s.id
        WHERE ta.teacher_id = '$teacher_id'
          AND ta.class_id = '$class_id'
          " . ($student['stream'] ? "AND (ta.stream = '{$student['stream']}' OR ta.stream IS NULL OR ta.stream = '')" : "") . "
        ORDER BY s.subject_name ASC
    ");
} else {
    // Nursery/Primary: All subjects for this class
    $subjectsQuery = $conn->query("
        SELECT s.id, s.subject_name
        FROM class_subjects cs
        JOIN subjects s ON cs.subject_id = s.id
        WHERE cs.class_id = '$class_id'
        ORDER BY s.subject_name ASC
    ");
}

$subjects = $subjectsQuery->fetch_all(MYSQLI_ASSOC);

// Fetch existing results for this student (if any) for the current term
$termQuery = $conn->query("SELECT term_name, session_year FROM school_terms WHERE status = 'active' LIMIT 1");
$currentTerm = $termQuery->fetch_assoc();
$term_name = $currentTerm['term_name'] ?? 'First Term';
$session_year = $currentTerm['session_year'] ?? date('Y') . '/' . (date('Y') + 1);

$existingResults = [];
if ($currentTerm) {
    $existingQuery = $conn->query("
        SELECT subject_id, ca_score, exam_score, total_score, grade, status
        FROM results
        WHERE student_id = '$student_id'
          AND term = '$term_name'
          AND session_year = '$session_year'
    ");
    while ($row = $existingQuery->fetch_assoc()) {
        $existingResults[$row['subject_id']] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enter Result - <?= htmlspecialchars($student['full_name']) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f1f5f9; }
        .container { max-width: 1000px; margin: 30px auto; background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); overflow: hidden; }
        .header { display: flex; background: linear-gradient(135deg, #1e3a8a, #3b82f6); color: white; padding: 25px; align-items: center; }
        .student-photo { width: 120px; height: 120px; background: white; border-radius: 10px; overflow: hidden; margin-right: 25px; flex-shrink: 0; border: 4px solid rgba(255,255,255,0.3); }
        .student-photo img { width: 100%; height: 100%; object-fit: cover; }
        .student-details h2 { margin: 0; font-size: 1.8rem; }
        .student-details p { margin: 6px 0; font-size: 1rem; opacity: 0.95; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; margin-left: 10px; background: rgba(255,255,255,0.25); color: white; }
        .form-section { padding: 30px; }
        .form-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #e2e8f0; }
        .form-header h3 { color: #1e3a8a; font-size: 1.4rem; }
        .term-info { background: #dbeafe; color: #1e40af; padding: 8px 16px; border-radius: 8px; font-size: 0.9rem; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        th, td { padding: 15px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f1f5f9; color: #1e3a8a; font-weight: 600; font-size: 0.95rem; }
        .subject-name { font-weight: 500; color: #334155; }
        input[type="number"] { width: 100%; padding: 10px; border-radius: 6px; border: 2px solid #e2e8f0; font-size: 1rem; transition: all 0.3s; }
        input[type="number"]:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .score-display { font-weight: 600; text-align: center; }
        .grade-display { display: inline-block; padding: 6px 14px; border-radius: 20px; font-weight: 700; font-size: 0.85rem; text-align: center; min-width: 40px; }
        .grade-A { background: #d1fae5; color: #065f46; }
        .grade-B { background: #dbeafe; color: #1e40af; }
        .grade-C { background: #fef3c7; color: #92400e; }
        .grade-D { background: #fed7aa; color: #9a3412; }
        .grade-E { background: #fee2e2; color: #991b1b; }
        .grade-F { background: #fecaca; color: #7f1d1d; }
        .status-badge { display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; margin-left: 8px; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .btn-group { display: flex; gap: 15px; justify-content: flex-end; }
        .btn { padding: 12px 28px; border: none; border-radius: 8px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: #1e3a8a; color: white; }
        .btn-primary:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3); }
        .btn-secondary { background: #f1f5f9; color: #475569; border: 2px solid #e2e8f0; }
        .btn-secondary:hover { background: #e2e8f0; }
        .no-subjects { text-align: center; padding: 40px; color: #64748b; }
        .no-subjects-icon { font-size: 3rem; margin-bottom: 15px; }
        .info-box { background: #eff6ff; border-left: 4px solid #3b82f6; padding: 15px 20px; margin-bottom: 25px; border-radius: 0 8px 8px 0; }
        .info-box p { color: #1e40af; margin: 0; font-size: 0.95rem; }
        .teacher-info { background: #f0fdf4; border-left: 4px solid #22c55e; padding: 15px 20px; margin-bottom: 25px; border-radius: 0 8px 8px 0; }
        .teacher-info p { color: #166534; margin: 0; font-size: 0.95rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="student-photo">
            <img src="<?= htmlspecialchars($photo) ?>" alt="Student Photo">
        </div>
        <div class="student-details">
            <h2><?= htmlspecialchars($student['full_name']) ?></h2>
            <p><strong>Matric No:</strong> <?= htmlspecialchars($student['matric_number']) ?></p>
            <p><strong>Class:</strong> <?= htmlspecialchars($class_name) ?> 
                <?php if ($student['stream']): ?><span class="badge"><?= htmlspecialchars($student['stream']) ?></span><?php endif; ?>
            </p>
            <p><strong>Teacher:</strong> <?= htmlspecialchars($teacher['full_name']) ?></p>
        </div>
    </div>
    <div class="form-section">
        <div class="form-header">
            <h3>Enter Results</h3>
            <div class="term-info"><?= htmlspecialchars($term_name) ?> - <?= htmlspecialchars($session_year) ?></div>
        </div>
        <?php if ($isJuniorOrSenior): ?>
            <div class="info-box">
                <p>Note: As a JSS/SSS teacher, you can only enter results for subjects you are assigned to teach.</p>
            </div>
        <?php else: ?>
            <div class="teacher-info">
                <p>Note: As a Primary/Nursery teacher, you can enter results for all subjects in this class.</p>
            </div>
        <?php endif; ?>
        <?php if (count($subjects) > 0): ?>
            <form method="POST" action="save_result.php" id="resultForm">
                <input type="hidden" name="student_id" value="<?= $student_id ?>">
                <input type="hidden" name="teacher_id" value="<?= $teacher_id ?>">
                <input type="hidden" name="class_id" value="<?= $class_id ?>">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 40%;">Subject</th>
                            <th style="width: 18%;">CA Score (30)</th>
                            <th style="width: 18%;">Exam Score (70)</th>
                            <th style="width: 12%;">Total</th>
                            <th style="width: 12%;">Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $sub): 
                            $existing = $existingResults[$sub['id']] ?? null;
                            $ca = $existing['ca_score'] ?? '';
                            $exam = $existing['exam_score'] ?? '';
                            $total = $existing['total_score'] ?? '';
                            $grade = $existing['grade'] ?? '';
                            $status = $existing['status'] ?? '';
                        ?>
                            <tr>
                                <td class="subject-name">
                                    <?= htmlspecialchars($sub['subject_name']) ?>
                                    <?php if ($status): ?><span class="status-badge status-<?= $status ?>"><?= ucfirst($status) ?></span><?php endif; ?>
                                </td>
                                <td><input type="number" name="ca[<?= $sub['id'] ?>]" min="0" max="30" value="<?= $ca ?>" class="ca-input" data-subject="<?= $sub['id'] ?>" required></td>
                                <td><input type="number" name="exam[<?= $sub['id'] ?>]" min="0" max="70" value="<?= $exam ?>" class="exam-input" data-subject="<?= $sub['id'] ?>" required></td>
                                <td class="score-display" id="total-<?= $sub['id'] ?>"><?= $total ?: '-' ?></td>
                                <td><span class="grade-display grade-<?= $grade ?>" id="grade-<?= $sub['id'] ?>"><?= $grade ?: '-' ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="btn-group">
                    <a href="teacher_enter_result.php" class="btn btn-secondary">Back to Students</a>
                    <button type="submit" class="btn btn-primary">Save Results for Approval</button>
                </div>
            </form>
        <?php else: ?>
            <div class="no-subjects">
                <div class="no-subjects-icon">No Subjects</div>
                <h3>No Subjects Available</h3>
                <p><?php if ($isJuniorOrSenior): ?>You are not assigned to teach any subjects for this class. Please contact the admin.<?php else: ?>No subjects have been configured for this class. Please contact the admin.<?php endif; ?></p>
                <br><a href="teacher_enter_result.php" class="btn btn-secondary">Back to Students</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
    document.querySelectorAll('.ca-input, .exam-input').forEach(input => {
        input.addEventListener('input', function() {
            const subjectId = this.dataset.subject;
            const caInput = document.querySelector('.ca-input[data-subject="' + subjectId + '"]');
            const examInput = document.querySelector('.exam-input[data-subject="' + subjectId + '"]');
            const totalCell = document.getElementById('total-' + subjectId);
            const gradeSpan = document.getElementById('grade-' + subjectId);
            let ca = parseFloat(caInput.value) || 0;
            let exam = parseFloat(examInput.value) || 0;
            if (ca > 30) { caInput.value = 30; ca = 30; }
            if (exam > 70) { examInput.value = 70; exam = 70; }
            const total = ca + exam;
            totalCell.textContent = total;
            let grade = 'F';
            if (total >= 70) grade = 'A';
            else if (total >= 60) grade = 'B';
            else if (total >= 50) grade = 'C';
            else if (total >= 45) grade = 'D';
            else if (total >= 40) grade = 'E';
            gradeSpan.textContent = grade;
            gradeSpan.className = 'grade-display grade-' + grade;
        });
    });
    document.getElementById('resultForm').addEventListener('submit', function(e) {
        let valid = true;
        document.querySelectorAll('.ca-input, .exam-input').forEach(input => {
            if (input.value === '' || input.value < 0) { valid = false; input.style.borderColor = '#ef4444'; } 
            else { input.style.borderColor = '#e2e8f0'; }
        });
        if (!valid) { e.preventDefault(); alert('Please fill in all scores with valid values (0-30 for CA, 0-70 for Exam).'); }
    });
</script>
</body>
</html>