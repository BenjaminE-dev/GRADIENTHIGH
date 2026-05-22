<?php
session_start();
require_once "_db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teacher_id = $_POST['teacher_id'];
    $class_id   = $_POST['class_id'];
    $subject_id = $_POST['subject_id'];
    $stream     = isset($_POST['stream']) ? $_POST['stream'] : '';

    // ✅ Check for duplicates
    $check = $conn->prepare("
        SELECT id FROM teacher_assignments 
        WHERE teacher_id = ? AND class_id = ? AND subject_id = ? AND stream = ?
    ");
    $check->bind_param("iiis", $teacher_id, $class_id, $subject_id, $stream);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        $_SESSION['message'] = [
            'type' => 'error',
            'text' => 'This teacher is already assigned to this class and subject.'
        ];
        header("Location: assign_class.php");
        exit;
    }

    // ✅ Insert new assignment
    $stmt = $conn->prepare("
        INSERT INTO teacher_assignments (teacher_id, class_id, subject_id, stream)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("iiis", $teacher_id, $class_id, $subject_id, $stream);

    if ($stmt->execute()) {
        $_SESSION['message'] = [
            'type' => 'success',
            'text' => 'Assignment added successfully!'
        ];
    } else {
        $_SESSION['message'] = [
            'type' => 'error',
            'text' => 'Error: Could not assign teacher. Please try again.'
        ];
    }

    header("Location: assign_class.php");
    exit;
}
?>
