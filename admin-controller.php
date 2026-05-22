<?php
@session_start();
require_once "_db.php";

/**
 * ✅ Generate Student Matric Number
 * Format: YEAR/CLASSCODE/0001+
 */
function generateMatricNumber($desired_class, $id) {
    $year = date("Y");

    // Map classes to codes
    $map = [
        'pre-nursery' => 'PN',
        'nursery'     => 'NS',
        'primary'     => 'PS',
        'jss1'        => 'JS1',
        'jss2'        => 'JS2',
        'jss3'        => 'JS3',
        'sss1-science' => 'SC',
        'sss1-technology' => 'TE',
        'sss1-business' => 'BU',
        'sss1-art' => 'AT'
    ];

    $code = isset($map[strtolower($desired_class)]) ? $map[strtolower($desired_class)] : "XX";

    // Pad student ID to 4 digits
    $num = str_pad($id, 4, "0", STR_PAD_LEFT);

    return "$year/$code/$num";
}

/**
 * ✅ Generate Teacher Code
 * Format: TCH/YEAR/0001+
 */
function generateTeacherCode($id) {
    $year = date("Y");
    $num = str_pad($id, 4, "0", STR_PAD_LEFT);
    return "TCH/$year/$num";
}

/**
 * ✅ APPROVE STUDENT APPLICATION
 */
if (isset($_POST['approve_student'])) {
    $app_id = intval($_POST['app_id']);

    // Get application
    $app = $conn->query("SELECT * FROM applications WHERE id=$app_id")->fetch_assoc();

    if ($app) {
        // Generate matric number
        $matric = generateMatricNumber($app['desired_class'], $app['id']);
        $hashed = password_hash("123456", PASSWORD_BCRYPT); // default password

        // Insert into students
        $sql = "INSERT INTO students (matric_number, full_name, gender, dob, class_level, admission_year, password) 
                VALUES ('$matric', '{$app['full_name']}', '{$app['gender']}', '{$app['dob']}', 
                        '{$app['desired_class']}', YEAR(CURDATE()), '$hashed')";
        if ($conn->query($sql)) {
            // Update application
            $conn->query("UPDATE applications SET status='approved', matric_number='$matric', reviewed_by={$_SESSION['user']['id']}, reviewed_at=NOW() WHERE id=$app_id");
            $_SESSION['msg'] = "Student {$app['full_name']} approved with Matric: $matric";
        } else {
            $_SESSION['error'] = "Error approving student: " . $conn->error;
        }
    }

    header("Location: admin-dashboard.php");
    exit;
}

/**
 * ✅ APPROVE TEACHER APPLICATION
 */
if (isset($_POST['approve_teacher'])) {
    $app_id = intval($_POST['app_id']);

    $app = $conn->query("SELECT * FROM applications WHERE id=$app_id")->fetch_assoc();

    if ($app) {
        $teacher_code = generateTeacherCode($app['id']);
        $hashed = password_hash("123456", PASSWORD_BCRYPT);

        $sql = "INSERT INTO teachers (teacher_code, full_name, email, phone, specialization, status, password) 
                VALUES ('$teacher_code', '{$app['full_name']}', '{$app['email']}', '{$app['phone']}', '{$app['specialization']}', 'active', '$hashed')";
        if ($conn->query($sql)) {
            $conn->query("UPDATE applications SET status='approved', teacher_code='$teacher_code', reviewed_by={$_SESSION['user']['id']}, reviewed_at=NOW() WHERE id=$app_id");
            $_SESSION['msg'] = "Teacher {$app['full_name']} approved with Code: $teacher_code";
        } else {
            $_SESSION['error'] = "Error approving teacher: " . $conn->error;
        }
    }

    header("Location: admin-dashboard.php");
    exit;
}

/**
 * ❌ REJECT APPLICATION
 */
if (isset($_POST['reject_application'])) {
    $app_id = intval($_POST['app_id']);
    $conn->query("UPDATE applications SET status='rejected', reviewed_by={$_SESSION['user']['id']}, reviewed_at=NOW() WHERE id=$app_id");
    $_SESSION['msg'] = "Application rejected.";
    header("Location: admin-dashboard.php");
    exit;
}

