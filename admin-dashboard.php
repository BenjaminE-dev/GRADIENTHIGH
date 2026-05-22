<?php 
session_start();
require_once "_db.php";

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Get applications
$studentApplications = $conn->query("SELECT * FROM applications WHERE applicant_type='student' AND status='pending'");
$teacherApplications = $conn->query("SELECT * FROM applications WHERE applicant_type='teacher' AND status='pending'");

// Get events
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");

// Get teachers
$teachers = $conn->query("SELECT * FROM teachers ORDER BY full_name ASC");

// Get classes for bulk approval
$classes = $conn->query("SELECT id, class_name FROM classes ORDER BY class_name ASC");

// Get all terms and sessions for filters
$terms_result = $conn->query("SELECT DISTINCT term_name FROM school_terms ORDER BY term_name ASC");
$sessions_result = $conn->query("SELECT DISTINCT session_year FROM school_terms ORDER BY session_year DESC");

// filters for results
$search = $_GET['search'] ?? '';
$session_filter = $_GET['session'] ?? '';
$term_filter = $_GET['term'] ?? '';
$status_filter = $_GET['status'] ?? '';
$class_filter = $_GET['class_filter'] ?? '';

$sql = "SELECT r.id, r.total_score, r.grade, r.term, r.session_year, r.status, r.ca_score, r.exam_score,
               s.full_name AS student_name, s.matric_number AS matric_no,
               sub.subject_name,
               c.id as class_id, c.class_name,
               t.full_name AS teacher_name
        FROM results r
        JOIN students s ON r.student_id = s.id
        JOIN subjects sub ON r.subject_id = sub.id
        JOIN classes c ON r.class_id = c.id
        JOIN teachers t ON r.teacher_id = t.id
        WHERE 1=1";

if (!empty($search)) {
    $searchTerm = "%".$conn->real_escape_string($search)."%";
    $sql .= " AND (s.full_name LIKE '$searchTerm' OR s.matric_number LIKE '$searchTerm')";
}
if (!empty($session_filter)) {
    $sql .= " AND r.session_year = '".$conn->real_escape_string($session_filter)."'";
}
if (!empty($term_filter)) {
    $sql .= " AND r.term = '".$conn->real_escape_string($term_filter)."'";
}
if (!empty($status_filter)) {
    $sql .= " AND r.status = '".$conn->real_escape_string($status_filter)."'";
}
if (!empty($class_filter)) {
    $sql .= " AND c.id = '".intval($class_filter)."'";
}

$sql .= " ORDER BY r.created_at DESC";
$results = $conn->query($sql);

