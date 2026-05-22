<?php
include "db.php"; // your DB connection

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id   = $_POST['student_id']; 
    $teacher_id   = $_POST['teacher_id']; 
    $subject_id   = $_POST['subject_id']; 
    $class_id     = $_POST['class_id']; 
    $term         = $_POST['term']; 
    $session      = $_POST['session']; 
    $test_score   = $_POST['test_score']; 
    $exam_score   = $_POST['exam_score']; 
    $total_score  = $test_score + $exam_score;

    // grade logic
    if ($total_score >= 70) $grade = "A";
    elseif ($total_score >= 60) $grade = "B";
    elseif ($total_score >= 50) $grade = "C";
    elseif ($total_score >= 45) $grade = "D";
    elseif ($total_score >= 40) $grade = "E";
    else $grade = "F";

    // Prepare insert
    $stmt = $conn->prepare("INSERT INTO results 
        (student_id, teacher_id, subject_id, class_id, term, session, test_score, exam_score, total_score, grade, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");

    $stmt->bind_param("siiissiiis", 
        $student_id, $teacher_id, $subject_id, $class_id, $term, $session, $test_score, $exam_score, $total_score, $grade
    );

    if ($stmt->execute()) {
        echo "✅ Result submitted for approval!";
    } else {
        echo "❌ Error: " . $stmt->error;
    }
}
?>

 