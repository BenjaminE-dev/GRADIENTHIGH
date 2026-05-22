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

    .i{
        margin-left: -1rem;
    }
        
           /* Modal styling */
    .modal {
      display: block;
      position: fixed;
      z-index: 1;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background: white;
      padding: 65px;
      border-radius: 8px;
      width: 400px;
      text-align: center;
    }

    .modal-content h2 {
      margin-top: 0;
      text-align: center;
    }

    .modal-content input {
      width: 95%;
      padding: 8px;
      margin: 5px 0;
    }

    .close {
      float: right;
      font-size: 20px;
      cursor: pointer;
      color: red;
    }
    </style>
</head>
<body>
   <header>
        <h1><img src="./GRADIENTHIGH.jpg" alt="">GRADIENTHIGH-Admin Dashboard</h1>
    </header>

    <nav>
        <a href="admin-dashboard.php?applications"><button class="tab-btn "data-tab="applications">Applications</button></a>
        <a href="admin-dashboard.php?event"><button class="tab-btn" data-tab="events">Events</button></a>
        <a href="admin-dashboard.php?timetables"> <button class="tab-btn" data-tab="timetables">Timetables</button></a>
        <a href="admin-dashboard.php?students"><button class="tab-btn active" data-tab="students">Students</button></a>
        <a href="admin-dashboard.php?results"> <button class="tab-btn" data-tab="results">Results</button></a>
        <a href="admin-dashboard.php?teachers"><button class="tab-btn i" data-tab="teachers">Teachers</button></a>
    </nav>
    
    <main>
       <div class="hero">
            <div id="studentModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h2>Add New Student</h2>
      <h1>STUDENT INFORMATION</h1>
      <input type="text" id="admission" placeholder="Admission No">
      <input type="text" id="name" placeholder="Full Name">
      <input type="text" id="age" placeholder="Age">
      <input type="text" id="gender" placeholder="Gender">
      <input type="file" id="photo" accept="image/*">

      <!-- Hidden field for class (auto-filled by page) -->
      <input type="hidden" id="className" value="Pre-Nursery">

      <h1>PARENT/GUARDIAN INFORMATION</h1>
      <input type="text" id="parentName" placeholder="Parent Full Name">
      <input type="text" id="parentPhone" placeholder="Parent Phone No">
      <input type="text" id="parentEmail" placeholder="Parent Email">

      <button class="btn" onclick="addStudent()">Save Student</button>
    </div>
  </div>
        </div>
    </main>

    <script>
         function openModal() {
      document.getElementById("studentModal").style.display = "flex";
    }
    function closeModal() {
      document.getElementById("studentModal").style.display = "none";
    }
    </script>
</body>
</html>