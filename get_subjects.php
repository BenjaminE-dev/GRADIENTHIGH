<?php
require_once "_db.php";

if (isset($_GET['class_id'])) {
    $class_id = intval($_GET['class_id']);

    // ✅ Get subjects related to this class
    $subjects = $conn->query("
        SELECT id, subject_name 
        FROM subjects 
        WHERE class_id = '$class_id'
        ORDER BY subject_name ASC
    ");

    $data = [];
    while ($row = $subjects->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
}
?>
