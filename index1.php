<?php 
include '_db.php'; 
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GRADIENTHIGH SCHOOL PORTAL</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #fdfeff;
            color: #003366;
        }

        body {
            overflow-x: hidden;
        }

        img {
            width: 7rem;
            height: 5rem;
            border-radius: 2rem;
            margin-left: 2rem;
        }

        nav {
            display: flex;
            flex-direction: column;
            /* align-items: center; */
            min-height: 10rem;
            /* background-image: linear-gradient(rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.45)), url(./nav\ background.jpg); */
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            width: 102%;
            margin-left: -1rem;
            margin-top: -0.5rem;
            /* border: 2px solid red; */
        }

        .upContent {
            display: flex;
        }

        .logo {
            margin-top: 1rem;
            display: flex;
        }
        .logo img{
            margin-top: -2rem;
        }

        nav ul {
            display: flex;
            gap: 2rem;
            list-style: none;
            margin-left: 12rem;
        }

        nav a {
            text-decoration: none;
            color: rgb(238, 236, 236);
        }

        .content {
            display: flex;
            /* align-items: center; */
            margin-top: 0rem;
            margin-left: 3rem;
        }
        .content ul li:hover{
            color: rgb(17, 57, 105);
        }

        .content button {
            width: 3rem;
            height: 2rem;
            margin-left: 18rem;
            background-color: rgba(128, 128, 128, 0.589);
            border: 1px solid rgba(128, 128, 128, 0.452);
        }

        .downContent {
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-top: 2rem;
        }

        .downContent p{
             margin-top: 1.5rem;
        }
        h1 {
            font-size: xx-large;
            background-color: transparent;
            color: rgba(5, 41, 70, 1);
        }

        p {
            color: white;
            margin-top: -1rem;
            font-size: large;
        }


        h2 {
            background-color: transparent;
            color: white;
            font-size: 2.1rem;
            margin-top: 4.5rem;
        }

        p {
            margin-top: -0.5rem;
            font-size: 1rem;
        }

        .btn1,
        .btn2,
        .btn3 {
            width: 8rem;
            height: 2.5rem;
            background-color: transparent;
            color: white;
            border: 1px solid white;
        }

        .btn2 {
            margin-top: -0.1rem;
        }

        .container {
            /* border: 2px solid #ff0000; */
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .container h1 {
            font-size: 2.9rem;
            background-color: transparent;
            color: black;
        }

        .container p {
            background-color: transparent;
            color: black;
            line-height: 1.5rem;
            font-size: 1.1rem;
        }

        .container img {
            width: 27rem;
            height: 24rem;
            margin-top: 4.5rem;
            margin-left: -2rem;
        }

        .i {
            position: relative;
            position: absolute;
            top: 55rem;
            left: 2rem;
            font-size: 1.3rem;
        }

        .content1 {
            /* border: 2px solid red; */
            width: 50%;
            height: 20rem;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .content1 h1 {
            color: black;
            font-size: 2.5rem;
            margin-top: 6rem;
        }

        .content1 p {
            color: black;
            font-size: 1.1rem;
        }

        .cont1 {
            display: flex;
            /* justify-content: center;*/
            flex-direction: row;
            align-items: center;
            text-align: center;
        }

        .cont1 h1 {
            margin-bottom: 2rem;
        }

        .show img {
            width: 40rem;
            height: 20rem;
            margin-left: 2rem;
            margin-top: 0rem;
        }

        .cont2 {
            display: flex;
            margin-top: 4rem;
        }

        .cont2 img {
            width: 24rem;
            height: 22rem;
            border-radius: 0.5rem;
            margin-left: 2rem;
        }

        .cont2 h2 {
            background-color: transparent;
            color: black;
            text-align: center;
            margin-bottom: 2rem;
            font-size: 3rem;
        }

        .cont2 p {
            background-color: transparent;
            color: black;
            font-size: 1.2rem;
            text-align: center;
        }

        .bttn {
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .bttn button {
            width: 16rem;
            height: 3rem;
            border: 1px solid white;
            color: white;
            font-size: 1.1rem;
            background-color: rgba(182, 13, 13, 0.856);
        }

        .d-flex {
            display: flex;
            margin-top: 4rem;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-left: 8rem;
        }

        .card2 {
            height: 20rem !important;
        }

        .card1 {
            margin-left: 2rem !important;
        }

        .card1 h5 {
            color: black !important;
            font-size: x-large !important;
        }

        .card1 p {
            color: black !important;
            font-size: 1rem !important;
        }

        .card1 img {
            border-radius: 0px !important;
        }

        .carousel-item img {
            width: 30rem !important;
            height: 30rem !important;
            margin-left: -5rem !important;
        }

        .col-md-7 {
            margin-left: 2rem;
        }

        .col-md-7 h2 {
            color: black;
            margin-bottom: 2rem;
            font-size: 3rem;
            margin-left: -7rem;
        }

        .col-md-7 p {
            font-size: 1.1rem !important;
        }

        .g p {
            margin-left: -7rem !important;
        }

        .col-md-7 button {
            width: 16rem;
            height: 3rem;
            border: 2px solid rgba(182, 13, 13, 0.856);
            background-color: white;
            color: rgba(182, 13, 13, 0.856);
        }

        .life {
            font-size: 4.5rem;
        }

        .container1 h2 {
            color: white;
            font-size: larger;
        }

        .container1 {
            justify-content: flex-start;
            align-items: flex-start;
            text-align: start;
            margin-left: 1rem;
            margin-top: -9rem;
        }

        .ii {
            position: relative;
            position: absolute;
            top: 170rem;
            left: 65.7rem;
            font-size: 1.1rem;
        }

        .cont3 {
            width: 100%;
            max-width: 900px;
            height: 400px;
            justify-content: center;
            align-items: center;
            margin: 2rem auto;
        }

        iframe {
            width: 100%;
            height: 100%;
            margin-left: 0rem;
        }

        footer {
            background-color: #004080 !important;
            color: white !important;
            width: 102%;
            margin-left: 0rem;
        }

        @media screen and (max-width: 400px) {
            img {
                width: 3rem;
                height: 3rem;
                border-radius: 1rem;
                margin-left: 0.1rem;
            }

            nav ul {
                gap: 0.5rem;
                margin-left: -1.6rem;
                font-size: 0.6rem;
                justify-content: center;
                text-align: center;
            }

            nav {
                margin-left: 0rem;
                width: 120%;
            }

            h1 {
                font-size: large;
                margin-left: -5rem;
            }

            .downContent p {
                color: white;
                margin-top: -1rem;
                font-size: small;
                margin-left: -6rem;
            }

            .content button {
                width: 2rem;
                height: 2rem;
                margin-left: 0.3rem;
            }

            .buttons {
                display: flex;
                justify-content: center;
                align-items: center;
                margin-left: -3.5rem;
                margin-top: 1rem;
                gap: 0rem;
            }

            .btnn1 {
                /* border: 2px solid red; */
                width: 7.5rem;
                height: 10rem;
                text-align: center;
                margin-top: 1rem;
                margin-left: -1.1rem;
            }

            .btnn1 h2 {
                font-size: small;
            }

            .btnn1 p {
                font-size: smaller;
            }

            .btnn1:hover {
                background: linear-gradient(rgba(182, 13, 13, 0.856), rgba(0, 0, 0, 0.788));
            }

            .btnn1:hover h2 {
                transform: translateY(-0.6rem);
            }

            .btnn1:hover p {
                transform: translateY(0.6rem);
            }

            .btnn2 {
                /* border: 2px solid red; */
                width: 7.5rem;
                height: 10rem;
                text-align: center;
                margin-top: 1rem;
                margin-left: 0.1rem;
            }

            .btnn2 h2 {
                font-size: small;
            }

            .btnn2 p {
                font-size: smaller;
            }

            .btnn2:hover {
                background: linear-gradient(rgba(182, 13, 13, 0.856), rgba(0, 0, 0, 0.788));
            }

            .btnn2:hover h2 {
                transform: translateY(-0.6rem);
            }

            .btnn2:hover p {
                transform: translateY(0.6rem);
            }

            .btnn3 {
                /* border: 2px solid red; */
                width: 7.5rem;
                height: 10rem;
                text-align: center;
                margin-top: 1rem;
                margin-left: 0.1rem;
            }

            .btnn3 h2 {
                font-size: small;
            }

            .btnn3 p {
                font-size: smaller;
            }

            .btnn3:hover {
                background: linear-gradient(rgba(182, 13, 13, 0.856), rgba(0, 0, 0, 0.788));
            }

            .btnn3:hover h2 {
                transform: translateY(-0.6rem);
            }

            .btnn3:hover p {
                transform: translateY(0.6rem);
            }

            .container img {
                width: 14rem;
                height: 18rem;
                margin-top: -0.5rem;
                margin-left: -1.5rem;
            }

            .container p {
                /* background-color: transparent;
            color: black; */
                line-height: 1.5rem;
                font-size: 0.8rem;
            }

            .i {
                position: relative;
                position: absolute;
                top: 33.3rem;
                left: 0.5rem;
                font-size: 0.8rem;
                font-weight: bolder;
            }

            .container h1 {
                font-size: 0.9rem;
                font-weight: bolder;
                margin-left: 1rem;
                background-color: transparent;
                color: black;

            }

            .cont1 {
                display: flex;
                /* justify-content: center;*/
                flex-direction: row;
                align-items: center;
                text-align: center;
            }

            .cont1 h1 {
                margin-bottom: 2rem;
                font-size: 1rem;
                margin-top: 0.5rem;
                margin-left: 1rem;
                font-weight: bolder;
            }

            .cont1 p {
                font-size: 0.8rem;
                text-align: center;
                line-height: 1.5rem;
            }

            .cont2 {
                flex-direction: column;
            }

            .cont2 img {
                width: 23rem;
                height: 12rem;
                margin-left: 0.2rem;
                margin-top: -3rem;
            }

            .fi {

                margin-top: 5rem;
            }

            .cont2 h2 {
                font-size: 1rem;
                font-weight: bolder;
                text-align: center;
                margin-top: 1rem;
            }

            .cont2 p {
                font-size: 0.8rem;
                justify-content: center;
                text-align: center;
                margin-left: 0rem;
                line-height: 1.5rem;
                margin-top: -1.5rem;
            }

            .cont2 button {
                width: 13rem;
                /* margin-top: rem; */
            }


            .d-flex {
                flex-direction: column;
                /* border: 2px solid red; */
                margin-left: 0rem;
            }

            /* .d-flex h2{
                font-size: 1rem;
                font-weight: bolder;
                margin-top: -1rem;
                margin-left: -8rem;
                text-align: center;
            }

            .d-flex p{
                font-size: 0.8rem;
            } */
            .show img {
                width: 13rem;
                height: 10rem;
                margin-left: 2rem;
                margin-top: 0rem;
            }

            .carousel-item img {
                width: 10rem !important;
                height: 10rem !important;
                margin-left: -7.8rem !important;
            }

            .carousel-control-prev {
                display: none;
            }

            .carousel-control-next {
                display: none;
            }

            .col-md-7 {
                margin-left: 2rem;
            }

            .col-md-7 h2 {
                color: black;
                margin-top: 0rem;
                font-size: 1rem;
                font-weight: bolder;
                margin-left: 0.02rem;
                /* text-align: center; */
            }

            .col-md-7 p {
                font-size: 0.8rem !important;
                text-align: center !important;
                margin-top: -1rem;
                margin-left: -2.3rem;
            }

            /* .g p {
                margin-left: rem !important;
            } */

            .col-md-7 button {
                width: 13rem;
                height: 3rem;
                border: 2px solid rgba(182, 13, 13, 0.856);
                background-color: white;
                color: rgba(182, 13, 13, 0.856);
                margin-left: -2rem;
            }

            .carousel-item img {
                width: 19rem !important;
                height: 15rem !important;
                margin-left: 0rem !important;
                margin-top: 2rem !important;
            }

            /* .copy{
            font-size: 1rem !important;
        }
        .display{
            font-size: 1rem !important;
        } */

            /* footer {
              background-color: #004080 !important;
            color: white !important;
            width: 100% !important;
            height: 10rem !important;
            margin-left: 0rem;
            font-size: 1rem !important;
            
        } */
        }

        header {
            background: #4b88eb;
            color: #77b0e6;
            text-align: center;
            padding: 20px;
        }

        header h1 {
            margin: 0;
            font-size: 2.2em;
        }

        nav {
            margin-top: 15px;
        }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
        }

        .hero {
            text-align: center;
            padding: 50px 20px;
        }

        .hero h2 {
            color: #003366;
            font-size: 2em;
            margin-bottom: 20px;
        }

        .buttons {
            margin-top: 30px;
        }

        .buttons a {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 12px 25px;
            margin: 10px;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .buttons a:hover {
            background: #0056b3;
        }

        footer {
            background: #003366;
            color: white;
            text-align: center;
            padding: 75px;
            margin-top: 40px;
        }

        .conta {
            display: flex;
            gap: 2rem;
            margin-top: 4rem;
            margin-bottom: 4rem;
            /* border: 2px solid red; */
            justify-content: center;
            align-items: center;
            text-align: center;
        }
    </style>
</head>

<body>
    <header>
        <!-- <h1>Welcome to Blue & White High School</h1> -->
        <nav data-aos="fade-down">
            <div class="upContent">
                <div class="logo">
                    <img src="./GRADIENTHIGH.jpg" alt="" >
                    <h1 style=" color: white;  margin-top: -1rem; margin-left: 1rem;">GRADIENTHIGH</h1>
                </div>
                <div class="content">
                    <ul>
                        <a href="./index1.php">
                            <li>HOME</li>
                        </a>
                        <!-- <a href="./login1.html">
                            <li>LOGIN</li>
                        </a> -->
                        <!-- <a href="./studentloginpage.html">
                            <li>STUDENT LOGIN</li> -->
                        </a>
                        <a href="#">
                            <li>ABOUT US</li>
                        </a>
                        <a href="#">
                            <li>CONTACT US</li>
                        </a>
                        <a href="./event.php">
                            <li>EVENTS</li>
                        </a>
                    </ul>
                    <!-- <div class="btn">
                        <button data-mdb-collapse-init class="con navbar-toggler" type="button"
                            data-mdb-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <i class="fas fa-bars ii"></i>
                        </button>
                    </div> -->
                </div>
            </div>
            <div class="downContent">
                <h1><i>WELCOME TO GRADIENTHIGH</i></h1>
                <p>FROM GRIT TO GREAT</p>
            </div>
            <!-- <div class="buttons">
            <div class="btnn1">
                <h2>Student Life</h2>
                <p>Life on the High</p>
            </div>
            <div class="btnn2">
                <h2>Admissions</h2>
                <p>Resources for Admission</p>
            </div>
            <div class="btnn3">
                <h2>Alumni</h2>
                <p>Resources for Alumni</p>
            </div>
        </div> -->
        </nav>
    </header>

    <section class="hero">
        <h2>Building Brighter Futures Together</h2>
        <p style="color: black;">Apply now as a student or teacher, or log in to access your dashboard.</p>
        <div class="buttons">
            <a href="./index.php">Apply as Student</a>
            <a href="./index.php">Apply as Teacher</a>
            <a href="./login.php">Login</a>
        </div>
    </section>



    <section>
        <div class="container" data-aos="fade-up">
            <div class="col-md-3">
                <img src="./BEST_TROPHY-removebg-preview (1).png" alt="">
                <div class="i">THE BEST SCHOOL FOR 2024</div>
            </div>
            <div class="col-md-8">
                <h1>
                    “MUST WATCH BOARDING SCHOOL”
                </h1>
                <p style="color: black;">
                    GRADIENTHIGH is honored to be featured as a “Must Watch Boarding School” in the latest issue of K12
                    Digest®. This prestigious recognition highlights our innovative approach to education, our
                    commitment to fostering leadership and resilience, and the unique opportunities we provide for young
                    men to thrive academically, athletically, and personally.
                </p>
            </div>
        </div>
        <div class="cont1" data-aos="fade-right">
            <div class=" col-md-6 content1">
                <h1>Trinity of Values</h1>
                <p style="color: black;">South Kent School prepares young men to succeed in college and thrive as
                    thoughtful and engaged
                    citizens in a rapidly changing and intensely competitive world.</p>
            </div>
            <div class="col-md-6 show">
                <img src="./tv8uwvwi.png" alt="">
            </div>
        </div>
        <div class="cont2" data-aos="fade-left">
            <div class="col-md-4">
                <img src="./academics1.png" alt="">
            </div>
            <div class="col-md-4">
                <h2>Academics</h2>
                <p style="color: black;">At GRADIENTHIGH, we strive to inspire the forward-thinking minds of future
                    generations.</p>
                <div class="bttn">
                    <button>Academics Overview</button>
                </div>
            </div>
            <div class="col-md-4 fi">
                <img src="./robotics1.png" alt="">
            </div>
        </div>
        <div class="d-flex" data-aos="zoom-in">

            <div class="col-md-7" style="margin-left: -4rem;">
                <h2>Application Guidance</h2>
                <p style="color: black; margin-left: -5rem;">Embark on your educational journey with GRADIENTHIGH's
                    comprehensive application guidance. <br> Our experienced team is here to assist you in completing
                    your admission forms, ensuring that you present <br> your best self to the admissions committee. We
                    provide personalized support that caters to your individual needs, <br> making the application
                    process straightforward and stress-free.</p>
                <!-- <div class="bttn">
                    <button> Overview</button>
                </div> -->
            </div>


            <div class="carouselExampleInterval">
                <img src="./Life2.jpg" alt=""
                    style=" width: 25rem; height: 25rem; border-radius: none; margin-left: 1rem;">
            </div>

        </div>
        <div class="d-flex" data-aos="zoom-in">
             <div class="carouselExampleInterval">
                <img src="./admin.jpeg" alt=""
                    style=" width: 25rem; height: 25rem; border-radius: none; margin-left: -9rem; margin-right: 7rem;">
            </div>

            <div class="col-md-7 g">
                <h2 class="life">Admin Review Process</h2>
                <p style=" color: black;  margin-left: 6rem;" >Experience the integrity of GRADIENTHIGH's thorough admin review process. Our
                    dedicated admissions <br> team carefully evaluates each application, considering the unique strengths and
                    aspirations of every student. <br> We are committed to making fair and informed decisions, ensuring that
                    each applicant receives the attention their <br>application deserves.</p>
                <!-- <div class="bttn">
                    <button> Overview</button>
                </div> -->
            </div>
        </div>

        <div class="d-flex" data-aos="zoom-in">

            <div class="col-md-7" style="margin-left: -4rem;">
                <h2>Login Access</h2>
                <p style="color: black; margin-left: -5rem;">Upon acceptance, All accepted aplicant gain exclusive access to our
                    online portal. <br>This platform provides essential resources and information to help you transition
                    smoothly into the  <br>GRADIENTHIGH community.Your login will be your gateway to a wealth of educational experiences.</p>
                <!-- <div class="bttn">
                    <button> Overview</button>
                </div> -->
            </div>


            <div class="carouselExampleInterval">
                <img src="./student login.jpeg" alt=""
                    style=" width: 25rem; height: 25rem; border-radius: none; margin-left: 10rem;">
            </div>

        </div>
        <div class="cont3" data-aos="fade-up">
            <iframe src="https://www.youtube.com/embed/FStZCwZNluA" frameborder="0" allowfullscreen></iframe>
        </div>

        <div class="conta">
            <div>
                <h2 style="color: black;">About Us</h2>
                <p style="color: black;">At GRADIENTHIGH, we understand the significance of a supportive educational
                    environment in fostering
                    student growth and achievement. Our platform is designed to provide a seamless and elegant
                    experience for prospective students as they navigate the admissions process. With a focus on
                    accessibility and user-friendly features, we aim to empower students to take their first steps
                    towards a bright academic future.</p>

                <!-- <div>
                        <img src="./" alt="">
                    </div> -->
            </div>
            <div>
                <h2 style="color: black;">Our Mission</h2>
                <p style="color: black;">Our mission at GRADIENTHIGH is to facilitate a transparent and efficient
                    admission process that
                    celebrates the potential of every student. We are dedicated to reviewing applications with care and
                    providing timely feedback, ensuring that each applicant feels valued and informed. By combining
                    innovation with a commitment to excellence, we strive to create an enriching educational journey for
                    all accepted students.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 GRADIENTHIGH. All rights reserved.</p>
    </footer>



    <!-- 
    <script src="https://cdn.jsdelivr.net/npm/mdb-ui-kit@9.0.0/js/mdb.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 2000,
            once: false
        }); -->
    </script>



    <!-- <footer>
        <p>&copy; 2025 Blue & White High School. All rights reserved.</p>
    </footer> -->
</body>

</html>