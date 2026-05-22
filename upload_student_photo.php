<?php
session_start();
require_once "_db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['photo'])) {
    $student_id = $_POST['student_id'];
    $file = $_FILES['photo'];

    $uploadDir = "uploads/students/";
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowed)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Invalid file type. Use JPG, PNG, or WEBP.'];
        header("Location: assign_class.php");
        exit;
    }

    $fileName = "student_" . $student_id . "_" . time() . "." . $ext;
    $target = $uploadDir . $fileName;

    if (move_uploaded_file($file['tmp_name'], $target)) {
        $stmt = $conn->prepare("UPDATE applications SET photo = ? WHERE id = ?");
        $stmt->bind_param("si", $fileName, $student_id);
        $stmt->execute();

        $_SESSION['message'] = ['type' => 'success', 'text' => 'Student photo uploaded successfully.'];
    } else {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Failed to upload photo.'];
    }

    header("Location: assign_student_class.php");
    exit;
}
?>
