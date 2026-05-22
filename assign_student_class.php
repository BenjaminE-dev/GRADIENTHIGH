 <?php
session_start();
require_once "_db.php";

// ✅ Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Student Class</title>
    <style>
        :root {
            --primary: #1e3a8a;
            --primary-light: #3b82f6;
            --secondary: #f1f5f9;
            --white: #ffffff;
            --gray: #6b7280;
            --success: #22c55e;
            --danger: #ef4444;
        }

        body {
            background: var(--secondary);
            font-family: "Segoe UI", sans-serif;
            margin: 0;
            color: var(--gray);
        }

        header {
            background: var(--primary);
            color: var(--white);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        h1 {
            font-size: 1.4rem;
        }

        .btn {
            text-decoration: none;
            background: var(--primary-light);
            color: var(--white);
            padding: 0.6rem 1rem;
            border-radius: 6px;
            cursor: pointer;
        }

        main {
            max-width: 800px;
            margin: 2rem auto;
            background: var(--white);
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h2 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .form-group { margin-bottom: 1.2rem; }

        label {
            display: block;
            color: var(--primary);
            margin-bottom: 0.4rem;
        }

        select, input {
            width: 100%;
            padding: 0.7rem;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover { background: var(--primary-light); }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }

        table th, table td {
            padding: 0.7rem;
            border: 1px solid #e5e7eb;
            text-align: left;
        }

        table th {
            background: var(--primary);
            color: var(--white);
        }

        img.student-photo {
            width: 50px;
            height: 50px;
            border-radius: 6px;
            object-fit: cover;
        }

        .alert {
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .success { background: #e6ffed; color: #065f46; }
        .error { background: #ffeaea; color: #b31d1d; }

        /* === Modal === */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: var(--white);
            padding: 2rem;
            border-radius: 10px;
            width: 400px;
            position: relative;
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 20px;
            cursor: pointer;
            color: var(--danger);
        }
    </style>
</head>
<body>
<header>
    <h1>Assign Student to Class</h1>
    <a href="admin-dashboard.php" class="btn">← Back to Home</a>
</header>

<main>
    <?php
$prefilledName = isset($_GET['name']) ? urldecode($_GET['name']) : '';
$prefilledClass = isset($_GET['class']) ? urldecode($_GET['class']) : '';
$prefilledMatric = isset($_GET['matric']) ? urldecode($_GET['matric']) : '';
?>

    <h2>Assign Class</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert <?= $_SESSION['message']['type'] ?>">
            <?= $_SESSION['message']['text'] ?>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <form method="POST" action="save_student_assignment.php">
    <div class="form-group">
        <label for="student_id">Student Name:</label>
        <input type="text" id="student_name" name="student_name" 
               value="<?= htmlspecialchars($prefilledName) ?>" readonly required>
        <input type="hidden" name="matric_number" value="<?= htmlspecialchars($prefilledMatric) ?>">
    </div>

    <div class="form-group">
        <label for="class_id">Class:</label>
        <input type="text" id="class_id" name="class_id" 
               value="<?= htmlspecialchars($prefilledClass) ?>" readonly required>
    </div>

    <div class="form-group" id="streamDiv" style="<?= preg_match('/ss[1-3]/i', $prefilledClass) ? '' : 'display:none;' ?>">
        <label for="stream">Stream (only for SS1–SS3):</label>
        <select name="stream" id="stream">
            <option value="">-- Select Stream --</option>
            <option value="Science">Science</option>
            <option value="Art">Art</option>
            <option value="Business">Business</option>
            <option value="Technology">Technology</option>
        </select>
    </div>

    <button type="submit">Assign</button>
</form>


    <h3 style="margin-top:2rem;">Current Assignments</h3>
    <table>
        <tr>
            <th>Photo</th>
            <th>Student</th>
            <th>Class</th>
            <th>Stream</th>
            <th>Action</th>
        </tr>
        <?php
    $assignments = $conn->query("
    SELECT sa.id AS assign_id, a.id AS student_id, a.full_name, a.desired_class, sa.stream, a.photo
    FROM student_assignments sa
    JOIN applications a ON sa.student_id = a.id
    ORDER BY a.full_name ASC
");

if ($assignments->num_rows > 0) {
    while ($row = $assignments->fetch_assoc()) {
        $photo = !empty($row['photo']) ? $row['photo'] : 'default.png';
        echo "<tr>
                <td><img src='uploads/students/{$photo}?v=" . time() . "' class='student-photo' alt='Photo'></td>
                <td>{$row['full_name']}</td>
                <td>{$row['desired_class']}</td>
                <td>{$row['stream']}</td>
                <td>
                    <a href='delete_assignment.php?id={$row['assign_id']}' style='color:red;'>❌ Remove</a><br>
                    <button type='button' class='btn upload-btn' data-id='{$row['student_id']}' data-name='{$row['full_name']}'>📸 Upload Photo</button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No assignments yet.</td></tr>";
}

?>
    </table>
</main>

<!-- Upload Modal -->
<div class="modal" id="photoModal">
    <div class="modal-content">
        <span class="close-btn" id="closeModal">&times;</span>
        <h3 id="studentName"></h3>
        <form id="photoForm" method="POST" action="upload_student_photo.php" enctype="multipart/form-data">
            <input type="hidden" name="student_id" id="modal_student_id">
            <input type="file" name="photo" accept="image/*" required>
            <br><br>
            <button type="submit">Upload</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Auto-fill class and show stream
    $('#student_id').on('change', function() {
        const selected = $(this).find(':selected');
        const className = selected.data('class') || '';
        $('#class_id').val(className);

          // Match for "ss1", "ss2", "ss3", or "senior secondary 1–3"
        if (
            className.startsWith('ss1') ||
            className.startsWith('ss 1') ||
            className.includes('senior secondary 1') ||
            className.startsWith('ss2') ||
            className.startsWith('ss 2') ||
            className.includes('senior secondary 2') ||
            className.startsWith('ss3') ||
            className.startsWith('ss 3') ||
            className.includes('senior secondary 3')
        ) {
            $('#streamDiv').slideDown(200);
        } else {
            $('#streamDiv').slideUp(200);
        }
    });

    // Modal controls
    $('.upload-btn').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');
        $('#modal_student_id').val(id);
        $('#studentName').text("Upload Photo for " + name);
        $('#photoModal').fadeIn();
    });

    $('#closeModal').on('click', function() {
        $('#photoModal').fadeOut();
    });
});
</script>
</body>
</html>
