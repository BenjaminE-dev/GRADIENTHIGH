<?php
@session_start();
require_once "_db.php";

// Ensure student is logged in
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$student = $_SESSION['user'];

// Get filter parameters
$selected_term = $_GET['term'] ?? '';
$selected_session = $_GET['session'] ?? '';

// Fetch all available terms and sessions for this student
$terms_query = $conn->query("
    SELECT DISTINCT term, session_year 
    FROM results 
    WHERE student_id = '$student_id' AND status = 'approved'
    ORDER BY session_year DESC, term ASC
");

// Build the results query
$sql = "
    SELECT r.*, s.subject_name, t.full_name as teacher_name, c.class_name
    FROM results r
    JOIN subjects s ON r.subject_id = s.id
    JOIN teachers t ON r.teacher_id = t.id
    JOIN classes c ON r.class_id = c.id
    WHERE r.student_id = '$student_id'
      AND r.status = 'approved'
";

if ($selected_term) {
    $sql .= " AND r.term = '$selected_term'";
}
if ($selected_session) {
    $sql .= " AND r.session_year = '$selected_session'";
}

$sql .= " ORDER BY r.session_year DESC, r.term ASC, s.subject_name ASC";

$results = $conn->query($sql);

// Calculate summary statistics
$total_subjects = 0;
$total_score = 0;
$grades_count = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0, 'F' => 0];

if ($results && $results->num_rows > 0) {
    // Reset pointer to beginning
    $results->data_seek(0);
    while ($row = $results->fetch_assoc()) {
        $total_subjects++;
        $total_score += $row['total_score'];
        $grades_count[$row['grade']]++;
    }
    $results->data_seek(0);
}

$average = $total_subjects > 0 ? round($total_score / $total_subjects, 2) : 0;

// Get student photo
$photo = !empty($student['photo']) ? "uploads/students/{$student['photo']}" : "uploads/students/default.png";

