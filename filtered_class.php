<?php
session_start();
require_once "_db.php";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background: #f4f4f4;
    }

    header {
        background: #007bff;
        color: #fff;
        padding: 15px;
        text-align: center;
    }

    nav {
        display: flex;
        background: #333;
    }

    nav a {
        padding: 0px;
        margin-left: -1rem;


    }

    nav button {
        flex: 1;
        padding: 14px;
        color: white;
        background: #333;
        border: none;
        cursor: pointer;
        width: 15.2rem;
        gap: 6rem;
    }

    nav button.active {
        background: #007bff;
    }

    .i {
        margin-left: -1rem;
    }

    .tab-content {
        display: none;
        padding: 20px;
        background: white;
        margin: 10px;
        border-radius: 5px;
    }

    .tab-content.active {
        display: block;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th,
    td {
        padding: 10px;
        border: 1px solid #ccc;
    }

    .btn {
        padding: 6px 12px;
        border: none;
        cursor: pointer;
        border-radius: 3px;
    }

    .btn-primary {
        background: #007bff;
        color: white;
    }

    .btn-success {
        background: #28a745;
        color: white;
    }

    .btn-danger {
        background: #dc3545;
        color: white;
    }

    .btn-secondary {
        background: #6c757d;
        color: white;
    }

    .hidden {
        display: none;
    }

    /* Modal Background */
    .modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 999;
    }

    /* Hidden state */
    .hidden {
        display: none !important;
    }

    /* Modal Box */
    .modal-content {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        width: 400px;
        max-width: 90%;
        box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.3);
        animation: fadeIn 0.3s ease-in-out;
    }

    .modal-content input {
        width: 100%;
        height: 3rem;
        margin: 8px 0;
        box-sizing: border-box;
    }

    .modal-content textarea {
        width: 100%;
        height: 5rem;
        margin: 8px 0;
        box-sizing: border-box;
    }

    /* .modal-content button{
    margin-top: 10px;
    margin-left: auto;
    display: flex;
    width: 4rem;
    height: 2rem;
} */

    /* <style> */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 1rem;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 8px;
        text-align: left;
    }

    th {
        background: #f5f5f5;
    }

    .filters {
        margin-bottom: 1rem;
    }

    .filters input,
    .filters select {
        margin-right: 10px;
        padding: 5px;
    }

    .btn-success {
        background: green;
        color: white;
        border: none;
        padding: 5px 10px;
    }

    .btn-danger {
        background: red;
        color: white;
        border: none;
        padding: 5px 10px;
    }



    /* Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    thead button {
        width: 5rem;
        height: 1.5rem;
        margin-top: 00rem;
        margin-left: 2rem;
        background-color: blue;
        color: white;
        border: none;
    }

 
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  inset: 0;
  background: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
  padding: 20px;
}

.modal-content {
  background: #fff;
  padding: 25px;
  border-radius: 12px;
  width: 90%;
  max-width: 700px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 0 20px rgba(0,0,0,0.3);
  animation: fadeIn 0.3s ease;
  text-align: center;
   margin-top: -2rem;
}

.modal-content h1 {
  text-align: center;
  color: #007bff;
  margin-bottom: 1rem;
  font-size: 1.5rem;
}

.details-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.details-grid label {
  font-weight: 600;
  color: #444;
  display: block;
}

.details-grid h3 {
  font-weight: 400;
  color: #333;
  /* margin: 1px 0 0 0; */
  margin-top: 0.3rem;
  font-size: 0.95rem;
}

.btn {
  background: #007bff;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 0.95rem;
  display: block;
  margin: 0 auto;
  margin-left: 20rem;
}
.btn1 {
  background: #007bff;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 0.95rem;
  display: block;
  margin: 0 auto;
  margin-left: 17rem;
}
.btn2 {
  background: #007bff;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 0.95rem;
  display: block;
  margin: 0 auto;
  margin-right: 6rem;
}

.btn:hover {
  background: #0056b3;
}

