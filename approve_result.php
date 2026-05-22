<?php
@session_start();
require_once "_db.php";

// Only admin can approve
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result_id = intval($_POST['result_id']);
    $action = $_POST['action']; // approve, reject, or pending

    // Validate action
    if (!in_array($action, ['approve', 'reject', 'pending'])) {
        die("Invalid action");
    }

    // Update the result status
    $stmt = $conn->prepare("UPDATE results SET status = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param("si", $action, $result_id);

    if ($stmt->execute()) {
        // Redirect back to admin dashboard with success
        header("Location: admin-dashboard.php?tab=results&msg=" . urlencode("Result $action" . "d successfully"));
    } else {
        header("Location: admin-dashboard.php?tab=results&error=" . urlencode("Failed to update result"));
    }
    exit;
} else {
    header("Location: admin-dashboard.php?tab=results");
    exit;
}
?>