// Get events for sidebar
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results - GRADIENTHIGH</title>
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
        .welcome-text { color: white; margin-right: 1rem; }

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

        /* Results Card */
        .results-card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1); margin-bottom: 2rem; }
        .results-card h3 { color: #1e40af; margin-bottom: 1rem; font-size: 1.5rem; }

        /* Filters */
        .filters { display: grid; grid-template-columns: 1fr 1fr auto; gap: 1rem; margin-bottom: 2rem; }
        .filter-group { display: flex; flex-direction: column; }
        .filter-group label { color: #1e40af; font-weight: 600; margin-bottom: 0.5rem; }
        .form-control { width: 100%; padding: 0.75rem; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 1rem; }
        .form-control:focus { outline: none; border-color: #2563eb; }
        .btn-filter { background: #2563eb; color: white; align-self: flex-end; margin-top: 1.5rem; }
        .btn-filter:hover { background: #1e40af; }

        /* Stats Cards */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: #f8fafc; padding: 1.5rem; border-radius: 10px; text-align: center; border: 1px solid #e2e8f0; }
        .stat-value { font-size: 2rem; font-weight: 700; color: #2563eb; }
        .stat-label { color: #64748b; font-size: 0.9rem; margin-top: 0.5rem; }

        /* Table */
        .table-container { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background: #f1f5f9; color: #1e40af; font-weight: 600; }
        tbody tr:hover { background: #f8fafc; }

        /* Grade Badges */
        .grade { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 20px; font-weight: 700; font-size: 0.85rem; }
        .grade-A { background: #d1fae5; color: #065f46; }
        .grade-B { background: #dbeafe; color: #1e40af; }
        .grade-C { background: #fef3c7; color: #92400e; }
        .grade-D { background: #fed7aa; color: #9a3412; }
        .grade-E { background: #fee2e2; color: #991b1b; }
        .grade-F { background: #fecaca; color: #7f1d1d; }

        /* No Results */
        .no-results { text-align: center; padding: 3rem; color: #64748b; }
        .no-results-icon { font-size: 4rem; margin-bottom: 1rem; }

        /* Footer */
        .footer { background: #1e40af; color: white; text-align: center; padding: 1.5rem 0; }

        @media (max-width: 768px) {
            .filters { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .header .container { flex-direction: column; gap: 1rem; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1>GRADIENTHIGH</h1>
                <p>Student Portal</p>
            </div>
            <nav class="nav">
                <span class="welcome-text">Welcome, <?= htmlspecialchars($student['full_name']) ?></span>
                <a href="index1.php" class="btn btn-primary">Logout</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <!-- Navigation Tabs -->
            <div class="dashboard-nav">
                <a href="admission_status.php" class="tab-btn">Admission Status</a>
                <a href="timetable.php" class="tab-btn">Timetable</a>
                <a href="result.php" class="tab-btn active">Results</a>
                <a href="elibrary.php" class="tab-btn">E-Library</a>
                <a href="student_event.php" class="tab-btn">Events</a>
            </div>

            <!-- Results Section -->
            <div class="results-card">
                <h3>My Academic Results</h3>

                <!-- Filters -->
                <form method="GET" class="filters">
                    <div class="filter-group">
                        <label for="term">Term</label>
                        <select name="term" id="term" class="form-control">
                            <option value="">All Terms</option>
                            <option value="First Term" <?= $selected_term == 'First Term' ? 'selected' : '' ?>>First Term</option>
                            <option value="Second Term" <?= $selected_term == 'Second Term' ? 'selected' : '' ?>>Second Term</option>
                            <option value="Third Term" <?= $selected_term == 'Third Term' ? 'selected' : '' ?>>Third Term</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="session">Academic Session</label>
                        <select name="session" id="session" class="form-control">
                            <option value="">All Sessions</option>
                            <?php 
                            $sessions = [];
                            $terms_query->data_seek(0);
                            while ($t = $terms_query->fetch_assoc()) {
                                if (!in_array($t['session_year'], $sessions)) {
                                    $sessions[] = $t['session_year'];
                                    echo '<option value="' . htmlspecialchars($t['session_year']) . '" ' . ($selected_session == $t['session_year'] ? 'selected' : '') . '>' . htmlspecialchars($t['session_year']) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-filter">Filter Results</button>
                </form>

                <?php if ($total_subjects > 0): ?>
                    <!-- Statistics -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-value"><?= $total_subjects ?></div>
                            <div class="stat-label">Subjects</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value"><?= $average ?>%</div>
                            <div class="stat-label">Average</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value"><?= $grades_count['A'] ?></div>
                            <div class="stat-label">A's</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value"><?= $grades_count['B'] ?></div>
                            <div class="stat-label">B's</div>
                        </div>
                    </div>

                    <!-- Results Table -->
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Class</th>
                                    <th>Term</th>
                                    <th>Session</th>
                                    <th>CA (30)</th>
                                    <th>Exam (70)</th>
                                    <th>Total</th>
                                    <th>Grade</th>
                                    <th>Teacher</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $results->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                                    <td><?= htmlspecialchars($row['class_name']) ?></td>
                                    <td><?= htmlspecialchars($row['term']) ?></td>
                                    <td><?= htmlspecialchars($row['session_year']) ?></td>
                                    <td><?= $row['ca_score'] ?></td>
                                    <td><?= $row['exam_score'] ?></td>
                                    <td><strong><?= $row['total_score'] ?></strong></td>
                                    <td><span class="grade grade-<?= $row['grade'] ?>"><?= $row['grade'] ?></span></td>
                                    <td><?= htmlspecialchars($row['teacher_name']) ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <div class="no-results-icon">📚</div>
                        <h3>No Results Available</h3>
                        <p>Your approved results will appear here once your teacher submits and the admin approves them.</p>
                    </div>
                <?php endif; ?>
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