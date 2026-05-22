<?php
require_once "_db.php";

if (isset($_POST['category'])) {
    $category = $_POST['category'];

    // Prepare query to fetch subjects under that category
    $stmt = $conn->prepare("SELECT id, subject_name FROM subjects WHERE category = ?");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();

    $output = '<option value="">-- Select Subject --</option>';
    while ($row = $result->fetch_assoc()) {
        $output .= "<option value='{$row['id']}'>{$row['subject_name']}</option>";
    }

    echo $output;
}




?>