/**
 * 📊 APPROVE / REJECT RESULTS
 */
if (isset($_POST['approve_result'])) {
    $id = intval($_POST['result_id']);
    $conn->query("UPDATE results SET status='approved' WHERE id=$id");
    $_SESSION['msg'] = "Result approved.";
    header("Location: admin-dashboard.php#results");
    exit;
}

if (isset($_POST['reject_result'])) {
    $id = intval($_POST['result_id']);
    $conn->query("UPDATE results SET status='rejected' WHERE id=$id");
    $_SESSION['msg'] = "Result rejected.";
    header("Location: admin-dashboard.php#results");
    exit;
}

/**
 * 📅 ADD EVENT
 */
if (isset($_POST['add_event'])) {
    $title = clean($_POST['title']);
    $event_date  = clean($_POST['date']);
    $description  = clean($_POST['description']);
    $target = clean($_POST['target']);

    $sql = "INSERT INTO events (title, description, target, event_date, created_by) 
            VALUES ('$title', '$desc', '$target', '$event_date', {$_SESSION['user']['id']})";
    
    if ($conn->query($sql)) {
        $_SESSION['msg'] = "Event added successfully.";
    } else {
        $_SESSION['error'] = "Error adding event: " . $conn->error;
    }

    header("Location: admin-dashboard.php#events");
    exit;
}

/**
 * ❌ DELETE EVENT
 */
if (isset($_POST['delete_event'])) {
    $id = intval($_POST['event_id']);
    $conn->query("DELETE FROM events WHERE id=$id");
    $_SESSION['msg'] = "Event deleted.";
    header("Location: admin-dashboard.php#events");
    exit;
}

/**
 * EVENT APPLICATION
 */
if (isset($_POST['event_apply'])) {
    $title          = clean($_POST['title']);
    $description    = clean($_POST['description']);
    $target         = clean($_POST['target']);
    $event_date     = clean($_POST['event_date']);      

    $sql = "INSERT INTO events 
            (title, description, target, event_date, status, created_at)
            VALUES ('$title', '$description', '$target', '$event_date', 'pending', NOW())";

    if ($conn->query($sql)) {
        $_SESSION['msg'] = "Application submitted successfully. Please check status later.";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }

    header("Location: event.php");
    exit;
}

        // ======= APPROVE EVENT =======
if (isset($_GET['aproved_event'])) {
    $id = (int)$_GET['aproved_event'];

    // Get teacher application
    $app = $conn->query("SELECT * FROM event WHERE id=$id")->fetch_assoc();
    if ($app) {
        $year = date("Y"); 

        // Insert into teachers table
        $stmt = $conn->prepare("INSERT INTO events 
            (title, description, target, event_date, created_by,created_at) 
            VALUES (?,?,?,?,?,?)");
        $empty = ""; // no assigned classes yet
        $stmt->bind_param("ssssss", $app['title'], $app['description'], $app['target'], $app['event_date'],);
        $stmt->execute();

    }
    header("Location: admin-dashboard.php");
    exit;
}
        // ======= FETCH PENDING RESULTS =======

// Fetch pending results
$results = $conn->query("
    SELECT r.id, s.name AS student_name, s.matric_no, sub.subject_name, 
           r.total_score, r.grade, t.name AS teacher_name 
    FROM results r
    JOIN students s ON r.student_id = s.id
    JOIN teachers t ON r.teacher_id = t.id
    JOIN subjects sub ON r.subject_id = sub.id
    WHERE r.status = 'pending'
");



// Handle approve/reject
// $result_id = $_POST['result_id'];
// $action    = $_POST['action'];

// if ($action === "approve") {
//     $status = "approved";
// } else {
//     $status = "rejected";
// }

// $stmt = $conn->prepare("UPDATE results SET status = ? WHERE id = ?");
// $stmt->bind_param("si", $status, $result_id);

// if ($stmt->execute()) {
//     echo "Result has been " . $status . ".";
// } else {
//     echo "Error: " . $stmt->error;
// }


// ======= APPROVE RESULT VIA AJAX =======

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST["id"]);

    $stmt = $conn->prepare("UPDATE results SET status='approved' WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Result approved successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}