@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}

    .modal-content h1 {
        margin-top: -3rem;
        text-align: center;
        font-size: x-large;
    }

    .modal-content h2 {
        margin-top: 0rem;
        text-align: center;
        font-size: x-large;
    }

    label {
        color: black;
        font-weight: 500;
        margin-bottom: 2rem;

    }

    .close {
        float: right;
        font-size: 20px;
        cursor: pointer;
        color: red;
    }

    .i {
        /* margin-left: -1rem; */
        /* border: 2px solid red; */
        width: 50%;
        margin-left: -1rem;
        height: 5rem;
    }

    .ii {
        margin-left: 12rem;
        margin-top: -5rem;
        width: 50%;
        /* border: 2px solid red; */
    }

    .iii {
        margin-top: 1rem;
        margin-left: -1rem;
        width: 50%;
        /* border: 2px solid red; */

    }

    .iv {
        margin-left: 12rem;
        margin-top: -5rem;
        width: 50%;
        /* border: 2px solid red; */
    }

    .v {
        margin-left: 6.5rem;
        /* border: 2px solid red; */
        width: 50%;
    }

    .vi {
        margin-left: -1rem;
        /* border: 2px solid red; */
        width: 50%;
        margin-top: 0rem;
    }

    .vii {
        margin-left: 12rem;
        margin-top: -5rem;
        /* border: 2px solid red; */
        width: 50%;
    }

    .viii {
        margin-left: 6.5rem;
        /* border: 2px solid red; */
        width: 50%;
    }

    /* .modal-content button {
        margin-top: 1rem;
        height: 3rem;
        width: 5rem;
        color: rgba(255, 255, 255, 0.699);
        background-color: rgb(4, 4, 228);
        border: none;
        border-radius: 10px;
        justify-content: center;
        margin-left: -2rem;
    } */
    </style>
</head>

<body>
    <?php 
// ✅ Get students
$filterClass = isset($_GET['class']) ? clean($_GET['class']) : null;
if ($filterClass) {
    $students = $conn->query("SELECT * FROM students WHERE class_level = '$filterClass' ORDER BY full_name ASC");
} else {
    $students = false; // no query, no students
}
// $stu = $students->fetch_assoc()

// $id= $_SESSION['user']['id'];
// $sql= "SELECT * FROM  applications WHERE id = $id";
//  $result = $conn->query($sql);
//  $user = $result -> fetch_assoc();
?>
    <header>
        <h1><img src="./GRADIENTHIGH.jpg" alt="">GRADIENTHIGH-Admin Dashboard</h1>
    </header>

    <nav>
        <a href="admin-dashboard.php?applications"><button class="tab-btn "
                data-tab="applications">Applications</button></a>
        <a href="admin-dashboard.php?event"><button class="tab-btn" data-tab="events">Events</button></a>
        <a href="admin-dashboard.php?timetables"> <button class="tab-btn" data-tab="timetables">Timetables</button></a>
        <a href="admin-dashboard.php?students"><button class="tab-btn active" data-tab="students">Students</button></a>
        <a href="admin-dashboard.php?results"> <button class="tab-btn" data-tab="results">Results</button></a>
        <a href="admin-dashboard.php?teachers"><button class="tab-btn " data-tab="teachers">Teachers</button></a>
    </nav>
    <div class="hero">

        <h2>Class List</h2>
        <table>
            <thead>
                <tr>
                    <th>GRADES</th>
                    <th>Matric No</th>
                    <th>Class</th>
                    <th>Action</th>
                </tr>

            <tbody>
                <?php if ($filterClass && $students && $students->num_rows > 0): ?>
                <?php while ($stu = $students->fetch_assoc()): ?>

                <tr>
                    <td><?= htmlspecialchars($stu['full_name']) ?></td>
                    <td><?= htmlspecialchars($stu['matric_number']) ?></td>
                    <td><?= htmlspecialchars($stu['class_level']) ?></td>

                    <td>
                        <!-- <a href="filtered_class.php?id=" onclick="openModal()" class="btn btn-primary"> -->
                        <button class="btn btn-primary view-btn" data-matric="<?= $stu['matric_number'] ?>">View</button>


                        <!-- </a> -->
                    </td>
                </tr>
                <?php endwhile; ?>
                <?php elseif ($filterClass): ?>
                <tr>
                    <td colspan="4">No students found in this class.</td>
                </tr>
                <?php else: ?>
                <tr>
                    <td colspan="4">Please select a class to view students.</td>
                </tr>
                <?php endif; ?>
            </tbody>


            </thead>
        </table>
    </div>

   <div id="studentModal" class="modal">
  <div class="modal-content">
    <h1 id="modalTitle">STUDENT INFORMATION</h1>

    <!-- Student photo -->
    <div style="text-align:center; margin-bottom:1rem;">
      <img id="studentPhoto" src="placeholder.jpg" alt="Student Photo"
           style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:2px solid #007bff;">

      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <form id="photoUploadForm" enctype="multipart/form-data" style="margin-top:1rem;">
          <input type="file" name="photo" id="photoInput" accept="image/*" style="margin-bottom:0.5rem;">
          <input type="hidden" name="matric_number" id="photoMatric">
          <button type="submit" class="btn1 btn-primary">Upload Photo</button>
        </form>
      <?php endif; ?>
    </div>

    <div class="details-grid">
      <div><label>Matric Number:</label> <h3 id="matric_number">-</h3></div>
      <div><label>Full Name:</label> <h3 id="full_name">-</h3></div>
      <div><label>Email:</label> <h3 id="email">-</h3></div>
      <div><label>Phone:</label> <h3 id="phone_no">-</h3></div>
      <div><label>Date of Birth:</label> <h3 id="DOB">-</h3></div>
      <div><label>Gender:</label> <h3 id="gender">-</h3></div>
      <div><label>Class:</label> <h3 id="desired_class">-</h3></div>
      <div>
  <label>Stream:</label> 
  <h3 id="stream">-</h3>
  <a id="assignLink" href="assign_student_class.php">
    <button type="button" class="btn2 btn-primary">Assign Class</button>
  </a>
