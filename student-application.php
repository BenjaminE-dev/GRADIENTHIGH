<?php
include "_db.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="#" type="image/png">
    <title>Student Application - GRADIENTHIGH</title>
   <style>
    /* =========================
   GLOBAL STYLES
========================= */
:root {
  --primary: #1e3a8a;   /* Deep blue */
  --primary-light: #3b82f6; /* Bright blue */
  --secondary: #f1f5f9; /* Light background */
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
  color: var(--success-dark);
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

/* =========================
   UTILITIES
========================= */
.text-center {
  text-align: center;
}

.mb-3 {
  margin-bottom: 1rem;
}

.hidden {
  display: none;
}

   </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1><img src="./GRADIENTHIGH.jpg" alt=""> GRADIENTHIGH</h1>
                <p>Student Application</p>
            </div>
            <nav class="nav">
                <a href="index1.php" class="btn btn-primary">Back to Home</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <div class="form-container">
                <h2 class="text-center mb-3">Student Admission Application</h2>
                <p class="text-center mb-3" style="color: var(--gray);">
                    Fill out this form to apply for admission to Bright Future Academy
                </p>

                <form action="controller.php" method="POST">
                    <div class="form-group"> 
                        <label for="fullName">Full Name *</label>
                        <input type="text" id="fullName" name="full_name" class="form-control" required>
                        <div class="error-message" id="fullNameError"></div>
                    </div>

                    <div class="form-group">
                        <label for="dateOfBirth">Date of Birth *</label>
                        <input type="date" id="dateOfBirth" name="dob" class="form-control" required>
                        <div class="error-message" id="dateOfBirthError"></div>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" class="form-control" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                        <div class="error-message" id="genderError"></div>
                    </div>

                    <div class="form-group">
                        <label for="parentName">Parent/Guardian Name *</label>
                        <input type="text" id="parentName" name="parentName" class="form-control" required>
                        <div class="error-message" id="parentNameError"></div>
                    </div>

                    <div class="form-group">
                        <label for="parentPhone">Parent/Guardian Phone *</label>
                        <input type="tel" id="parentPhone" name="phone" class="form-control" required>
                        <div class="error-message" id="parentPhoneError"></div>
                    </div>

                    <div class="form-group">
                        <label for="parentEmail">Parent/Guardian Email *</label>
                        <input type="email" id="parentEmail" name="email" class="form-control" required>
                        <div class="error-message" id="parentEmailError"></div>
                    </div>

                    <div class="form-group">
                        <label for="address">Home Address *</label>
                        <textarea id="address" name="address" class="form-control" rows="3" required></textarea>
                        <div class="error-message" id="addressError"></div>
                    </div>

                    <div class="form-group">
                        <label for="schoolLevel">School Level *</label>
                        <select id="schoolLevel" name="schoolLevel" class="form-control" required>
                            <option value="">Select School Level</option>
                            <option value="primary">Pre Nursery School</option>
                            <option value="primary">Nursery School</option>
                            <option value="primary">Primary School</option>
                            <option value="jss">Junior Secondary School (JSS)</option>
                            <option value="sss">Senior Secondary School (SSS)</option>
                        </select>
                        <div class="error-message" id="schoolLevelError"></div>
                    </div>

                    <div class="form-group" id="classLevelGroup">
                        <label for="classLevel">Class Level *</label>
                        <select id="classLevel" name="desired_class" class="form-control" required>
                            <option value="">Select Class Level</option>
                             <option value="PN">Pre Nursery</option>
                            <option value="N1">Nursery 1 (NS1)</option>
                             <option value="N2">Nursery 2 (NS2)</option>
                              <option value="N3">Nursery 3 (NS3)</option>
                            <!-- <option value="primary 1">Primary School</option> -->
                            <option value="PR1">Primary School 1 (PS1)</option>
                            <option value="PR2">Primary School 2 (PS2)</option>
                            <option value="PR3">Primary School 3 (PS3)</option>
                            <option value="PR4">Primary School 4 (PS4)</option>
                            <option value="PR5">Primary School 5 (PS5)</option>
                            <!-- <option value="jss">Junior Secondary School (JSS)</option> -->
                             <option value="JSS1">Junior Secondary School 1 (JSS1)</option>
                              <option value="JSS2">Junior Secondary School 2 (JSS2)</option>
                               <option value="JSS3">Junior Secondary School 3 (JSS3)</option>
                               <option value="Senior Secondary 1 (Science)">Senior Secondary School 1 (SSS1)</option>
                               <option value="Senior Secondary 1 (Technology)">Senior Secondary School 1 (SSS1)</option>
                               <option value="Senior Secondary 1 (Business)">Senior Secondary School 1 (SSS1)</option>
                            <option value="Senior Secondary 1 (Arts)">Senior Secondary School 1 (SSS1)</option>
                            <option value="Senior Secondary 2 (Science)">Senior Secondary School 2 (SSS2)</option>
                            <option value="Senior Secondary 2 (Technology)">Senior Secondary School 2 (SSS2)</option>
                            <option value="Senior Secondary 2 (Business)">Senior Secondary School 2 (SSS2)</option>
                            <option value="Senior Secondary 2 (Arts)">Senior Secondary School 2 (SSS2)</option>
                            <option value="Senior Secondary 3 (Science)">Senior Secondary School 3 (SSS3)</option>
                            <option value="Senior Secondary 3 (Technology)">Senior Secondary School 3 (SSS3)</option>
                            <option value="Senior Secondary 3 (Business)">Senior Secondary School 3 (SSS3)</option>
                            <option value="Senior Secondary 3 (Arts)">Senior Secondary School 3 (SSS3)</option>
                        </select>
                        <div class="error-message" id="classLevelError"></div>
                    </div>

                    <div class="form-group hidden" id="streamGroup">
                        <label for="stream">Stream (For SSS Only) *</label>
                        <select id="stream" name="stream" class="form-control">
                            <option value="">Select Stream</option>
                            <option value="science">Science</option>
                            <option value="technology">Technology</option>
                            <option value="business">Business</option>
                            <option value="arts">Arts</option>
                        </select>
                        <div class="error-message" id="streamError"></div>
                    </div>

                    <div class="form-group">
                        <label for="previousSchool">Previous School (if any)</label>
                        <input type="text" id="previousSchool" name="previousSchool" class="form-control">
                    </div>

                    <div class="form-group">
                        <label for="medicalConditions">Medical Conditions/Allergies</label>
                        <textarea id="medicalConditions" name="medicalConditions" class="form-control" rows="2" placeholder="Please list any medical conditions or allergies we should be aware of"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="additionalInfo">Additional Information</label>
                        <textarea id="additionalInfo" name="additionalInfo" class="form-control" rows="3" placeholder="Any additional information you'd like to share"></textarea>
                    </div>

                    <div class="form-group text-center">
                        <!-- <button type="submit" class="btn btn-secondary" id="submitBtn">
                            Submit Application
                        </button> -->
                        <button type="submit" name="student_apply" class="btn btn-secondary">Apply as Student</button>

                    </div>
                </form>

                <div id="successMessage" class="hidden" style="text-align: center; padding: 2rem; background: #d1fae5; color: #065f46; border-radius: 8px; margin-top: 2rem;">
                    <h3>Application Submitted Successfully!</h3>
                    <p>Thank you for your application. You will receive an email notification once your application has been reviewed.</p>
                    <p><strong>Application ID:</strong> <span id="applicationId"></span></p>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 GRADIENTHIGH. All rights reserved.</p>
        </div>
    </footer>

   <script>
    document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('studentApplicationForm');
    const successMessage = document.getElementById('successMessage');

    function validateForm() {
        let valid = true;
        // Simple validation for required fields
        ['fullName', 'dateOfBirth', 'gender', 'parentName', 'parentPhone', 'parentEmail', 'address', 'schoolLevel', 'classLevel']
            .forEach(id => {
                const input = document.getElementById(id);
                const error = document.getElementById(id + 'Error');
                if (input && input.value.trim() === '') {
                    error.textContent = 'This field is required';
                    valid = false;
                } else if (error) {
                    error.textContent = '';
                }
            });
        // Email format check
        const email = document.getElementById('parentEmail');
        const emailError = document.getElementById('parentEmailError');
        if (email && !/^[\w-.]+@([\w-]+\.)+[\w-]{2,4}$/.test(email.value)) {
            emailError.textContent = 'Invalid email address';
            valid = false;
        }
        return valid;
    }
});
   </script>
</body>
</html>