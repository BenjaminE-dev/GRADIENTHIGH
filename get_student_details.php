<?php
require_once "_db.php";

header('Content-Type: application/json');

if (!isset($_GET['matric']) || empty($_GET['matric'])) {
    echo json_encode(['error' => 'Matric number not provided']);
    exit;
}

$matric = $conn->real_escape_string($_GET['matric']);

$sql = "SELECT full_name, email, phone_no, DOB, gender, desired_class, photo, matric_number
        FROM applications
        WHERE matric_number = '$matric' AND applicant_type = 'student' LIMIT 1";

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $data = $result->fetch_assoc();

    // Use placeholder photo if empty
    $data['photo'] = !empty($data['photo']) ? $data['photo'] : 'placeholder.jpg';

    echo json_encode($data);
} else {
    echo json_encode(['error' => 'No student found with that matric number']);
}

 



























?>
