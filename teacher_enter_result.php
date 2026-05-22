<?php
@session_start();
require_once "_db.php";

// Ensure teacher is logged in
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['teacher_id'])) {
    die("Error: Teacher not logged in. Please log in again.");
}

$teacher_id = $_SESSION['teacher_id'];

// Fetch teacher details
$teacherQuery = $conn->query("SELECT * FROM teachers WHERE id = '$teacher_id' LIMIT 1");
$teacher = $teacherQuery->fetch_assoc();

// Fetch assigned class & stream
$assignmentQuery = $conn->query("
    SELECT c.class_name, c.id as class_id, ta.stream 
    FROM teacher_assignments ta
    LEFT JOIN classes c ON ta.class_id = c.id
    WHERE ta.teacher_id = '$teacher_id'
    LIMIT 1
");

if ($assignmentQuery && $assignmentQuery->num_rows > 0) {
    $assignment = $assignmentQuery->fetch_assoc();
    $class_name = $assignment['class_name'];
    $assigned_class_id = $assignment['class_id'];
    $stream = $assignment['stream'];
} else {
    $class_name = "Not Assigned";
    $assigned_class_id = 0;
    $stream = "-";
}

// Get events
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Results - Teacher Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; color: #333; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* Header */
        .header { background: linear-gradient(135deg, #2563eb, #3b82f6); color: white; padding: 1rem 0; box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1); }
        .header .container { display: flex; justify-content: space-between; align-items: center; }
        .logo h1 { font-size: 1.8rem; margin-bottom: 0.2rem; }
        .logo p { font-size: 0.9rem; opacity: 0.9; }
        .nav { display: flex; gap: 1rem; align-items: center; }
        .welcome-text { color: white; margin-right: 1rem; text-align: right; }
        .welcome-text small { opacity: 0.8; }

        .btn { display: inline-block; padding: 0.75rem 1.5rem; text-decoration: none; border-radius: 8px; font-weight: 600; transition: all 0.3s; border: none; cursor: pointer; }
        .btn-primary { background: white; color: #2563eb; }
        .btn-primary:hover { background: #f1f5f9; transform: translateY(-2px); }

        /* Main Content */
        .main { min-height: calc(100vh - 120px); padding: 2rem 0; }

        /* Dashboard Navigation */
        .dashboard-nav { display: flex; gap: 1rem; margin-bottom: 2rem; flex-wrap: wrap; }
        .tab-btn { flex: 1; padding: 0.75rem 1.5rem; border: 2px solid #2563eb; background: white; color: #2563eb; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; text-align: center; text-decoration: none; }
        .tab-btn:hover { background: #3b82f6; color: white; }
        .tab-btn.active { background: #2563eb; color: white; }

        /* Info Card */
        .info-card { background: linear-gradient(135deg, #eff6ff, #dbeafe); padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border-left: 4px solid #2563eb; }
        .info-card h3 { color: #1e40af; margin-bottom: 0.5rem; }
        .info-card p { color: #3b82f6; }

        /* Table */
        .table-container { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; color: #1e40af; font-weight: 600; }
        tbody tr:hover { background: #f8fafc; }

        .student-photo { width: 50px; height: 50px; border-radius: 6px; object-fit: cover; }

        .btn-enter { background: #2563eb; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; }
        .btn-enter:hover { background: #1e40af; }
        .btn-view { background: #10b981; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; }
        .btn-view:hover { background: #059669; }

        .no-students { text-align: center; padding: 3rem; color: #64748b; }
        .no-students-icon { font-size: 4rem; margin-bottom: 1rem; }

        /* Footer */
        .footer { background: #1e40af; color: white; text-align: center; padding: 1.5rem 0; }

        /* Badge */
        .badge { display: inline-block; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; }
        .badge-primary { background: #dbeafe; color: #1e40af; }
        .badge-success { background: #d1fae5; color: #065f46; }

        @media (max-width: 768px) {
            .header .container { flex-direction: column; gap: 1rem; }
            .welcome-text { text-align: center; }
            .table-container { overflow-x: auto; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1>GRADIENTHIGH</h1>
                <p>Teacher Portal</p>
            </div>
            <nav class="nav">
                <div class="welcome-text">
                    Welcome, <?= htmlspecialchars($teacher['full_name']) ?><br>
                    <small>Class: <?= htmlspecialchars($class_name) ?> <?= $stream != '-' ? '(' . htmlspecialchars($stream) . ')' : '' ?></small>
                </div>
                <a href="index1.php" class="btn btn-primary">Logout</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <!-- Navigation Tabs -->
            <div class="dashboard-nav">
                <a href="teacher_timetable.php" class="tab-btn">My Timetable</a>
                <a href="teacher_enter_result.php" class="tab-btn active">Enter Results</a>
                <a href="teacher_event.php" class="tab-btn">School Events</a>
            </div>

            <!-- Info Card -->
            <div class="info-card">
                <h3>Enter Student Results</h3>
                <p>Click on "Enter Result" to add or update scores for students in your class. Results will be sent to admin for approval.</p>
            </div>

            <!-- Students Table -->
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Full Name</th>
                            <th>Matric Number</th>
                            <th>Class</th>
                            <th>Stream</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($assigned_class_id > 0) {
                            $students = $conn->query("
                                SELECT a.id AS student_id, a.full_name, a.matric_number, a.photo,
                                       c.class_name, sa.stream
                                FROM student_assignments sa
                                JOIN classes c ON sa.class_id = c.id
                                JOIN applications a ON sa.student_id = a.id
                                WHERE sa.class_id = '$assigned_class_id'
                                " . ($stream && $stream != '-' ? "AND sa.stream = '$stream'" : "") . "
                                ORDER BY a.full_name ASC
                            ");

                            if ($students->num_rows > 0) {
                                while ($row = $students->fetch_assoc()) {
                                    $photo = !empty($row['photo']) ? "uploads/students/{$row['photo']}" : "uploads/students/default.png";
                                    echo "
                                    <tr>
                                        <td><img src='{$photo}' class='student-photo' alt='Photo'></td>
                                        <td>" . htmlspecialchars($row['full_name']) . "</td>
                                        <td>" . htmlspecialchars($row['matric_number']) . "</td>
                                        <td>" . htmlspecialchars($row['class_name']) . "</td>
                                        <td>" . htmlspecialchars($row['stream'] ?: '-') . "</td>
                                        <td>
                                            <a href='enter_result_page.php?student_id={$row['student_id']}' class='btn-enter'>Enter Result</a>
                                        </td>
                                    </tr>";
                                }
                            } else {
                                echo '<tr><td colspan="6" class="no-students">
                                    <div class="no-students-icon"></div>
                                    <h3>No Students Assigned</h3>
                                    <p>There are no students currently assigned to your class.</p>
                                </td></tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6" class="no-students">
                                <div class="no-students-icon"></div>
                                <h3>No Class Assigned</h3>
                                <p>You have not been assigned to a class yet. Please contact the administrator.</p>
                            </td></tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> GRADIENTHIGH. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>