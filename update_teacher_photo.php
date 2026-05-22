<?php
require_once "_db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teacher_id = $_POST['teacher_id'];
    $photo = $_FILES['new_photo'];
    $upload_dir = "uploads/teachers/";

    if ($photo['error'] === 0) {
        $photo_name = uniqid("teacher_", true) . "." . pathinfo($photo['name'], PATHINFO_EXTENSION);
        $photo_path = $upload_dir . $photo_name;

        move_uploaded_file($photo['tmp_name'], $photo_path);

        $conn->query("UPDATE teachers SET photo='$photo_name' WHERE id='$teacher_id'");
        echo "<script>alert('✅ Teacher photo updated successfully!'); window.location='assign_class.php';</script>";
    } else {
        echo "<script>alert('❌ Error uploading new photo.'); window.history.back();</script>";
    }
}
?>
