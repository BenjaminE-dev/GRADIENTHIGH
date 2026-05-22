<?php 
include '_db.php'; 
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="icon" href="https://public-frontend-cos.metadl.com/mgx/img/favicon.png" type="image/png"> -->
    <title>GRADIENTHIGH - School Management System</title>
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
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="logo">
                <h1><img src="./GRADIENTHIGH.jpg" alt=""> GRADIANTHIGH</h1>
                <p>Excellence in Education</p>
            </div>
            <nav class="nav">
                <a href="login.php" class="btn btn-primary">Login</a>
            </nav>
        </div>
    </header>

    <main class="main">
        <section class="hero">
            <div class="container">
                <h2>Welcome to Our School Management System</h2>
                <p>Join our academic community - Apply as a student or teacher</p>
                
                <div class="application-cards">
                    <div class="card">
                        <div class="card-icon">👨‍🎓</div>
                        <h3>Student Application</h3>
                        <p>Apply for admission to Primary, Junior Secondary, or Senior Secondary School</p>
                        <ul class="features">
                            <li>Primary School (Classes 1-5)</li>
                            <li>Junior Secondary (JSS 1-3)</li>
                            <li>Senior Secondary (SSS 1-3)</li>
                            <li>Specialized Streams: Science, Technology, Business, Arts</li>
                        </ul>
                        <a href="student-application.php" class="btn btn-secondary">Apply as Student</a>
                    </div>
                    
                    <div class="card">
                        <div class="card-icon">👩‍🏫</div>
                        <h3>Teacher Application</h3>
                        <p>Join our dedicated team of educators and make a difference</p>
                        <ul class="features">
                            <li>Competitive Salary</li>
                            <li>Professional Development</li>
                            <li>Modern Teaching Tools</li>
                            <li>Supportive Environment</li>
                        </ul>
                        <a href="teacher-application.php" class="btn btn-secondary">Apply as Teacher</a>
                    </div>

                    <div class="card">
                        <div class="card-icon">👩‍🏫</div>
                        <h3> View Application Details</h3>
                        <p>Join our dedicated team of educators and make a difference</p>
                         <a href="./check-status.php" class="btn btn-secondary">Check Status</a>
                        <!-- <input type="text" placeholder="INPUT YOUR FULNAME HERE"> -->
                        <!-- <a href="teacher-application.html" class="btn btn-secondary">Apply as Teacher</a> -->
                    </div>
                      <div class="form-group" id="studentLoginFields" style="display: none;">
                        <label for="matricNumber">FULLNAME *</label>
                        <input type="text" id="matricNumber" name="matricNumber" class="form-control" placeholder="e.g., BFA/2024/001">
                        <div class="error-message" id="matricNumberError"></div>
                    <!-- </div>
                      <div class="form-group" id="studentLoginFields" style="display: none;">
                        <label for="matricNumber"> FULLNAME *</label>
                        <input type="text" id="matricNumber" name="matricNumber" class="form-control" placeholder="e.g., BFA/2024/001">
                        <div class="error-message" id="matricNumberError"></div>
                    </div> -->
                </div>
            </div>
        </section>

        <section class="info-section">
            <div class="container">
                <div class="info-grid">
                    <div class="info-item">
                        <h4>📚 Academic Excellence</h4>
                        <p>Comprehensive curriculum designed for holistic development</p>
                    </div>
                    <div class="info-item">
                        <h4>🏆 Achievement Focus</h4>
                        <p>Track progress with our advanced result management system</p>
                    </div>
                    <div class="info-item">
                        <h4>🌐 Modern Technology</h4>
                        <p>Digital learning environment with online access to resources</p>
                    </div>
                    <div class="info-item">
                        <h4>👥 Community</h4>
                        <p>Strong partnership between students, teachers, and parents</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 GRADIANTHIGH. All rights reserved.</p>
        </div>
    </footer>


      
   
</body>
</html>