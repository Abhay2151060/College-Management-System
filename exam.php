<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Exam Schedule</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f2f2f2;
      margin: 0;
      padding: 0;
      background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS-adB59Nk3BMoUfvcmS_lCaZIZo5p8Y-7JsGE9vjAUkvRoOkE3xb7gjXn9XPWG15EZ4-A&usqp=CAU');
      background-size: cover;
      background-position: center;
    }

    .header {
      background-color: #343a40;
      color: #fff;
      padding: 20px;
      text-align: center;
    }

    .container {
      max-width: 800px;
      margin: 44px auto;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      padding: 20px;
      margin-bottom: 60px;
    }

    h1 {
      text-align: center;
      color: #333;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th,
    td {
      padding: 30px;
      text-align: left;
      border-bottom: 3px solid #ddd;
    }

    th {
      background-color: #007bff;
      color: #fff;
      font-weight: bold;
      text-transform: uppercase;
    }

    tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    a {
      color: #007bff;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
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

    .back-button {
      position: absolute;
      top: 40px;
      right: 1400px;
      background-color: #c50202;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .back-button:hover {
      background-color: #f23245;
    }
  </style>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

</head>

<body>
  <div class="header">
    <h2>Attempt Exam </h2>
    <button class="back-button" onclick="window.location.href = 'Sdashboard.php';">Back</button>
  </div>
  <div class="container">
    <h1>Exam Schedule</h1>
    <table>
      <tr>
        <th>Date</th>
        <th>Faculty Name</th>
        <th>Subject</th>
        <th>Exam Time</th>
        <th>Exam Link</th>
      </tr>
      <?php
      // Database connection parameters
      $servername = "localhost:3306"; // Change this if your database server is different
      $username = "root"; // Change this to your database username
      $password = ""; // Change this to your database password
      $database = "project"; // Change this to your database name
      // Create connection
      $conn = new mysqli($servername, $username, $password, $database);

      // Check connection
      if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
      }

      // Select data from the exams table ordered by date in descending order
      $sql = "SELECT * FROM exams ORDER BY id  DESC";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        // Output data of each row
        while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . $row["date"] . "</td>";
          echo "<td>" . $row["faculty_name"] . "</td>";
          echo "<td>" . $row["subject"] . "</td>";
          echo "<td>" . $row["exam_time"] . "</td>";
          echo "<td><a href='" . $row["exam_link"] . "' target='_blank'>Link</a></td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='5'>No results found</td></tr>";
      }
      $conn->close();
      ?>
    </table>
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