<?php
// require "_db.php"; 
// connect to your database

// Change these values if you want a different first admin
// $username = "admin";
// $password = "admin123";  
// will be hashed
// $full_name = "Super Admin";

// $hashed = password_hash($password, PASSWORD_BCRYPT);

// Insert admin only if it doesn't exist
// $sql = "INSERT INTO admins (username, password, full_name) 
        // VALUES ('$username', '$hashed', '$full_name')";

// if ($conn->query($sql)) {
    // echo "✅ Admin created successfully!<br>";
    // echo "Username: $username<br>";
    // echo "Password: $password<br>";
// } else {
    // echo "⚠️ Error: " . $conn->error;
// }

@session_start();
require_once "_db.php";

// ✅ Get applications
$studentApplications = $conn->query("SELECT * FROM applications WHERE applicant_type='student' AND status='pending'");
$teacherApplications = $conn->query("SELECT * FROM applications WHERE applicant_type='teacher' AND status='pending'");

// ✅ Get events
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");

// ✅ Get students
$students = $conn->query("SELECT * FROM students ORDER BY full_name ASC");

// ✅ Get results (pending only for review)
/$results = $conn->query("SELECT r.*, s.full_name as student, t.full_name as teacher, sub.subject_name 
                        --  FROM results r
                        --  JOIN students s ON r.student_id=s.id
                        --  JOIN teachers t ON r.teacher_id=t.id
                        --  JOIN subjects sub ON r.subject_id=sub.id
                         WHERE r.status='pending'");

// ✅ Get teachers
// $teachers = $conn->query("SELECT * FROM teachers ORDER BY full_name ASC");

?>
<?php
// session_start();
// if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    // header("Location: login.php");
    // exit;
// }
// ?>
