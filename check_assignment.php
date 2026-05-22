<?php
require_once "_db.php";

if (isset($_GET['class_id']) && isset($_GET['subject_id'])) {
    $class_id = intval($_GET['class_id']);
    $subject_id = intval($_GET['subject_id']);

    $query = $conn->query("
        SELECT ta.id, t.full_name 
        FROM teacher_assignments ta
        JOIN teachers t ON ta.teacher_id = t.id
        WHERE ta.class_id = '$class_id' 
        AND ta.subject_id = '$subject_id'
    ");

    if ($query->num_rows > 0) {
        $row = $query->fetch_assoc();
        echo json_encode([
            "assigned" => true,
            "teacher" => $row['full_name']
        ]);
    } else {
        echo json_encode(["assigned" => false]);
    }
    exit;
}
?>