</div>

      <!-- <div><label>Specialization:</label> <h3 id="specialization">-</h3></div> -->
      <!-- <div><label>Subject:</label> <h3 id="subject">-</h3></div> -->
      <div><label>Status:</label> <h3 id="status">-</h3></div>
      <!-- <div><label>Previous Schools:</label> <h3 id="previousSchools">-</h3></div> -->
      <!-- <div><label>Why Teach:</label> <h3 id="whyTeach">-</h3></div> -->
      <!-- <div><label>Additional Info:</label> <h3 id="additionalInfo">-</h3></div> -->
    </div>

    <button class="btn" onclick="closeModal()">Close</button>
  </div>
</div>



</body>
<script>
// ----------------- TAB NAVIGATION -----------------
document.querySelectorAll(".tab-btn").forEach(button => {
  button.addEventListener("click", () => {
    const tabId = button.dataset.tab;

    document.querySelectorAll(".tab-btn").forEach(btn =>
      btn.classList.remove("active")
    );
    document.querySelectorAll(".tab-content").forEach(tab =>
      tab.classList.remove("active")
    );

    button.classList.add("active");
    document.getElementById(tabId)?.classList.add("active");
  });
});

// ----------------- VIEW STUDENT DETAILS -----------------
document.querySelectorAll(".view-btn").forEach(button => {
  button.addEventListener("click", function() {
    const matric = this.dataset.matric;
    const modal = document.getElementById("studentModal");
    modal.style.display = "flex";

    // Clear old values
    modal.querySelectorAll("h3").forEach(el => el.textContent = "-");

    fetch(`get_admission_details.php?matric=${encodeURIComponent(matric)}`)
      .then(res => res.json())
      .then(data => {
        if (data.error) {
          alert(data.error);
          return;
        }

        // ✅ Fill in modal data
        
        document.getElementById("matric_number").textContent = data.matric_number || "-";
        document.getElementById("full_name").textContent = data.full_name || "-";
        document.getElementById("email").textContent = data.email || "-";
        document.getElementById("phone_no").textContent = data.phone_no || "-";
        document.getElementById("DOB").textContent = data.DOB || "-";
        document.getElementById("gender").textContent = data.gender || "-";
        document.getElementById("desired_class").textContent = data.desired_class || "-";
        document.getElementById("stream").textContent = data.stream || "-";
        document.getElementById("status").textContent = data.status || "-";

        // ✅ Update photo
        const photoEl = document.getElementById("studentPhoto");
        photoEl.src = data.photo && data.photo.trim() !== "" ? data.photo : "placeholder.jpg";

        // ✅ Allow admin to upload photo
        document.getElementById("photoMatric").value = data.matric_number;

        // ✅ Set "Assign Class" button link dynamically (INSIDE the .then block)
        document.getElementById("assignLink").href = 
          `assign_student_class.php?matric=${encodeURIComponent(data.matric_number)}&name=${encodeURIComponent(data.full_name)}&class=${encodeURIComponent(data.desired_class)}`;
      })
      .catch(err => {
        console.error("Error fetching student info:", err);
        alert("Error loading student info.");
      });
  });
});

// ----------------- CLOSE MODAL -----------------
function closeModal() {
  document.getElementById("studentModal").style.display = "none";
}
</script>



</html>