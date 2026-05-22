<?php
require './_db.php';
@session_start();

if (isset($_POST['login'])) {
    $role      = clean($_POST['role']); // student | teacher | admin
    $student_u = isset($_POST['username']) ? clean($_POST['username']) : null;   // student matric number
    $teacher_c = isset($_POST['teacher']) ? clean($_POST['teacher']) : null;     // teacher code
    $admin_u   = isset($_POST['admin_u']) ? clean($_POST['admin_u']) : null;     // admin username
    $password  = isset($_POST['password']) ? clean($_POST['password']) : null;   // admin password

    if ($role === 'student') {
        // student login with matric number, also fetch class details
        $sql = "SELECT s.*, c.class_name, c.class_code, c.category
                FROM students s
                LEFT JOIN classes c ON s.class_level = c.id
                WHERE s.matric_number='$student_u'
                LIMIT 1";

    } elseif ($role === 'teacher') {
        // teacher login with teacher_code, also fetch subject specialization
        $sql = "SELECT t.*, sub.subject_name, sub.category
                FROM teachers t
                LEFT JOIN subjects sub ON t.specialization = sub.id
                WHERE t.teacher_code='$teacher_c'
                LIMIT 1";

    } elseif ($role === 'admin') {
        // admin login with username + password only
        $sql = "SELECT * FROM admins WHERE username='$admin_u' LIMIT 1";

    } else {
        $_SESSION['error'] = "Invalid role selected.";
        header("Location: login.php");
        exit;
    }

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if ($role === 'student') {
            $_SESSION['user'] = $user;
            $_SESSION['role'] = 'student';
            $_SESSION['student_id'] = $user['id'];
            header("Location: student-dashboard.php");
            exit;

        } elseif ($role === 'teacher') {
            $_SESSION['user'] = $user;
            $_SESSION['role'] = 'teacher';
            $_SESSION['teacher_id'] = $user['id'];
            header("Location: teacher-dashboard.php");
            exit;

        } elseif ($role === 'admin') {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                $_SESSION['role'] = 'admin';
                $_SESSION['admin_id'] = $user['id'];
                header("Location: admin-dashboard.php");
                exit;
            } else {
                $_SESSION['error'] = "Invalid admin password.";
            }
        }
    } else {
        $_SESSION['error'] = "User not found.";
    }

    header("Location: login.php");
    exit;
}
?>
