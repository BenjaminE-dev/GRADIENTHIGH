<?php
@session_start();
require_once "_db.php";

// Calculate grade function
function calculateGrade($total) {
    if ($total >= 70) return 'A';
    if ($total >= 60) return 'B';
    if ($total >= 50) return 'C';
    if ($total >= 45) return 'D';
    if ($total >= 40) return 'E';
    return 'F';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $teacher_id = intval($_POST['teacher_id']);
    $class_id = intval($_POST['class_id']);
    $ca_scores = $_POST['ca'] ?? [];
    $exam_scores = $_POST['exam'] ?? [];

    // Validate input
    if (empty($student_id) || empty($teacher_id) || empty($class_id)) {
        die("<script>alert('Missing required fields!'); window.history.back();</script>");
    }

    if (empty($ca_scores) || empty($exam_scores)) {
        die("<script>alert('No scores provided!'); window.history.back();</script>");
    }

    // Fetch the active term
    $termQuery = $conn->query("SELECT term_name, session_year FROM school_terms WHERE status = 'active' LIMIT 1");
    if ($termQuery->num_rows === 0) {
        die("<script>alert('No active term found! Please contact admin to set active term.'); window.history.back();</script>");
    }

    $term = $termQuery->fetch_assoc();
    $term_name = $term['term_name'];
    $session_year = $term['session_year'];

    $success_count = 0;
    $error_count = 0;

    foreach ($ca_scores as $subject_id => $ca) {
        $exam = $exam_scores[$subject_id] ?? 0;

        // Validate scores
        $ca = floatval($ca);
        $exam = floatval($exam);

        if ($ca < 0 || $ca > 30 || $exam < 0 || $exam > 70) {
            $error_count++;
            continue;
        }

        $total = $ca + $exam;
        $grade = calculateGrade($total);

        // Check if result already exists for this student, subject, term and session
        $check = $conn->query("
            SELECT id, status FROM results
            WHERE student_id = '$student_id'
              AND subject_id = '$subject_id'
              AND term = '$term_name'
              AND session_year = '$session_year'
        ");

        if ($check->num_rows > 0) {
            $existing = $check->fetch_assoc();

            // If already approved, don't update
            if ($existing['status'] === 'approved') {
                continue; // Skip approved results
            }

            // Update existing pending/rejected record
            $sql = "
                UPDATE results
                SET ca_score = '$ca', 
                    exam_score = '$exam', 
                    total_score = '$total', 
                    grade = '$grade',
                    teacher_id = '$teacher_id',
                    status = 'pending',
                    updated_at = NOW()
                WHERE id = '{$existing['id']}'
            ";
        } else {
            // Insert new record with pending status
            $sql = "
                INSERT INTO results (student_id, teacher_id, subject_id, class_id, ca_score, exam_score, total_score, grade, term, session_year, status, created_at)
                VALUES ('$student_id', '$teacher_id', '$subject_id', '$class_id', '$ca', '$exam', '$total', '$grade', '$term_name', '$session_year', 'pending', NOW())
            ";
        }

        if ($conn->query($sql)) {
            $success_count++;
        } else {
            $error_count++;
        }
    }

    if ($error_count > 0) {
        echo "<script>alert('Results saved with $success_count subjects. $error_count subjects had errors.'); window.location='teacher_enter_result.php';</script>";
    } else {
        echo "<script>alert('All $success_count subject results saved successfully and sent for approval!'); window.location='teacher_enter_result.php';</script>";
    }
} else {
    header("Location: teacher_enter_result.php");
    exit;
}
?>