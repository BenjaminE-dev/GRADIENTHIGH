<?php
include "_db.php";


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="icon" href="https://public-frontend-cos.metadl.com/mgx/img/favicon.png" type="image/png"> -->
    <title>Teacher Application - GRADIENTHIGH</title>
    <style>
    /* =========================
   GLOBAL STYLES
========================= */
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
                <h1><img src="./GRADIENTHIGH.jpg" alt="">GRADIENTHIGH</h1>
                <p>Teacher Application</p>
            </div>
            <nav class="nav">
                <a href="index.html" class="btn btn-primary">Back to Home</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <div class="form-container">
                <h2 class="text-center mb-3">Teacher Application</h2>
                <p class="text-center mb-3" style="color: var(--gray);">
                    Join our team of dedicated educators at Bright Future Academy
                </p>

                <form action="controller.php" method="POST" enctype="multipart/form-data">


                    <div class="form-group">
                        <label for="fullName">Full Name *</label>
                        <input type="text" id="fullName" name="full_name" class="form-control" required>
                        <div class="error-message" id="fullNameError"></div>
                    </div>

                    <div class="form-group">
                        <label for="gmail">Gmail Address *</label>
                        <input type="email" id="gmail" name="email" class="form-control" required
                            pattern=".*@gmail\.com$">
                        <small style="color: var(--gray);">Must be a Gmail address for login purposes</small>
                        <div class="error-message" id="gmailError"></div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" class="form-control" required>
                        <div class="error-message" id="phoneError"></div>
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
                        <label for="address">Home Address *</label>
                        <textarea id="address" name="address" class="form-control" rows="3" required></textarea>
                        <div class="error-message" id="addressError"></div>
                    </div>

                    <div class="form-group">
                        <label for="qualification">Highest Qualification *</label>
                        <select id="qualification" name="qualification" class="form-control" required>
                            <option value="">Select Qualification</option>
                            <option value="ond">OND</option>
                            <option value="hnd">HND</option>
                            <option value="bachelor">Bachelor's Degree</option>
                            <option value="master">Master's Degree</option>
                            <option value="phd">PhD</option>
                            <option value="other">Other</option>
                        </select>
                        <div class="error-message" id="qualificationError"></div>
                    </div>

                    <div class="form-group">
                        <label for="teachingExperience">Years of Teaching Experience *</label>
                        <select id="teachingExperience" name="teachingExperience" class="form-control" required>
                            <option value="">Select Experience</option>
                            <option value="0-1">0-1 years</option>
                            <option value="2-5">2-5 years</option>
                            <option value="6-10">6-10 years</option>
                            <option value="11-15">11-15 years</option>
                            <option value="16+">16+ years</option>
                        </select>
                        <div class="error-message" id="teachingExperienceError"></div>
                    </div>

                    <div class="form-group">
                        <label>Subjects You Can Teach *</label>
                        <div id="subjectsCheckboxes" name="specialization"
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 0.5rem; margin-top: 0.5rem;">
                            <!-- Primary Subjects -->
                            <div
                                style="grid-column: 1/-1; font-weight: bold; color: var(--dark-blue); margin-top: 1rem;">
                                Primary School Subjects:</div>
                            <label><input type="checkbox" name="subjects[]" value="english-primary"> English
                                Language</label>
                            <label><input type="checkbox" name="subjects[]" value="mathematics-primary">
                                Mathematics</label>
                            <label><input type="checkbox" name="subjects[]" value="basic-science"> Basic Science</label>
                            <label><input type="checkbox" name="subjects[]" value="social-studies"> Social Studies</label>
                            <label><input type="checkbox" name="subjects[]" value="creative-arts"> Creative Arts</label>
                            <label><input type="checkbox" name="subjects[]" value="physical-education"> Physical
                                Education</label>

                            <!-- JSS Subjects -->
                            <div
                                style="grid-column: 1/-1; font-weight: bold; color: var(--dark-blue); margin-top: 1rem;">
                                JSS Subjects:</div>
                            <label><input type="checkbox" name="subjects[]" value="english-jss"> English Language</label>
                            <label><input type="checkbox" name="subjects[]" value="mathematics-jss"> Mathematics</label>
                            <label><input type="checkbox" name="subjects[]" value="basic-science-jss"> Basic
                                Science</label>
                            <label><input type="checkbox" name="subjects[]" value="social-studies-jss"> Social
                                Studies</label>
                            <label><input type="checkbox" name="subjects[]" value="business-studies"> Business
                                Studies</label>
                            <label><input type="checkbox" name="subjects[]" value="computer-studies"> Computer
                                Studies</label>
                            <label><input type="checkbox" name="subjects[]" value="french"> French</label>

                            <!-- SSS Science Stream -->
                            <div
                                style="grid-column: 1/-1; font-weight: bold; color: var(--dark-blue); margin-top: 1rem;">
                                SSS Science Stream:</div>
                            <label><input type="checkbox" name="subjects[]" value="physics"> Physics</label>
                            <label><input type="checkbox" name="subjects[]" value="chemistry"> Chemistry</label>
                            <label><input type="checkbox" name="subjects[]" value="biology"> Biology</label>
                            <label><input type="checkbox" name="subjects[]" value="mathematics-sss"> Mathematics</label>
                            <label><input type="checkbox" name="subjects[]" value="english-sss"> English Language</label>
                            <label><input type="checkbox" name="subjects[]" value="further-mathematics"> Further
                                Mathematics</label>

                            <!-- SSS Technology Stream -->
                            <div
                                style="grid-column: 1/-1; font-weight: bold; color: var(--dark-blue); margin-top: 1rem;">
                                SSS Technology Stream:</div>
                            <label><input type="checkbox" name="subjects[]" value="technical-drawing"> Technical
                                Drawing</label>
                            <label><input type="checkbox" name="subjects[]" value="computer-science"> Computer
                                Science</label>
                            <label><input type="checkbox" name="subjects[]" value="data-processing"> Data
                                Processing</label>
                            <label><input type="checkbox" name="subjects[]" value="electronics"> Electronics</label>

                            <!-- SSS Business Stream -->
                            <div
                                style="grid-column: 1/-1; font-weight: bold; color: var(--dark-blue); margin-top: 1rem;">
                                SSS Business Stream:</div>
                            <label><input type="checkbox" name="subjects[]" value="accounting"> Accounting</label>
                            <label><input type="checkbox" name="subjects[]" value="economics"> Economics</label>
                            <label><input type="checkbox" name="subjects[]" value="commerce"> Commerce</label>
                            <label><input type="checkbox" name="subjects[]" value="government"> Government</label>

                            <!-- SSS Arts Stream -->
                            <div
                                style="grid-column: 1/-1; font-weight: bold; color: var(--dark-blue); margin-top: 1rem;">
                                SSS Arts Stream:</div>
                            <label><input type="checkbox" name="subjects[]" value="literature"> Literature in
                                English</label>
                            <label><input type="checkbox" name="subjects[]" value="history"> History</label>
                            <label><input type="checkbox" name="subjects[]" value="geography"> Geography</label>
                            <label><input type="checkbox" name="subjects[]" value="crs"> Christian Religious
                                Studies</label>
                            <label><input type="checkbox" name="subjects[]" value="fine-arts"> Fine Arts</label>
                        </div>
                        <div class="error-message" id="subjectsError"></div>
                    </div>

                    <div class="form-group">
                        <label for="previousSchools">Previous Schools/Experience</label>
                        <textarea id="previousSchools" name="previousSchools" class="form-control" rows="3"
                            placeholder="List your previous teaching experience and schools"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="whyTeach">Why do you want to teach at Bright Future Academy?</label>
                        <textarea id="whyTeach" name="whyTeach" class="form-control" rows="3"
                            placeholder="Tell us about your motivation and goals"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="additionalInfo">Additional Information</label>
                        <textarea id="additionalInfo" name="additionalInfo" class="form-control" rows="2"
                            placeholder="Any additional information you'd like to share"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" name="specialization" class="form-control" placeholder="Enter your specialization"
 required>
                    </div>

                    <div class="form-group">
    <label for="photo">Upload Your Photo *</label>
    <input type="file" id="photo" name="photo" class="form-control" accept="image/*" required>
    <small style="color: var(--gray); font-size: 0.85rem;">Only JPG, PNG, or JPEG (max 2MB)</small>
