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
              <title>Document</title>
              <style>
              :root {
                  --primary: #1e3a8a;
                  /* Deep blue */
                  --primary-light: #3b82f6;
                  /* Bright blue */
                  --secondary: #f1f5f9;
                  /* Light background */
                  --white: #ffffff;
                  --gray: #6b7280;
                  --success: #22c55e;
                  --danger: #ef4444;
              }

              * {
                  margin: 0;
                  padding: 0;
                  box-sizing: border-box;
                  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
              }

              body {
                  background: var(--secondary);
                  color: var(--gray);
                  line-height: 1.6;
              }

              /* =========================
   HEADER
========================= */
              .header {
                  background: var(--primary);
                  color: var(--white);
                  padding: 1rem 0;
                  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
              }

              .header .container {
                  width: 90%;
                  max-width: 1100px;
                  margin: 0 auto;
                  display: flex;
                  justify-content: space-between;
                  align-items: center;
              }
              .logo{
                display: flex;
                align-items: center;
              }

              .header .logo h1 {
                  font-size: 1.5rem;
                  font-weight: bold;
              }

              .header .logo p {
                  font-size: 0.9rem;
                  color: #cbd5e1;
              }

              .nav .btn {
                  text-decoration: none;
                  padding: 0.5rem 1rem;
                  background: var(--primary-light);
                  color: var(--white);
                  border-radius: 5px;
                  transition: background 0.3s ease;
              }

              .nav .btn:hover {
                  background: var(--white);
                  color: var(--primary);
              }

              /* =========================
   MAIN FORM
========================= */
              .main {
                  padding: 2rem 0;
              }

              .form-container {
                  background: var(--white);
                  padding: 2rem;
                  border-radius: 10px;
                  max-width: 700px;
                  margin: 0 auto;
                  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
              }

              .form-container h2 {
                  color: var(--primary);
                  margin-bottom: 0.5rem;
              }

              .form-container p {
                  font-size: 0.95rem;
                  margin-bottom: 1.5rem;
              }

              .form-group {
                  margin-bottom: 1.2rem;
              }

              label {
                  display: block;
                  font-weight: 500;
                  margin-bottom: 0.4rem;
                  color: var(--primary);
              }

              /* =========================
   MAIN FORM
========================= */
             main {
            max-width: 800px;
            margin: 2rem auto;
            background: var(--white);
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
              .form-container {
                  background: var(--white);
                  padding: 2rem;
                  border-radius: 10px;
                  max-width: 750px;
                  margin: 0 auto;
                  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
              }

              .form-container h2 {
                  color: var(--primary);
                  margin-bottom: 0.5rem;
              }

              .form-container p {
                  font-size: 0.95rem;
                  margin-bottom: 1.5rem;
              }

              .form-group {
                  margin-bottom: 1.2rem;
              }

              label {
                  display: block;
                  font-weight: 500;
                  margin-bottom: 0.4rem;
                  color: var(--primary);
              }

              .form-control {
                  width: 100%;
                  padding: 0.7rem;
                  border: 1px solid #cbd5e1;
                  border-radius: 6px;
                  outline: none;
                  transition: border 0.3s;
              }

              .form-control:focus {
                  border-color: var(--primary-light);
                  box-shadow: 0 0 4px rgba(59, 130, 246, 0.3);
              }

              textarea.form-control {
                  resize: none;
              }

              .error-message {
                  font-size: 0.8rem;
                  color: var(--danger);
                  margin-top: 0.2rem;
              }

              /* =========================
   CHECKBOX GRID (TEACHER FORM)
========================= */
              #subjectsCheckboxes {
                  display: grid;
                  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
                  gap: 0.6rem;
                  margin-top: 0.6rem;
              }

              #subjectsCheckboxes label {
                  display: flex;
                  align-items: center;
                  background: #f8fafc;
                  padding: 0.5rem;
                  border-radius: 6px;
                  border: 1px solid #e2e8f0;
                  font-size: 0.9rem;
                  cursor: pointer;
                  transition: all 0.2s ease-in-out;
              }

              #subjectsCheckboxes label:hover {
                  background: #eff6ff;
                  border-color: var(--primary-light);
              }

              #subjectsCheckboxes input[type="checkbox"] {
                  margin-right: 0.5rem;
                  accent-color: var(--primary-light);
              }

              /* =========================
   BUTTONS
========================= */
              .btn-secondary {
                  background: var(--primary);
                  color: var(--white);
                  border: none;
                  padding: 0.8rem 1.5rem;
                  border-radius: 6px;
                  cursor: pointer;
                  transition: background 0.3s;
              }

              .btn-secondary:hover {
                  background: var(--primary-light);
              }

              /* =========================
   SUCCESS MESSAGE
========================= */
              #successMessage {
                  border: 1px solid var(--success);
                  background: #ecfdf5;
                  color: #065f46;
                  padding: 1.5rem;
                  border-radius: 8px;
                  text-align: center;
              }

              /* =========================
   FOOTER
========================= */
              .footer {
                  background: var(--primary);
                  color: var(--white);
                  padding: 1rem;
                  text-align: center;
                  margin-top: 2rem;
                  font-size: 0.9rem;
              }

              .alert {
                  padding: 12px 16px;
                  margin-bottom: 15px;
                  border-radius: 8px;
                  font-weight: 500;
                  width: fit-content;
                  transition: opacity 0.5s ease-in-out;
              }

              .alert.success {
                  background-color: #e6ffed;
                  color: #207a36;
                  border: 1px solid #a3f0b2;
              }

              .alert.error {
                  background-color: #ffeaea;
                  color: #b31d1d;
                  border: 1px solid #f0a3a3;
              }
              </style>
          </head>

          <body>
              <header class="header">
                  <div class="container">
                    <div class="hw">
                      <div class="logo">
                        <img src="./GRADIENTHIGH.jpg" alt="" style=" width: 50px; height: 50px;">
                          <h1> GRADIENTHIGH</h1>
                      </div>
                       <p>Assign Class</p>
                       </div>
                      <nav class="nav">
                          <a href="index1.php" class="btn btn-primary">Back to Home</a>
                      </nav>
                  </div>
              </header>
              <main>
                  <div class="form-group">
                      <label>Subjects You Can Teach *</label>




                      <h2>Assign Class & Subject to Teacher</h2>


                      <?php if (isset($_SESSION['message'])): ?>
                      <div class="alert <?= $_SESSION['message']['type'] ?>">
                          <?= $_SESSION['message']['text'] ?>
                      </div>
                      <?php unset($_SESSION['message']); ?>
                      <?php endif; ?>



                      <form method="POST" action="save_assignments.php">
                          <label>Teacher:</label>
                          <select name="teacher_id" required>
                              <option value="">-- Select Teacher --</option>
                              <?php
                                            $teachers = $conn->query("SELECT * FROM teachers ORDER BY full_name ASC");
                                         while ($row = $teachers->fetch_assoc()) {
                                          echo "<option value='{$row['id']}'>" . trim($row['full_name']) . "</option>";
                                         }
                                             ?>
                          </select>
                          <br><br>

                          <label>Class:</label>
                          <select name="class_id" id="class" required>
                              <option value="">-- Select Class --</option>
                              <?php
                                $classes = $conn->query("SELECT id, TRIM(class_name) AS class_name FROM classes WHERE TRIM(class_name) <> '' ORDER BY class_name ASC");
                                      while ($row = $classes->fetch_assoc()) {
                                       $id = htmlspecialchars($row['id']);
                                          $name = htmlspecialchars(trim($row['class_name']));
                                                           echo "<option value='{$id}'>{$name}</option>";
                                          }
                                                          ?>
                          </select>

                          <br><br>

                          <label>Subject:</label>
                          <select name="subject_id" id="subject" required>
                              <option value="">-- Select Subject --</option>
                              <?php
                                                             $subjects = $conn->query("SELECT id, TRIM(subject_name) AS subject_name 
                              FROM subjects 
                              WHERE TRIM(subject_name) <> '' 
                              GROUP BY TRIM(subject_name)
                              ORDER BY subject_name ASC");
                                                     while ($row = $subjects->fetch_assoc()) {
                                                          $id = htmlspecialchars($row['id']);
                                                                 $name = htmlspecialchars($row['subject_name']);
                                                          echo "<option value='{$id}'>{$name}</option>";
                                                                              }
                                                                     ?>
                          </select>

                          <br><br>

                          <div id="streamDiv" style="display:none;">
                              <label>Stream (only for SSS):</label>
                              <select name="stream">
                                  <option value="">-- Select Stream --</option>
                                  <option value="Science">Science</option>
                                  <option value="Art">Art</option>
                                  <option value="Business">Business</option>
                                  <option value="Technology">Technology</option>
                              </select>
                              <br><br>
                          </div>

                          <button type="submit">Assign</button>
                      </form>


                      <hr>

                      <h3>Current Assignments</h3>
                      <table border="1" cellpadding="8">
                          <tr>
                              <th>Teacher</th>
                              <th>Class</th>
                              <th>Subject</th>
                              <th>Stream</th>
                              <th>Action</th>
                          </tr>
                          <?php
    $sql = "SELECT ta.id, t.full_name, c.class_name, s.subject_name, ta.stream 
            FROM teacher_assignments ta
            JOIN teachers t ON ta.teacher_id = t.id
            JOIN classes c ON ta.class_id = c.id
            JOIN subjects s ON ta.subject_id = s.id
            ORDER BY t.full_name ASC";
    $res = $conn->query($sql);

    while ($row = $res->fetch_assoc()) {
        echo "<tr>
                <td>{$row['full_name']}</td>
                <td>{$row['class_name']}</td>
                <td>{$row['subject_name']}</td>
                <td>{$row['stream']}</td>
                <td><a href='delete_assignment.php?id={$row['id']}'>❌ Remove</a></td>
              </tr>";
    }
    ?>
                      </table>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {

    // =========================
    // ✅ Show stream for SSS classes
    // =========================
    function checkStreamVisibility() {
        const className = $('#class option:selected').text().trim().toLowerCase();
        if (
            className.startsWith('ss1') || className.startsWith('ss 1') ||
            className.includes('senior secondary 1') ||
            className.startsWith('ss2') || className.startsWith('ss 2') ||
            className.includes('senior secondary 2') ||
            className.startsWith('ss3') || className.startsWith('ss 3') ||
            className.includes('senior secondary 3')
        ) {
            $('#streamDiv').slideDown(200);
        } else {
            $('#streamDiv').slideUp(200);
        }
    }

    $('#class').on('change', function() {
        checkStreamVisibility();

        const classId = $(this).val();

        if (classId) {
            // ✅ Fetch subjects for this class
            $.getJSON('get_subjects.php', { class_id: classId }, function(data) {
                $('#subject').html('<option value="">-- Select Subject --</option>');
                if (data.length > 0) {
                    $.each(data, function(i, subject) {
                        $('#subject').append(
                            `<option value="${subject.id}">${subject.subject_name}</option>`
                        );
                    });
                } else {
                    $('#subject').append('<option value="">No subjects for this class</option>');
                }
            });
        }
    });

    // =========================
    // ✅ Check if subject is already assigned
    // =========================
    $('#subject').on('change', function() {
        const classId = $('#class').val();
        const subjectId = $(this).val();

        if (classId && subjectId) {
            $.getJSON('check_assignment.php', {
                class_id: classId,
                subject_id: subjectId
            }, function(response) {
                if (response.assigned) {
                    alert(`⚠️ This subject is already assigned to ${response.teacher} for this class.`);
                }
            });
        }
    });

    // ✅ Fade out alerts
    setTimeout(function() {
        $('.alert').fadeOut(800);
    }, 3000);
});
</script>



              </main>

              <footer class="footer">
                  <div class="container">
                      <p>&copy; 2025 GRADIENTHIGH. All rights reserved.</p>
                  </div>
              </footer>
          </body>

          </html>