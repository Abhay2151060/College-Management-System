<?php
session_start(); // Start the session
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS-adB59Nk3BMoUfvcmS_lCaZIZo5p8Y-7JsGE9vjAUkvRoOkE3xb7gjXn9XPWG15EZ4-A&usqp=CAU');
            background-size: cover;
            background-position: center;
            /* background-color: #ccc; */
            background-repeat: no-repeat;

        }

        .header {
            background-color: #343a40;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .dashboard {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            height: 90vh;
            padding: 10px;
        }

        .profile {
            margin-bottom: auto;
            display: flex;
            /* Added to align items in a row */
            align-items: center;
            /* Added to center align items vertically */
        }

        .welcome {
            font-size: 32px;
            font-family: 'Times New Roman', Times, serif;
            font-weight: bold;
            color: black;
            /* background-color: black; */
            margin-left: auto;
            /* Pushes the welcome message to the right */
        }

        .profile img {
            width: 150px;
            border-radius: 50%;
            margin-right: 10px;

            /* Added margin for spacing */
        }

        .profile p {
            font-size: 24px;
            /* Increased text size */
            color: black;
            /* Set text color to white */
        }

        .logout {
            margin-top: auto;
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .logout a {
            text-decoration: none;
            /* Remove underline */
        }

        .logout button {
            padding: 10px 20px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            /* transition: background-color 0.3s; */
            margin-top: 24px;
            margin-right: 10px;
        }

        .logout button:hover {
            background-color: #c82333;
        }

        .cards {
            display: flex;
            justify-content: center;
            /* Align cards in the center horizontally */
            margin-left: -25px;
            padding: 0px;
            margin-bottom: 200px;
        }

        .card {
            width: 180px;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 5px;
            margin: -30PX 40px;
            text-align: center;
            background-color: #fff;
        }

        .card img {
            width: 111px;
            margin-bottom: 10px;
        }

        .card button {
            margin-top: 20px;
            padding: 8px 16px;
            background-color: #2ccce4;
            color: rgb(251, 250, 250);
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .card button:hover {
            background-color: #bcc166;
            color: #040202;
        }

        /* Footer styles */
        footer {
            background-color: #343a40;
            color: #fff;
            padding: 10px 0;
            text-align: center;
            margin-bottom: -100px
        }

        .footer-content {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .contact-info,
        .social-media {
            flex: 1;
            padding: 0 20px;
            margin-bottom: 20px;
        }

        .contact-info h5,
        .social-media h5 {
            color: #ffc107;
        }

        .contact-info p {
            margin-bottom: 10px;
        }

        .social-media a {
            color: #fff;
            font-size: 24px;
            margin-right: 15px;
            transition: color 0.3s ease;
        }

        .social-media a:hover {
            color: #ffc107;
        }

        hr {
            border-color: #fff;
            margin: 20px 0;
        }

        .copyright {
            font-size: 18px;
        }
    </style>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

</head>

<body>
    <div class="header">
        <h2>Student Dashboard</h2>
    </div>
    <div class="dashboard">
        <div class="profile">
            <?php
            // Check if username is set in session
            if (isset($_SESSION['username'])) {
                echo "<img src='profile.jpg' alt='Faculty Profile'>";
                echo "<p class='welcome'>Welcome, " . $_SESSION['username'] . "</p>";
            } else {
                // If username is not set, redirect to login page
                header("Location: demologin.php");
                exit();
            }
            ?>
            <!-- <img src="profile.jpg" alt="Faculty Profile"> -->
            <!-- <p style="font-size: 32px;">Yash Chauhan</p> Increased text size -->
        </div>
        <div class="logout">
            <a href="index.html"><button>Logout</button></a>
        </div>
        <div class="cards">
            <div class="card">
                <img src="attendance.png" alt="Attendance">
                <button><b>View Attendance</b></button>
            </div>
            <div class="card">
                <img src="Timetable.png" alt="Announcement">
                <button><a href="timetable.html"><b>View TimeTablet</b></a></button>
            </div>
            <div class="card">
                <img src="assignment.jpeg" alt="Assignment">
                <button><a href="sassignment.php"><b>Assignment</b></a></button>
            </div>
            <div class="card">
                <img src="library.png" alt="library">
                <button><a href="http://mesnightcollege.kopykitab.com/"><b>library</b></a></button>
            </div>
            <div class="card">
                <img src="Inbox.jpeg" alt="Attendance">
                <button><a href="inbox.html"><b>View Inbox</a></b></button>
            </div>
            <div class="card">
                <img src="exam.png" alt="Exam">
                <button><a href="exam.php"><b>Attempt Exam</a></b></button>
            </div>
        </div>
    </div>
    <footer>
        <div class="footer-content">
            <div class="contact-info">
                <h5>Contact Us</h5>
                <p>Email: infoimcc@mespune.in</p>
                <p>Phone: +91 20-25466271</p>
            </div>
            <div class="social-media">
                <h5>Follow Us</h5>
                <a href="https://www.facebook.com/messeniorcollege" target="_blank"><i class="bx bxl-facebook"></i></a>
                <a href="https://www.instagram.com/messeniorcollege" target="_blank"><i class="bx bxl-instagram"></i></a>
            </div>
        </div>
        <hr />
        <p class="copyright">
            &copy; 2024 MES's Senior College, Pune | BBA, BBA(CA), BBA(IB)
        </p>
    </footer>
</body>

</html>