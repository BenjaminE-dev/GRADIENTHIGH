<?php
include "db.php";

$student_id = $_SESSION['student_id']; // assuming login session
$term = $_GET['term'] ?? '';
$session = $_GET['session'] ?? '';

$sql = "SELECT r.*, s.name AS subject_name, t.name AS teacher_name, c.name AS class_name 
        FROM results r
        JOIN subjects s ON r.subject_id = s.id
        JOIN teachers t ON r.teacher_id = t.id
        JOIN classes c ON r.class_id = c.id
        WHERE r.student_id=? AND r.status='approved'";

if ($term) {
    $sql .= " AND r.term=?";
}
if ($session) {
    $sql .= " AND r.session=?";
}

$stmt = $conn->prepare($sql);

if ($term && $session) {
    $stmt->bind_param("iss", $student_id, $term, $session);
} elseif ($term) {
    $stmt->bind_param("is", $student_id, $term);
} elseif ($session) {
    $stmt->bind_param("is", $student_id, $session);
} else {
    $stmt->bind_param("i", $student_id);
}

$stmt->execute();
$result = $stmt->get_result();
?>

