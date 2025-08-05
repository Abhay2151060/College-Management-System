<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notice/Announcement Publisher</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-image: url("https://www.slidekit.com/wp-content/uploads/2024/02/Google-Slide-Background-Simple.jpg");
      background-size: cover;
      background-position: center;
      color: #333;
    }

    .header {
      background-color: #343a40;
      color: #fff;
      padding: 20px;
      text-align: center;
    }


    .container {
      position: relative;
      /* Add relative positioning to the container */
      max-width: 600px;
      margin: 20px auto;
      padding: 20px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      margin-top: 75px;
    }

    h1 {
      margin-top: 0;
    }

    form {
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      margin-top: 20px;
      font-weight: bold;
    }

    input[type="text"],
    textarea {
      width: 97%;
      padding: 10px;
      margin-bottom: 15px;
      margin-top: 20px;
      border-radius: 5px;
      border: 1px solid #ccc;
      resize: vertical;
    }

    input[type="submit"] {
      background-color: #004080;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-left: 250px;
    }

    input[type="submit"]:hover {
      background-color: #003366;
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

    .notice {
      background-color: #f9f9f9;
      padding: 15px;
      margin-bottom: 20px;
      border: 6px solid #004080;
      border-radius: 5px;
    }

    .notice h2 {
      margin-top: 0;
      color: #0e0ea7;
      margin-bottom: 10px;
    }

    .notice p {
      margin-bottom: 0;
    }

    /* Style the select dropdown */
    select#faculty {
      width: 250px;
      /* Set width of the select box */
      padding: 10px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 5px;
      appearance: none;
      /* Remove default arrow icon in some browsers */
      -webkit-appearance: none;
      -moz-appearance: none;
      background-color: #fff;
    }

    /* Style the options within the dropdown */
    select#faculty option {
      font-size: 16px;
      padding: 5px;
    }

    /* Style the selected option */
    select#faculty option:checked {
      background-color: #f0f0f0;
      color: #333;
    }
  </style>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

</head>

<body>
  <div class="header">
    <h2>Notice Publisher</h2>
    <button class="back-button" onclick="window.location.href = 'fdashboard.php';">Back</button>
  </div>

  <div class="container">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
      <label for="title">Title Of Notice:</label>
      <input type="text" id="title" name="title" required>

      <label for="content">Notice to Announce</label>
      <textarea id="content" name="content" rows="10" required></textarea>

      <!-- <label for="faculty">Published By:</label> -->
      <select id="faculty" name="faculty" required>
        <option value="" disabled selected>Published By</option>
        <option value="Prof.Pratibha Patil">Prof.Pratibha Patil</option>
        <option value="Prof.Yogesh Kangale">Prof.Yogesh Kangale</option>
        <option value="Prof.Guarav Kharat">Prof.Guarav Kharat</option>
        <option value="Prof.Neha Kulkarni">Prof.Neha Kulkarni</option>
      </select>


      <input type="submit" value="Publish">
    </form>

    <?php
    // Database connection parameters
    $servername = "localhost:3306"; // Change this if your database server is different
    $username = "root"; // Change this to your database username
    $password = ""; // Change this to your database password
    $database = "project"; // Change this to your database name

    // Establish database connection
    $connection = mysqli_connect($servername, $username, $password, $database);

    // Check connection
    if (!$connection) {
      die("Connection failed: " . mysqli_connect_error());
    }

    // Check if form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      // Get form data
      $title = $_POST["title"];
      $content = $_POST["content"];
      $faculty = $_POST["faculty"];

      // Prepare SQL insert statement
      $sql = "INSERT INTO notice (title, content, faculty) VALUES ('$title', '$content', '$faculty')";

      // Execute SQL statement
      if (mysqli_query($connection, $sql)) {
        // Display success message
        echo "<script>alert('Notice published successfully.'); window.location='Notice1.php';</script>";
      } else {
        // Display error message
        echo "Error: " . $sql . "<br>" . mysqli_error($connection);
      }
    }

    // Close database connection
    mysqli_close($connection);
    ?>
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