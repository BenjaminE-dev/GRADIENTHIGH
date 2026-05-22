<?php
include "_db.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="#" type="image/png">
    <title>Login - GRADIENTHIGH</title>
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

    /* Main Content */
    .main {
        min-height: calc(100vh - 120px);
    }

    /* Forms */
    .form-container {
        max-width: 400px;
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

    .text-center {
        text-align: center;
    }

    .mt-3 {
        margin-top: 1.5rem;
    }

    .hidden {
        display: none;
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
    }
    </style>
</head>

<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1><img src="./GRADIENTHIGH.jpg" alt="">GRADIENTHIGH</h1>
                <p>Login Portal</p>
            </div>
            <nav class="nav">
                <a href="index.php" class="btn btn-primary">Back to Home</a>
            </nav>
        </div>
    </header>
    <style>
        .red{
            color:red;
        }
    </style>

    <main class="main">
        <div class="container">
      

            <div class="form-container">
                     <div style="font-weight:900">
    <?php
    if (isset($_SESSION['error'])) {
        echo '<p class="red">' . $_SESSION['error'] . '</p>';
        unset($_SESSION['error']); 
    }
    ?>
</div>
                <h2 class="text-center mb-3">Login</h2>
                <p class="text-center mb-3" style="color: var(--gray);">
                    Access your dashboard
                </p>

          <form method="POST" action="route.php">
    <div class="form-group">
        <label for="userType">Login As *</label>
        <select id="userType" name="role" class="form-control" required>
            <option value="">Select User Type</option>
            <option value="student">Student</option>
            <option value="teacher">Teacher</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <!-- Student -->
    <div class="form-group" id="studentLoginFields" style="display:none;">
        <label for="matricNumber">Matric Number *</label>
        <input type="text" id="matricNumber" name="username" class="form-control"
            placeholder="e.g., 2025/JSS1/0001">
    </div>

    <!-- Teacher -->
    <div class="form-group" id="teacherLoginFields" style="display:none;">
        <label for="teacherCode">Teacher Code *</label>
        <input type="text" id="teacherCode" name="teacher" class="form-control"
            placeholder="e.g., TCH-001">
    </div>

    <!-- Admin -->
    <div class="form-group" id="adminLoginFields" style="display:none;">
        <label for="adminUsername">Admin Username *</label>
        <input type="text" id="adminUsername" name="admin_u" class="form-control" placeholder="admin">
    </div>

    <!-- Password (for admin only) -->
    <div class="form-group" id="passwordField" style="display:none;">
        <label for="password">Password *</label>
        <input type="password" id="password" name="password" class="form-control">
    </div>

    <div class="form-group text-center">
        <button type="submit" name="login" class="btn btn-secondary">Login</button>
    </div>
</form>

<script>
    const roleSelect = document.getElementById('userType');
    const studentFields = document.getElementById('studentLoginFields');
    const teacherFields = document.getElementById('teacherLoginFields');
    const adminFields = document.getElementById('adminLoginFields');
    const passwordField = document.getElementById('passwordField');

    const matricInput = document.getElementById('matricNumber');
    const teacherInput = document.getElementById('teacherCode');
    const adminInput = document.getElementById('adminUsername');
    const passwordInput = document.getElementById('password');

    roleSelect.addEventListener('change', function () {
        // hide all
        studentFields.style.display = 'none';
        teacherFields.style.display = 'none';
        adminFields.style.display = 'none';
        passwordField.style.display = 'none';

        // clear all inputs
        matricInput.value = '';
        teacherInput.value = '';
        adminInput.value = '';
        passwordInput.value = '';

        // show based on selected role
        if (this.value === 'student') {
            studentFields.style.display = 'block';
        } else if (this.value === 'teacher') {
            teacherFields.style.display = 'block';
        } else if (this.value === 'admin') {
            adminFields.style.display = 'block';
            passwordField.style.display = 'block';
        }
    });
</script>




                <div class="text-center mt-3">
                    <p style="color: var(--gray); font-size: 0.9rem;">
                        Don't have an account?
                        <a href="student-application.php" style="color: var(--primary-blue);">Apply as Student</a> |
                        <a href="teacher-application.php" style="color: var(--primary-blue);">Apply as Teacher</a>
                    </p>
                </div>

                <div id="loginError" class="hidden"
                    style="text-align: center; padding: 1rem; background: #fee2e2; color: #991b1b; border-radius: 8px; margin-top: 1rem;">
                    <p id="loginErrorMessage"></p>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 GRADIENTHIGH. All rights reserved.</p>
        </div>
    </footer>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const userTypeSelect = document.getElementById('userType');
        if (userTypeSelect) {
            userTypeSelect.addEventListener('change', function() {
                showLoginFields(this.value);
            });
        }

        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', handleLogin);
        }
    });

    function showLoginFields(userType) {
        // Hide all login fields
        const studentFields = document.getElementById('studentLoginFields');
        const teacherFields = document.getElementById('teacherLoginFields');
        const adminFields = document.getElementById('adminLoginFields');
        const passwordField = document.getElementById('passwordField');

        if (studentFields) studentFields.style.display = 'none';
        if (teacherFields) teacherFields.style.display = 'none';
        if (adminFields) adminFields.style.display = 'none';
        if (passwordField) passwordField.style.display = 'none';

        // Show relevant fields
        if (userType === 'student') {
            if (studentFields) studentFields.style.display = 'block';
        } else if (userType === 'teacher') {
            if (teacherFields) teacherFields.style.display = 'block';
            if (passwordField) passwordField.style.display = 'block';
        } else if (userType === 'admin') {
            if (adminFields) adminFields.style.display = 'block';
            if (passwordField) passwordField.style.display = 'block';
        }
    }


    function showLoginError(message) {
        const errorDiv = document.getElementById('loginError');
        const errorMessage = document.getElementById('loginErrorMessage');
        if (errorDiv && errorMessage) {
            errorMessage.textContent = message;
            errorDiv.classList.remove('hidden');
        }
    }
    </script>
</body>

</html>