// Get message/error from URL
$msg = $_GET['msg'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - GRADIENTHIGH</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; }

        header { background: #007bff; color: #fff; padding: 15px; text-align: center; }
        nav { display: flex; background: #333; }
        nav button { flex: 1; padding: 14px; color: white; background: #333; border: none; cursor: pointer; }
        nav button.active, nav button:hover { background: #007bff; }

        .tab-content { display: none; padding: 20px; background: white; margin: 10px; border-radius: 5px; }
        .tab-content.active { display: block; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        th { background: #f5f5f5; }

        .btn { padding: 6px 12px; border: none; cursor: pointer; border-radius: 3px; text-decoration: none; display: inline-block; }
        .btn-primary { background: #007bff; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-warning { background: #ffc107; color: #333; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-info { background: #17a2b8; color: white; }

        .filters { margin-bottom: 1rem; display: flex; flex-wrap: wrap; gap: 10px; align-items: end; }
        .filters input, .filters select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }

        .alert { padding: 12px 16px; margin-bottom: 15px; border-radius: 8px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        .status-badge { padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }

        .bulk-approval { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 2px solid #e2e8f0; }
        .bulk-approval h4 { margin-bottom: 15px; color: #1e40af; }
        .bulk-form { display: flex; gap: 15px; flex-wrap: wrap; align-items: end; }
        .bulk-form .form-group { display: flex; flex-direction: column; }
        .bulk-form label { font-size: 0.85rem; color: #64748b; margin-bottom: 5px; }

        .grade-badge { display: inline-block; padding: 4px 12px; border-radius: 15px; font-weight: 700; }
        .grade-A { background: #d1fae5; color: #065f46; }
        .grade-B { background: #dbeafe; color: #1e40af; }
        .grade-C { background: #fef3c7; color: #92400e; }
        .grade-D { background: #fed7aa; color: #9a3412; }
        .grade-E { background: #fee2e2; color: #991b1b; }
        .grade-F { background: #fecaca; color: #7f1d1d; }

        .modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.6); display: none; align-items: center; justify-content: center; z-index: 999; }
        .modal.active { display: flex; }
        .modal-content { background: #fff; padding: 20px; border-radius: 10px; width: 400px; max-width: 90%; }
        .hidden { display: none !important; }

        .stats-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 10px; margin-bottom: 20px; }
        .stat-box { background: #f1f5f9; padding: 15px; border-radius: 8px; text-align: center; }
        .stat-box .number { font-size: 1.5rem; font-weight: 700; color: #2563eb; }
        .stat-box .label { font-size: 0.8rem; color: #64748b; }
    </style>
</head>
<body>
    <header>
        <h1>GRADIENTHIGH - Admin Dashboard</h1>
    </header>

    <nav>
        <button class="tab-btn active" data-tab="applications">Applications</button>
        <button class="tab-btn" data-tab="events">Events</button>
        <button class="tab-btn" data-tab="timetables">Timetables</button>
        <button class="tab-btn" data-tab="students">Students</button>
        <button class="tab-btn" data-tab="results">Results</button>
        <button class="tab-btn" data-tab="teachers">Teachers</button>
    </nav>

    <?php if ($msg): ?>
        <div class="alert alert-success" style="margin: 10px;"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger" style="margin: 10px;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Applications Tab -->
    <div id="applications" class="tab-content active">
        <h2>Manage Applications</h2>

        <h3>Student Applications</h3>
        <table>
            <thead>
                <tr><th>Name</th><th>Class</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php if ($studentApplications->num_rows > 0): ?>
                    <?php while ($app = $studentApplications->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($app['full_name']) ?></td>
                        <td><?= htmlspecialchars($app['desired_class']) ?></td>
                        <td>
                            <a href="controller.php?approve_student=<?= $app['id'] ?>" class="btn btn-success">Approve</a>
                            <a href="controller.php?reject_student=<?= $app['id'] ?>" class="btn btn-danger">Reject</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="3">No pending student applications</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h3>Teacher Applications</h3>
        <table>
            <thead>
                <tr><th>Name</th><th>Email</th><th>Specialization</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php if ($teacherApplications->num_rows > 0): ?>
                    <?php while ($app = $teacherApplications->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($app['full_name']) ?></td>
                        <td><?= htmlspecialchars($app['email']) ?></td>
                        <td><?= htmlspecialchars($app['specialization']) ?></td>
                        <td>
                            <a href="controller.php?approve_teacher=<?= $app['id'] ?>" class="btn btn-success">Approve</a>
                            <a href="controller.php?reject_teacher=<?= $app['id'] ?>" class="btn btn-danger">Reject</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">No pending teacher applications</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Events Tab -->
    <div id="events" class="tab-content">
        <h2>School Events</h2>
        <button id="addEventBtn" class="btn btn-primary">+ Add Event</button>
        <table>
            <thead>
                <tr><th>Title</th><th>Date</th><th>Description</th></tr>
            </thead>
            <tbody>
                <?php 
                $events = $conn->query("SELECT * FROM events ORDER BY created_at DESC");
                if ($events->num_rows > 0): 
                    while ($row = $events->fetch_assoc()): 
                ?>
                    <tr>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= htmlspecialchars($row['event_date']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr><td colspan="3">No events found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Timetables Tab -->
    <div id="timetables" class="tab-content">
        <h3>Class Timetable</h3>
        <label>Select Class:</label>
        <select id="timetableClass">
            <option value="">--Select--</option>
            <option value="Primary 1">Primary 1</option>
            <option value="Primary 2">Primary 2</option>
            <option value="Primary 3">Primary 3</option>
            <option value="JSS1">JSS 1</option>
            <option value="JSS2">JSS 2</option>
            <option value="JSS3">JSS 3</option>
            <option value="SS1 Science">SS1 Science</option>
            <option value="SS1 Technology">SS1 Technology</option>
            <option value="SS1 Business">SS1 Business</option>
            <option value="SS1 Art">SS1 Art</option>
        </select>
        <table id="timetableTable" border="1">
            <thead></thead>
            <tbody></tbody>
        </table>
    </div>

    <!-- Students Tab -->
    <div id="students" class="tab-content">
        <h2>Students by Class</h2>
        <table>
            <thead>
                <tr><th>Grade</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php 
                $class_list = ['PN' => 'Pre Nursery', 'NS1' => 'Nursery 1', 'NS2' => 'Nursery 2', 'NS3' => 'Nursery 3',
                              'PS1' => 'Primary 1', 'PS2' => 'Primary 2', 'PS3' => 'Primary 3', 'PS4' => 'Primary 4', 'PS5' => 'Primary 5',
                              'JSS1' => 'JSS 1', 'JSS2' => 'JSS 2', 'JSS3' => 'JSS 3',
                              'SSS1' => 'SSS 1', 'SSS2' => 'SSS 2', 'SSS3' => 'SSS 3'];
                foreach ($class_list as $code => $name): 
                ?>
                <tr>
                    <td><?= $name ?> (<?= $code ?>)</td>
                    <td><a href="filtered_class.php?class=<?= $code ?>" class="btn btn-primary">VIEW</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Results Tab -->
    <div id="results" class="tab-content">
        <h2>Teacher-Submitted Results</h2>

        <!-- Bulk Approval Section -->
        <div class="bulk-approval">
            <h4>Bulk Class Approval</h4>
            <p style="color: #64748b; margin-bottom: 15px; font-size: 0.9rem;">Approve or reject all pending results for an entire class at once.</p>
            <form method="POST" action="bulk_approve_result.php" class="bulk-form">
                <div class="form-group">
                    <label>Class</label>
                    <select name="class_id" required>
                        <option value="">-- Select Class --</option>
                        <?php 
                        $classes->data_seek(0);
                        while ($c = $classes->fetch_assoc()): 
                        ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['class_name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Term</label>
                    <select name="term" required>
                        <option value="First Term">First Term</option>
                        <option value="Second Term">Second Term</option>
                        <option value="Third Term">Third Term</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Session</label>
                    <select name="session_year" required>
                        <?php 
                        $current_year = date('Y');
                        for ($i = 0; $i < 3; $i++):
                            $year = ($current_year - $i) . '/' . ($current_year - $i + 1);
                        ?>
                            <option value="<?= $year ?>" <?= $i == 0 ? 'selected' : '' ?>><?= $year ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <button type="submit" name="action" value="approve" class="btn btn-success">Approve All</button>
                <button type="submit" name="action" value="reject" class="btn btn-danger">Reject All</button>
            </form>
        </div>

        <!-- Filters -->
        <form method="GET" class="filters">
            <input type="hidden" name="tab" value="results">
            <input type="text" name="search" placeholder="Search by name or matric" value="<?= htmlspecialchars($search) ?>">
            <select name="class_filter">
                <option value="">All Classes</option>
                <?php 
                $classes->data_seek(0);
                while ($c = $classes->fetch_assoc()): 
                ?>
                    <option value="<?= $c['id'] ?>" <?= $class_filter == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['class_name']) ?></option>
                <?php endwhile; ?>
            </select>
            <select name="session">
                <option value="">All Sessions</option>
                <?php 
                $sessions_result->data_seek(0);
                while ($s = $sessions_result->fetch_assoc()): 
                ?>
                    <option value="<?= htmlspecialchars($s['session_year']) ?>" <?= $session_filter == $s['session_year'] ? 'selected' : '' ?>><?= htmlspecialchars($s['session_year']) ?></option>
                <?php endwhile; ?>
            </select>
            <select name="term">
                <option value="">All Terms</option>
                <?php 
                $terms_result->data_seek(0);
                while ($t = $terms_result->fetch_assoc()): 
                ?>
                    <option value="<?= htmlspecialchars($t['term_name']) ?>" <?= $term_filter == $t['term_name'] ? 'selected' : '' ?>><?= htmlspecialchars($t['term_name']) ?></option>
                <?php endwhile; ?>
            </select>
            <select name="status">
                <option value="">All Status</option>
                <option value="pending" <?= $status_filter=="pending"?"selected":"" ?>>Pending</option>
                <option value="approved" <?= $status_filter=="approved"?"selected":"" ?>>Approved</option>
                <option value="rejected" <?= $status_filter=="rejected"?"selected":"" ?>>Rejected</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="admin-dashboard.php?tab=results" class="btn btn-secondary">Clear</a>
        </form>

        <!-- Results Table -->
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Matric</th>
                    <th>Subject</th>
                    <th>Class</th>
                    <th>Term</th>
                    <th>Session</th>
                    <th>CA</th>
                    <th>Exam</th>
                    <th>Total</th>
                    <th>Grade</th>
                    <th>Status</th>
                    <th>Teacher</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $pending_count = 0;
                if ($results && $results->num_rows > 0): 
                    while($row = $results->fetch_assoc()): 
                        if ($row['status'] == 'pending') $pending_count++;
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['matric_no']) ?></td>
                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                    <td><?= htmlspecialchars($row['class_name']) ?></td>
                    <td><?= htmlspecialchars($row['term']) ?></td>
                    <td><?= htmlspecialchars($row['session_year']) ?></td>
                    <td><?= $row['ca_score'] ?></td>
                    <td><?= $row['exam_score'] ?></td>
                    <td><strong><?= $row['total_score'] ?></strong></td>
                    <td><span class="grade-badge grade-<?= $row['grade'] ?>"><?= $row['grade'] ?></span></td>
                    <td><span class="status-badge status-<?= $row['status'] ?>"><?= ucfirst($row['status']) ?></span></td>
                    <td><?= htmlspecialchars($row['teacher_name']) ?></td>
                    <td>
                        <?php if ($row['status']=="pending"): ?>
                        <form method="POST" action="approve_result.php" style="display:inline;">
                            <input type="hidden" name="result_id" value="<?= $row['id'] ?>">
                            <button type="submit" name="action" value="approve" class="btn btn-success" style="padding: 4px 8px; font-size: 0.8rem;">Approve</button>
                            <button type="submit" name="action" value="reject" class="btn btn-danger" style="padding: 4px 8px; font-size: 0.8rem;">Reject</button>
                        </form>
                        <?php else: ?>
                            <span style="color: #64748b; font-size: 0.85rem;"><?= ucfirst($row['status']) ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                <tr><td colspan="13" style="text-align: center;">No results found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if ($pending_count > 0): ?>
        <div style="margin-top: 15px; padding: 10px; background: #fef3c7; border-radius: 5px;">
            <strong><?= $pending_count ?></strong> result(s) pending approval
        </div>
        <?php endif; ?>
    </div>

    <!-- Teachers Tab -->
    <div id="teachers" class="tab-content">
        <h2>Manage Teachers</h2>
        <table>
            <thead>
                <tr><th>Name</th><th>Subject</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php if ($teachers->num_rows > 0): ?>
                    <?php while ($teach = $teachers->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($teach['full_name']) ?></td>
                        <td><?= htmlspecialchars($teach['assigned_classes']) ?></td>
                        <td><?= htmlspecialchars($teach['status']) ?></td>
                        <td>
                            <a href="assign_class.php?id=<?= $teach['id'] ?>" class="btn btn-success">Assign Class</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4">No teachers found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Add Event Modal -->
    <div id="eventModal" class="modal">
        <div class="modal-content">
            <h3>Add Event</h3>
            <form method="POST" action="event_route.php">
                <label>Title:</label>
                <input type="text" name="eventTitle" required style="width: 100%; padding: 8px; margin: 8px 0;"><br>
                <label>Date:</label>
                <input type="date" name="eventDate" required style="width: 100%; padding: 8px; margin: 8px 0;"><br>
                <label>Description:</label>
                <textarea name="eventDescription" required style="width: 100%; padding: 8px; margin: 8px 0;"></textarea><br>
                <button type="submit" name="addEvent" class="btn btn-success">Save</button>
                <button type="button" id="cancelEventBtn" class="btn btn-danger">Cancel</button>
            </form>
        </div>
    </div>

    <script>
        // Tab Navigation
        document.querySelectorAll(".tab-btn").forEach(button => {
            button.addEventListener("click", () => {
                const tabId = button.dataset.tab;
                document.querySelectorAll(".tab-btn").forEach(btn => btn.classList.remove("active"));
                document.querySelectorAll(".tab-content").forEach(tab => tab.classList.remove("active"));
                button.classList.add("active");
                document.getElementById(tabId)?.classList.add("active");
                // Update URL
                history.pushState(null, null, '?tab=' + tabId);
            });
        });

        // Check URL for tab parameter on load
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');
        if (activeTab) {
            document.querySelectorAll(".tab-btn").forEach(btn => btn.classList.remove("active"));
            document.querySelectorAll(".tab-content").forEach(tab => tab.classList.remove("active"));
            document.querySelector(`.tab-btn[data-tab="${activeTab}"]`)?.classList.add("active");
            document.getElementById(activeTab)?.classList.add("active");
        }

        // Event Modal
        document.getElementById("addEventBtn")?.addEventListener("click", () => {
            document.getElementById("eventModal").classList.add("active");
        });
        document.getElementById("cancelEventBtn")?.addEventListener("click", () => {
            document.getElementById("eventModal").classList.remove("active");
        });

        // Timetable Data
        const timetables = {
            "Primary 1": { "Monday": ["English", "Reading", "Basic Science", "Civic Edu", "BREAK", "Math", "Writing", "Social Studies"], "Tuesday": ["Math", "English", "Social Studies", "Creative Arts", "BREAK", "English", "PHE", "Civic Edu"], "Wednesday": ["English", "Math", "PHE", "Basic Science", "BREAK", "Writing", "Creative Arts", "Social Studies"], "Thursday": ["Reading", "English", "Basic Science", "Civic Edu", "BREAK", "Math", "Social Studies", "Creative Arts"], "Friday": ["Math", "English", "Writing", "Basic Science", "BREAK", "Social Studies", "PHE", "Creative Arts"] },
            "Primary 2": { "Monday": ["Math", "English", "Basic Science", "Social Studies", "BREAK", "Reading", "PHE", "Creative Arts"], "Tuesday": ["English", "Math", "Civic Edu", "Basic Tech", "BREAK", "Creative Arts", "Social Studies", "PHE"], "Wednesday": ["Math", "English", "Writing", "Basic Science", "BREAK", "Civic Edu", "Social Studies", "Creative Arts"], "Thursday": ["Reading", "English", "Math", "Basic Tech", "BREAK", "Basic Science", "PHE", "Civic Edu"], "Friday": ["English", "Math", "Creative Arts", "Social Studies", "BREAK", "Writing", "Basic Science", "PHE"] },
            "JSS1": { "Monday": ["English", "Math", "Basic Science", "PHE", "BREAK", "Social Studies", "Intro Tech", "English"], "Tuesday": ["Math", "English", "Business Studies", "Agric", "BREAK", "Computer", "CRS/IRS", "Social Studies"], "Wednesday": ["English", "Math", "Basic Science", "CRS/IRS", "BREAK", "Agric", "Computer", "Business Studies"], "Thursday": ["Math", "English", "Intro Tech", "PHE", "BREAK", "Social Studies", "Basic Science", "Agric"], "Friday": ["English", "Math", "Computer", "Business Studies", "BREAK", "Agric", "CRS/IRS", "PHE"] },
            "JSS2": { "Monday": ["Math", "English", "Basic Science", "Social Studies", "BREAK", "Business Studies", "Agric", "Computer"], "Tuesday": ["English", "Math", "Intro Tech", "CRS/IRS", "BREAK", "Basic Science", "PHE", "Social Studies"], "Wednesday": ["Math", "English", "Agric", "Business Studies", "BREAK", "Social Studies", "Computer", "Basic Science"], "Thursday": ["English", "Math", "Basic Science", "Agric", "BREAK", "CRS/IRS", "PHE", "Business Studies"], "Friday": ["Math", "English", "Computer", "Social Studies", "BREAK", "Basic Science", "Intro Tech", "Agric"] },
            "JSS3": { "Monday": ["English", "Math", "Basic Science", "Business Studies", "BREAK", "Social Studies", "Agric", "Computer"], "Tuesday": ["Math", "English", "CRS/IRS", "PHE", "BREAK", "Basic Science", "Intro Tech", "Agric"], "Wednesday": ["English", "Math", "Agric", "Computer", "BREAK", "Business Studies", "Social Studies", "Basic Science"], "Thursday": ["Math", "English", "Basic Science", "Social Studies", "BREAK", "PHE", "CRS/IRS", "Agric"], "Friday": ["English", "Math", "Business Studies", "Intro Tech", "BREAK", "Computer", "Basic Science", "Agric"] }
        };

        document.getElementById("timetableClass")?.addEventListener("change", function() {
            const className = this.value;
            const tbody = document.querySelector("#timetableTable tbody");
            const thead = document.querySelector("#timetableTable thead");
            tbody.innerHTML = "";
            thead.innerHTML = "";
            if (!className || !timetables[className]) return;

            const headerRow = document.createElement("tr");
            headerRow.innerHTML = `<th>Day</th><th>Period 1</th><th>Period 2</th><th>Period 3</th><th>Break</th><th>Period 4</th><th>Period 5</th><th>Period 6</th>`;
            thead.appendChild(headerRow);

            Object.entries(timetables[className]).forEach(([day, subjects]) => {
                const row = document.createElement("tr");
                row.innerHTML = `<td><strong>${day}</strong></td>${subjects.map(sub => `<td>${sub}</td>`).join("")}`;
                tbody.appendChild(row);
            });
        });
    </script>
</body>
</html>