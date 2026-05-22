<?php
@session_start();
require_once "_db.php";

/**
 * STUDENT APPLICATION
 */
if (isset($_POST['student_apply'])) {
    $full_name     = clean($_POST['full_name']);
    $email         = clean($_POST['email']);
    $phone_no      = clean($_POST['phone']); // from form
    $dob           = clean($_POST['dob']);
    $gender        = clean($_POST['gender']);
    $desired_class = clean($_POST['desired_class']);

    $sql = "INSERT INTO applications 
        (applicant_type, full_name, email, phone_no, DOB, gender, desired_class) 
        VALUES ('student', '$full_name', '$email', '$phone_no', '$dob', '$gender', '$desired_class')";
    
    if ($conn->query($sql)) {
        $_SESSION['msg'] = "Application submitted successfully. Please check status later.";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }

    header("Location: index.php");
    exit;
}

/**
 * TEACHER APPLICATION
 */
if (isset($_POST['teacher_apply'])) {
    require_once "_db.php";

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $qualification = $_POST['qualification'];
    $teachingExperience = $_POST['teachingExperience'];
    $specialization = $_POST['specialization'];
    $previousSchools = $_POST['previousSchools'] ?? '';
    $whyTeach = $_POST['whyTeach'] ?? '';
    $additionalInfo = $_POST['additionalInfo'] ?? '';
    $subjects = isset($_POST['subjects']) ? implode(',', $_POST['subjects']) : '';

    // ✅ Handle photo upload
    $photo = $_FILES['photo'];
    $upload_dir = "uploads/teachers/";

    // Ensure directory exists
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
    $max_size = 2 * 1024 * 1024; // 2MB

    if ($photo['error'] === 0) {
        if (!in_array($photo['type'], $allowed_types)) {
            die("❌ Only JPG, JPEG, and PNG files are allowed.");
        }

        if ($photo['size'] > $max_size) {
            die("❌ File size must not exceed 2MB.");
        }

        // Generate unique name
        $photo_name = uniqid("teacher_", true) . "." . pathinfo($photo['name'], PATHINFO_EXTENSION);
        $photo_path = $upload_dir . $photo_name;

        if (!move_uploaded_file($photo['tmp_name'], $photo_path)) {
            die("❌ Failed to upload image. Please try again.");
        }
    } else {
        die("❌ Please upload a valid photo.");
    }

    // ✅ Insert into applications table (mapped to DB schema)
    $stmt = $conn->prepare("INSERT INTO applications 
        (applicant_type, full_name, email, phone_no, DOB, gender, specialization, subject, previousSchools, whyTeach, additionalInfo, photo, status) 
        VALUES 
        ('teacher', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sssssssssss",
        $full_name, $email, $phone, $dob, $gender, $specialization, $subjects, $previousSchools, $whyTeach, $additionalInfo, $photo_name
    );

    if ($stmt->execute()) {
        echo "<script>alert('✅ Application submitted successfully!'); window.location='teachers-application.php';</script>";
    } else {
        echo "❌ Database error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}




/**
 * LOGIN (Student / Teacher / Admin)
 */



// ======= APPROVE STUDENT =======
if (isset($_GET['approve_student'])) {
    $id = (int)$_GET['approve_student'];

    // Get student application
    $app = $conn->query("SELECT * FROM applications WHERE id=$id")->fetch_assoc();
    if ($app) {
        $year = date("Y"); 
        $class = strtoupper(substr($app['desired_class'], 0, 2)); // e.g. PN for Pre-Nursery

        // Generate next matric number
        $result = $conn->query("SELECT COUNT(*) as total FROM students WHERE admission_year=$year");
        $row = $result->fetch_assoc();
        $nextNum = str_pad($row['total'] + 1, 4, "0", STR_PAD_LEFT);
        $matric = "$year/$class/$nextNum";

        // Insert into students
        $password = password_hash($password, PASSWORD_DEFAULT); // default password
         $user_id = 'user' . rand(000000000, 999999999);
        $stmt = $conn->prepare("INSERT INTO students (matric_number, full_name, gender, dob, class_level, admission_year, password) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssis", $matric, $app['full_name'], $app['gender'], $app['dob'], $app['desired_class'], $year, $password);
        $stmt->execute();

        // Update application
        $conn->query("UPDATE applications SET status='approved', matric_number='$matric' WHERE id=$id");
    }

    header("Location: admin-dashboard.php");
    exit;
}

// ======= REJECT STUDENT =======
if (isset($_GET['reject_student'])) {
    $id = (int)$_GET['reject_student'];
    $conn->query("UPDATE applications SET status='rejected' WHERE id=$id");
    header("Location: admin-dashboard.php");
    exit;
}
// ======= APPROVE TEACHER =======
if (isset($_GET['approve_teacher'])) {
    $id = (int)$_GET['approve_teacher'];

    // Get teacher application
    $app = $conn->query("SELECT * FROM applications WHERE id=$id")->fetch_assoc();
    if ($app) {
        $year = date("Y"); 

        // Generate next teacher code
        $result = $conn->query("SELECT COUNT(*) as total FROM teachers WHERE YEAR(created_at)=$year");
        $row = $result->fetch_assoc();
        $nextNum = str_pad($row['total'] + 1, 4, "0", STR_PAD_LEFT);
        $teacherCode = "TCH/$year/$nextNum";

        // Use teacher code itself as password
        $password = password_hash($teacherCode, PASSWORD_DEFAULT); 

        // Insert into teachers table
        $stmt = $conn->prepare("INSERT INTO teachers 
            (teacher_code, full_name, email, phone, specialization, assigned_classes, password) 
            VALUES (?,?,?,?,?,?,?)");
        $empty = ""; // no assigned classes yet
        $stmt->bind_param("sssssss", $teacherCode, $app['full_name'], $app['email'], $app['phone_no'], $app['specialization'], $empty, $password);
        $stmt->execute();

        // Update application with teacher code
        $conn->query("UPDATE applications SET status='approved', teacher_code='$teacherCode' WHERE id=$id");

    }
    header("Location: admin-dashboard.php");
    exit;
}

// ======= REJECT TEACHER =======
if (isset($_GET['reject_teacher'])) {
    $id = (int)$_GET['reject_teacher'];
    $conn->query("UPDATE applications SET status='rejected' WHERE id=$id");
    header("Location: admin-dashboard.php");
    exit;
}



/**
 * TEACHER APPLICATION
 */
if (isset($_POST['assign_classes'])) {
    $assigned_classes  = clean($_POST['assigned_classes ']);

    $sql = "INSERT INTO teacher 
            (assigned_classes , created_at) 
            VALUES ('teacher', $assigned_classes )";

    if ($conn->query($sql)) {
        $_SESSION['msg'] = "Teacher assigned a class";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }

    header("Location: index.php");
    exit;
}