</div>


                    <div class="form-group text-center">
                        <!-- <button type="submit" class="btn btn-secondary" id="submitBtn">
                            Submit Application
                        </button> -->
                        <button type="submit" name="teacher_apply" class="btn btn-secondary">Apply as Teacher</button>

                    </div>
                </form>

                <div id="successMessage" class="hidden"
                    style="text-align: center; padding: 2rem; background: #d1fae5; color: #065f46; border-radius: 8px; margin-top: 2rem;">
                    <h3>Application Submitted Successfully!</h3>
                    <p>Thank you for your application. You will receive an email notification once your application has
                        been reviewed.</p>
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
        const form = document.getElementById('teacherApplicationForm');

        function validateForm() {
            let valid = true;

            // Required fields
            ['fullName', 'gmail', 'phone', 'dateOfBirth', 'gender', 'address', 'qualification',
                'teachingExperience'
            ]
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

            // Gmail validation
            const gmail = document.getElementById('gmail');
            const gmailError = document.getElementById('gmailError');
            if (gmail && !/^[\w-.]+@gmail\.com$/.test(gmail.value)) {
                gmailError.textContent = 'Must be a valid Gmail address';
                valid = false;
            }

            // Subject selection validation
            const subjectsChecked = document.querySelectorAll('input[name="subjects"]:checked');
            const subjectsError = document.getElementById('subjectsError');
            if (subjectsChecked.length === 0) {
                subjectsError.textContent = 'Select at least one subject';
                valid = false;
            } else {
                subjectsError.textContent = '';
            }

            return valid;
        }
    });
    </script>

</html>