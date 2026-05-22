       <?php
include "_db.php";
$events = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

       <!DOCTYPE html>
       <html lang="en">

       <head>
           <meta charset="UTF-8">
           <meta name="viewport" content="width=device-width, initial-scale=1.0">
           <title>Document</title>
           <style>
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

           header {
               background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
               color: var(--white);
               padding: 1rem 0;
               box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1);
               width: 99.49vw;
               margin-left: -0.5rem;
               margin-top: -1rem;
           }

           header .container {
               display: flex;
               justify-content: space-between;
               align-items: center;
           }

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
               margin-right: 1rem;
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

           .event {
               margin-top: 2rem;
               background-color: white;
               width: 90%;
           }

           main {
               min-height: calc(100vh - 240px);
               display: flex;
               justify-content: space-between;
           }

           .logo h1 {
               font-size: 1.8rem;
               margin-bottom: 0.2rem;
           }

           .logo p {
               font-size: 0.9rem;
               opacity: 0.9;
               margin-left: 3rem;
           }

           /* <style> */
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
           /* .header {
            background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
            color: var(--white);
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(37, 99, 235, 0.1);
        } */

           /* .header .container {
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

        Navigation
        .nav {
            display: flex;
            gap: 1rem;
        } */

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
               margin-top: -3rem;
           }

           .hero p {
               font-size: 1.2rem;
               color: var(--gray);
               margin-bottom: 3rem;
               margin-left: -25rem;
               margin-top: -1rem;
           }

           /* Application Cards */
           .application-cards {
               display: grid;
               grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
               gap: 1rem;
               margin-top: 3rem;
           }

           .card {
               background: var(--white);
               padding: 2rem;
               width: 22rem;
               height: 37rem;
               border-radius: 12px;
               box-shadow: 0 4px 20px rgba(37, 100, 235, 0.25);
               transition: transform 0.3s ease, box-shadow 0.3s ease;
               text-align: left;
               margin-left: 7rem;
           }

           .II {
               margin-left: 13rem;
           }

           .III {
               margin-left: 19rem;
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

           /* 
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
        } */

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

           .events-container {
               display: flex;
               flex-wrap: wrap;
               /* allows multiple rows */
               gap: 9.5rem;
               /* space between cards */
               justify-content: flex-start;
               align-items: stretch;
               /* make all cards in a row the same height */
               margin-top: 2rem;
               margin-left: 7rem;
           }

           .event-card {
               background: var(--white);
               padding: 2rem;
               border-radius: 12px;
               box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
               transition: transform 0.3s ease, box-shadow 0.3s ease;
               min-width: 280px;
               max-width: 320px;
               flex: 1 1 calc(33.333% - 1.5rem);
               /* 3 per row on desktop */
               display: flex;
               flex-direction: column;
               /* so content can expand evenly */
           }


           .event-card:hover {
               transform: translateY(-5px);
               box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
           }

           .event-card h3 {
               color: var(--dark-blue);
               margin-bottom: 0.5rem;
               font-size: 1.3rem;
           }

           .event-card .date {
               color: var(--primary-blue);
               font-weight: 600;
               margin-bottom: 0.5rem;
           }

           .event-card .desc {
               color: var(--gray);
           }


           /* Responsive Design */
           @media (max-width: 768px) {
               header {
                   width: 103vw;
               }

               .header .container {
                   flex-direction: column;
                   gap: 1rem;
               }

               .hero h2 {
                   font-size: 2rem;
                   /* margin-left: 2rem !important; */
               }

               .hero p {
                   font-size: 1.2rem;
                   color: var(--gray);
                   margin-bottom: 3rem;
                   margin-left: 0rem;
                   margin-top: -1rem;
               }

               .application-cards {
                   grid-template-columns: 1fr;
                   margin-left: -7rem;
               }

               .card {
                   background: var(--white);
                   padding: 2rem;
                   width: 22rem;
                   height: 27rem;
               }

               .II {
                   margin-left: 7rem;
               }

               .III {
                   margin-left: 7rem;
               }

               .info-grid {
                   grid-template-columns: 1fr;
               }
           }
           </style>
       </head>

       <body>
           <header>
               <div class="container">
                   <div class="logo">
                       <h1><img src="" alt=""> GRADIANTHIGH</h1>
                       <p>Excellence in Education</p>
                   </div>
                   <nav class="nav">
                       <a href="login.html" class="btn btn-primary">Login</a>
                   </nav>
               </div>
           </header>
           <main class="main">


               <div class="events-container">
                   <?php if ($events->num_rows > 0): ?>
                   <?php while ($row = $events->fetch_assoc()): ?>
                   <div class="event-card">
                       <h3><?= htmlspecialchars($row['title']) ?></h3>
                       <p class="date">📅 <?= htmlspecialchars($row['event_date']) ?></p>
                       <p class="desc"><?= htmlspecialchars($row['description']) ?></p>
                   </div>
                   <?php endwhile; ?>
                   <?php else: ?>
                   <p>No approved events yet.</p>
                   <?php endif; ?>
               </div>




               <!-- <section class="info-section">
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
        </section> -->
           </main>

           <footer class="footer">
               <div class="con">
                   <p>&copy; 2025 GRADIANTHIGH. All rights reserved.</p>
               </div>
           </footer>

           <script>
           const event = [];
           const ITEMS_PER_PAGE = 9;
           let currentPage = 1;
           let filtered = event.sliced();
           </script>
       </body>

       </html>