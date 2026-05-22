<?php
@session_start();
require_once "_db.php";

// Only admin can bulk approve
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_id = intval($_POST['class_id']);
    $term = $conn->real_escape_string($_POST['term']);
    $session_year = $conn->real_escape_string($_POST['session_year']);
    $action = $_POST['action']; // approve or reject

    // Validate action
    if (!in_array($action, ['approve', 'reject'])) {
        die("Invalid action");
    }

    // Get all pending results for this class, term and session
    $sql = "
        SELECT r.id 
        FROM results r
        WHERE r.class_id = '$class_id'
          AND r.term = '$term'
          AND r.session_year = '$session_year'
          AND r.status = 'pending'
    ";

    $results = $conn->query($sql);
    $updated_count = 0;

    while ($row = $results->fetch_assoc()) {
        $update_sql = "UPDATE results SET status = '$action', updated_at = NOW() WHERE id = '{$row['id']}'";
        if ($conn->query($update_sql)) {
            $updated_count++;
        }
    }

    $msg = "$updated_count results " . $action . "d successfully for the class";
    header("Location: admin-dashboard.php?tab=results&msg=" . urlencode($msg));
    exit;
} else {
    header("Location: admin-dashboard.php?tab=results");
    exit;
}
?>