<?php
@session_start();
require_once "_db.php";

// ✅ Get events
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}
?>

<?php
// session_start();
if (!isset($_SESSION['teacher_id'])) {
    die("Error: Teacher not logged in. Please log in again.");
}

$id= $_SESSION['user']['id'];
$sql= "SELECT * FROM  teachers WHERE id = $id";
 $result = $conn->query($sql);
 $user = $result -> fetch_assoc();
?>

<?php
// session_start();
// include "db.php";

// Make sure teacher is logged in
if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$teacher_id = $_SESSION['teacher_id'];

// Fetch all results submitted by this teacher
$results = $conn->query("
    SELECT r.*, s.full_name, s.matric_number, c.class_name, sub.subject_name 
    FROM results r
    LEFT JOIN students s ON r.student_id = s.id
    LEFT JOIN classes c ON r.class_id = c.id
    LEFT JOIN subjects sub ON r.subject_id = sub.id
    WHERE r.teacher_id = '$teacher_id'
    ORDER BY r.created_at DESC
");
?>
<?php
// session_start();
// require_once "_db.php";

// ✅ Ensure teacher is logged in
// if (!isset($_SESSION['teacher_id'])) {
//     header("Location: login.php");
//     exit;
// }

$teacher_id = $_SESSION['teacher_id'];

// ✅ Fetch teacher details
$teacherQuery = $conn->query("SELECT * FROM teachers WHERE id = '$teacher_id' LIMIT 1");
$teacher = $teacherQuery->fetch_assoc();

// ✅ Fetch assigned class & stream (JOIN classes table)
$assignmentQuery = $conn->query("
    SELECT c.class_name, ta.stream 
    FROM teacher_assignments ta
    LEFT JOIN classes c ON ta.class_id = c.id
    WHERE ta.teacher_id = '$teacher_id'
    LIMIT 1
");

if ($assignmentQuery && $assignmentQuery->num_rows > 0) {
    $assignment = $assignmentQuery->fetch_assoc();
    $class_name = $assignment['class_name'];
    $stream = $assignment['stream'];
} else {
    $class_name = "Not Assigned";
    $stream = "-";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
    /* Reset and Base Styles */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        line-height: 1.6;
        color: #333;
        background-color: #f8f9fa;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Color Scheme - White & Blue Theme */
    :root {
        --primary-blue: #2563eb;
        --light-blue: #3b82f6;
        --dark-blue: #1e40af;
        --accent-blue: #60a5fa;
        --white: #ffffff;
        --light-gray: #f1f5f9;
        --gray: #64748b;
        --dark-gray: #334155;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
    }

    /* Header */
    .header {
        background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
        color: var(--white);
        padding: 1rem 0;
        box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1);
    }

    .header .container {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .logo h1 {
        font-size: 1.8rem;
        margin-bottom: 0.2rem;
    }

    .logo p {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    /* Navigation */
    .nav {
        display: flex;
        gap: 1rem;
    }

    /* Buttons */
    .btn {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        text-align: center;
        
    }

    .btn-primary {
        background-color: var(--white);
        color: var(--primary-blue);
    }

    .btn-primary:hover {
        background-color: var(--light-gray);
        transform: translateY(-2px);
    }

    .btn-secondary {
        background-color: var(--primary-blue);
        color: var(--white);
        border: 2px solid var(--primary-blue);
    }

    .btn-secondary:hover {
        background-color: var(--dark-blue);
        border-color: var(--dark-blue);
        transform: translateY(-2px);
    }

    .btn-success {
        background-color: var(--success);
        color: var(--white);
    }

    .btn-danger {
        background-color: var(--danger);
        color: var(--white);
    }

    /* Main Content */
    .main {
        min-height: calc(100vh - 120px);
    }

    /* Hero Section */
    .hero {
        padding: 4rem 0;
        text-align: center;
    }

    .hero h2 {
        font-size: 2.5rem;
        color: var(--dark-blue);
        margin-bottom: 1rem;
    }

    .hero p {
        font-size: 1.2rem;
        color: var(--gray);
        margin-bottom: 3rem;
    }

    /* Application Cards */
    .application-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .card {
        background: var(--white);
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(37, 99, 235, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-align: left;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(37, 99, 235, 0.15);
    }

    .card-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .card h3 {
        color: var(--dark-blue);
        margin-bottom: 1rem;
        font-size: 1.5rem;
    }

    .card p {
        color: var(--gray);
        margin-bottom: 1.5rem;
    }

    .features {
        list-style: none;
        margin-bottom: 2rem;
    }

    .features li {
        padding: 0.5rem 0;
        color: var(--gray);
        position: relative;
        padding-left: 1.5rem;
    }

    .features li::before {
        content: "✓";
        color: var(--success);
        font-weight: bold;
        position: absolute;
        left: 0;
    }

    /* Info Section */
    .info-section {
        background-color: var(--white);
        padding: 4rem 0;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .info-item {
        text-align: center;
        padding: 1.5rem;
    }

    .info-item h4 {
        color: var(--dark-blue);
        margin-bottom: 1rem;
        font-size: 1.2rem;
    }

    .info-item p {
        color: var(--gray);
    }

    /* Forms */
    .form-container {
        max-width: 600px;
        margin: 2rem auto;
        background: var(--white);
        padding: 2rem;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(37, 99, 235, 0.1);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: var(--dark-blue);
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        padding: 0.75rem;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        font-size: 1rem;
        transition: border-color 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-control.error {
        border-color: var(--danger);
    }

    .error-message {
        color: var(--danger);
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    /* Dashboard Styles */
    .dashboard {
        padding: 2rem 0;
    }

    .dashboard-header {
        background: var(--white);
        padding: 2rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1);
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .dashboard-card {
        background: var(--white);
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1);
    }

    .dashboard-card h3 {
        color: var(--dark-blue);
        margin-bottom: 1rem;
    }

    /* Tables */
    .table-container {
        background: var(--white);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1);
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th,
    .table td {
        padding: 1rem;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .table th {
        background-color: var(--light-gray);
        color: var(--dark-blue);
        font-weight: 600;
    }

    .table tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Status Badges */
    .status {
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .status-pending {
        background-color: #fef3c7;
        color: #92400e;
    }

    .status-approved {
        background-color: #d1fae5;
        color: #065f46;
    }

    .status-rejected {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .status-active {
        background-color: #dbeafe;
        color: #1e40af;
    }

    /* Footer */
    .footer {
        background-color: var(--dark-blue);
        color: var(--white);
        text-align: center;
        padding: 1.5rem 0;
        margin-top: 2rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .header .container {
            flex-direction: column;
            gap: 1rem;
        }

        .hero h2 {
            font-size: 2rem;
        }

        .application-cards {
            grid-template-columns: 1fr;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .table-container {
            overflow-x: auto;
        }
    }

    /* Utility Classes */
    .text-center {
        text-align: center;
    }

    .text-left {
        text-align: left;
    }

    .text-right {
        text-align: right;
    }

    .mb-1 {
        margin-bottom: 0.5rem;
    }

    .mb-2 {
        margin-bottom: 1rem;
    }

    .mb-3 {
        margin-bottom: 1.5rem;
    }

    .mt-1 {
        margin-top: 0.5rem;
    }

    .mt-2 {
        margin-top: 1rem;
    }

    .mt-3 {
        margin-top: 1.5rem;
    }

    .hidden {
        display: none;
    }

    .flex {
        display: flex;
    }

    .justify-between {
        justify-content: space-between;
    }

    .align-center {
        align-items: center;
    }

    .gap-1 {
        gap: 0.5rem;
    }

    .gap-2 {
        gap: 1rem;
    }

    /* Dashboard Navigation Tabs */
    .dashboard-nav {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .tab-btn {
        padding: 0.75rem 1.5rem;
        background-color: var(--light-gray);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        color: var(--dark-blue);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .tab-btn:hover {
        background-color: var(--accent-blue);
        color: var(--white);
        transform: translateY(-2px);
    }

    .tab-btn.active {
        background-color: var(--primary-blue);
        color: var(--white);
    }

    /* Tab Content */
    .tab-content {
        display: none;
        animation: fadeIn 0.4s ease-in-out;
    }

    .tab-content.active {
        display: block;
    }

    /* Fade in animation for tab switch */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    body {
        font-family: Arial, sans-serif;
        padding: 20px;
        background: #eef2f7;
    }

    h1 {
        text-align: center;
        color: #333;
    }

    form {
        max-width: 600px;
        margin: auto;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    label {
        display: block;
        margin-top: 10px;
        font-weight: bold;
    }

    input,
    select {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    button {
        margin-top: 15px;
        padding: 10px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background: #0056b3;
    }

    .events-container {
        display: flex;
        flex-wrap: wrap;
        /* Allow wrapping to next line */
        justify-content: flex-start;
        gap: 1.5rem;
        /* Space between cards */
        margin-top: 2rem;
    }

    .event-card {
        flex: 1 1 calc(33.333% - 1.5rem);
        /* 3 cards per row with spacing */
        background: var(--white);
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        min-width: 280px;
        /* Prevent too small on small screens */
        max-width: 350px;
        /* Keep uniform size */
    }

    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .event-card h3 {
        color: var(--dark-blue);
        margin-bottom: 0.5rem;
        font-size: 1.3rem;
    }

    .event-card .date {
        color: var(--primary-blue);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .event-card .desc {
        color: var(--gray);
    }

    /** TABLE */

    .table-container {
        background: var(--white);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1);
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        justify-content: space-between;
    }

    .table th,
    .table td {
        padding: 2rem;
        text-align: center;
        border-bottom: 1px solid #e2e8f0;
        gap: 3rem;
    }

    .table th {
        background-color: var(--light-gray);
        color: var(--dark-blue);
        font-weight: 600;
    }

    .table tbody tr:hover {
        background-color: #f8fafc;
    }
    </style>
</head>
<body>
    

 <header class="header">
        <div class="container">
            <div class="logo">
                <h1><img src="./GRADIENTHIGH.jpg" alt="">GRADIENTHIGH</h1>
                <p>Teacher Dashboard</p>
            </div>
               <nav class="nav">
                <span style="color: white; margin-right: 1rem;">Welcome, <span
                        id="teacherName"><?= $user['full_name'] ?></span> <br>
                     <span style="color: white; margin-right: 1rem;">
    Your Class: <span id="className"><?= htmlspecialchars($class_name) ?></span>  
   
</span>
 </span>
                <a href="index1.php" class="btn btn-primary" id="logoutBtn">Logout</a>
            </nav>
        </div>
    </header>

    <main class="main dashboard">
        <div class="container">
            <div class="dashboard-header">
                <h2>Teacher Dashboard</h2>
                <p>Manage your classes, enter results, and view school events</p>
            </div>

             <!-- Navigation Tabs -->
            <div class="dashboard-nav" style="margin-bottom: 2rem;">
               <a href="teacher_timetable.php"> <button class="tab-btn " data-tab="timetable">My Timetable</button></a>
               <a href="teacher_enter_result.php"> <button class="tab-btn " data-tab="results">Enter Results</button></a>
               <a href="teacher_events.php"> <button class="tab-btn active" data-tab="events">School Events</button></a>
            </div>

             <div id="events" class="tab-content active">
                <div class="dashboard-card">
                    <h3>School Events</h3>
                    <p style="color: var(--gray); margin-bottom: 1.5rem;">View upcoming school events and announcements
                    </p>
                    <div class="table-container">
                        <div class="events-container">
                            <?php if ($events->num_rows > 0): ?>
                            <?php while ($row = $events->fetch_assoc()): ?>
                            <div class="event-card">
                                <h3><?= htmlspecialchars($row['title']) ?></h3>
                                <p class="date">📅 <?= htmlspecialchars($row['event_date']) ?></p>
                                <p class="desc"><?= htmlspecialchars($row['description']) ?></p>
                            </div>
                            <?php endwhile; ?>
                            <?php else: ?>
                            <p>No approved events yet.</p>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>