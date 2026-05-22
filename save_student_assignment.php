<?php
session_start();
require_once "_db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matric_number = $_POST['matric_number'] ?? null;
    $stream = $_POST['stream'] ?? '';

    if (empty($matric_number)) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Matric number is missing.'];
        header("Location: assign_student_class.php");
        exit;
    }

    // ✅ Get student info
    $studentQuery = $conn->prepare("SELECT id, desired_class FROM applications WHERE matric_number = ? LIMIT 1");
    $studentQuery->bind_param("s", $matric_number);
    $studentQuery->execute();
    $studentResult = $studentQuery->get_result();

    if ($studentResult->num_rows === 0) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Student not found in applications table.'];
        header("Location: assign_student_class.php");
        exit;
    }

    $student = $studentResult->fetch_assoc();
    $student_id = $student['id'];
    $desired_class = strtoupper(trim($student['desired_class'])); // normalize text like "SSS1"

    // ✅ Normalize class names to match database patterns
    $class_name_search = "";
    if (preg_match('/^SSS(\d)$/', $desired_class, $m)) {
        // Example: SSS1 → Senior Secondary 1
        $num = $m[1];
        if (!empty($stream)) {
            // If stream provided, match specific one (Science, Art, etc.)
            $class_name_search = "Senior Secondary $num ($stream)";
        } else {
            $class_name_search = "Senior Secondary $num%"; // use wildcard to match any stream
        }
    } elseif (preg_match('/^JSS(\d)$/', $desired_class, $m)) {
        // Example: JSS1 → Junior Secondary 1
        $num = $m[1];
        $class_name_search = "Junior Secondary $num";
    } elseif (preg_match('/^PR(\d)$/', $desired_class, $m)) {
        // Example: PR1 → Primary 1
        $num = $m[1];
        $class_name_search = "Primary $num";
    } elseif (preg_match('/^N(\d)$/', $desired_class, $m)) {
        // Example: N1 → Nursery 1
        $num = $m[1];
        $class_name_search = "Nursery $num";
    } elseif ($desired_class === 'PN') {
        $class_name_search = "Pre-Nursery";
    } else {
        $class_name_search = $desired_class;
    }

    // ✅ Use wildcard search for flexibility
    $classQuery = $conn->prepare("SELECT id FROM classes WHERE class_name LIKE ? LIMIT 1");
    $searchTerm = "%{$class_name_search}%";
    $classQuery->bind_param("s", $searchTerm);
    $classQuery->execute();
    $classResult = $classQuery->get_result();

    if ($classResult->num_rows === 0) {
        $_SESSION['message'] = ['type' => 'error', 'text' => "No matching class found for '$desired_class'."];
        header("Location: assign_student_class.php");
        exit;
    }

    $class_id = $classResult->fetch_assoc()['id'];

    // ✅ Prevent duplicate
    $check = $conn->prepare("SELECT id FROM student_assignments WHERE student_id = ? LIMIT 1");
    $check->bind_param("s", $student_id);
    $check->execute();
    $exists = $check->get_result();

    if ($exists->num_rows > 0) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'This student is already assigned to a class.'];
        header("Location: assign_student_class.php");
        exit;
    }

    // ✅ Save assignment
    $stmt = $conn->prepare("INSERT INTO student_assignments (student_id, class_id, stream) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $student_id, $class_id, $stream);

    if ($stmt->execute()) {
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Student assigned successfully!'];
    } else {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Error saving assignment.'];
    }

    header("Location: assign_student_class.php");
    exit;
}
?>
