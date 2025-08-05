<?php
session_start(); // Start the session
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Dashboard</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-image: url("https://www.slidekit.com/wp-content/uploads/2024/02/Google-Slide-Background-Simple.jpg");
            background-size: cover;
            background-position: center;
            background-color: #ccc;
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
            margin-left: 50px;
            padding: 0px;
            margin-bottom: 150px;
        }

        .card {
            width: 200px;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 20px;
            margin: -30PX 60px;
            text-align: center;
            background-color: #fff;
        }

        .card img {
            width: 100px;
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
        <h2>Faculty Dashboard</h2>
    </div>
    <div class="dashboard">
        <div class="profile">
            <?php
            // Start or resume session
            // session_start();

            // Check if username is set in session
            if (isset($_SESSION['username'])) {
                // Database configuration
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "project";

                // Create connection
                $conn = new mysqli($servername, $username, $password, $dbname);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Prepare SQL query to fetch subject name based on username
                $username = $_SESSION['username'];
                $sql = "SELECT subject_name FROM faculty WHERE username = '$username'";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    // Fetch subject name from the result
                    $row = $result->fetch_assoc();
                    $subject_name = $row['subject_name'];

                    // Display faculty profile and welcome message with subject
                    echo "<div style='text-align: center;'>";
                    echo "<img src='profile.jpg' alt='Faculty Profile'>";
                    echo "<p class='welcome'>Welcome, <strong>" . $_SESSION['username'] . "</strong></p>";
                    echo "<p style='font-size: 20px;'>Subject: " . $subject_name . "</p>";
                    echo "</div>";
                } else {
                    // If username not found in database, redirect to login page
                    header("Location: demologin.php");
                    exit();
                }

                // Close database connection
                $conn->close();
            } else {
                // If username is not set in session, redirect to login page
                header("Location: demologin.php");
                exit();
            }
            ?>



            <!-- <img src="profile.jpg" alt="Faculty Profile"> -->
            <!-- <p style="font-size: 32px;">Mrs. Neha Kulkarni</p> Increased text size -->
        </div>
        <div class="logout">
            <a href="index.html"><button>Logout</button></a>
        </div>
        <div class="cards">
            <div class="card">
                <img src="attendance.png" alt="Attendance">
                <button><a href="attendance.html"><b> Mark Attendances</a></b></button>
            </div>
            <div class="card">
                <img src="Notice.png" alt="Announcement">
                <button><a href="Notice1.php"><b> Publish Notices</a></b></button>
            </div>
            <div class="card">
                <img src="exam.png" alt="Exam">
                <button><a href="exampublisher.html"><b> Publish Exam</a></b></button>
            </div>
            <div class="card">
                <img src="assignment.jpeg" alt="Exam">
                <button><a href="fassignment.php"><b> Assignment</a></b></button>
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