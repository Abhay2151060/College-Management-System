<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Assignments</title>
  <style>
    /* CSS styles for the page */
    body {
      font-family: Arial, sans-serif;
      /* background-color: #f9f9f9; */
      background-image: url("https://www.slidekit.com/wp-content/uploads/2024/02/Google-Slide-Background-Simple.jpg");
      background-size: cover;
      background-position: center;
      margin: 0;
      padding: 0;
    }

    .header {
      background-color: #343a40;
      color: #fff;
      padding: 20px;
      text-align: center;
    }

    main {
      max-width: 800px;
      margin: 0 auto;
      padding: 20px;
    }

    h1,
    h2,
    h3 {
      color: #007bff;
      text-align: center;
    }

    .assignment {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      background-color: #fff;
    }

    form {
      margin-top: 20px;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      background-color: #f8f9fa;
    }

    /* CSS for the input[type="file"] element */
    input[type="file"] {
      margin-bottom: 10px;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
      background-color: #f8f9fa;
      color: #333;
      font-size: 16px;
      transition: border-color 0.3s ease;
    }

    /* Styling for the input[type="file"] on hover */
    input[type="file"]:hover {
      border-color: #007bff;
    }

    /* Styling for the input[type="file"] on focus */
    input[type="file"]:focus {
      outline: none;
      border-color: #007bff;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    button {
      padding: 10px 20px;
      background-color: #007bff;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-left: 5px;
    }

    button:hover {
      background-color: #0056b3;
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
    <h2>Publish Assignments</h2>
    <button class="back-button" onclick="window.location.href = 'Sdashboard.php';">
      Back
    </button>
  </div>
  <main>
    <h2>Available Assignments</h2>

    <?php
    // Database configuration
    $servername = "localhost:3306";
    $username = "root";
    $password = "";
    $dbname = "project";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
    }

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      // Check if a file was uploaded
      if (!empty($_FILES["photo"]["name"])) {
        // Process the file upload here (you would typically save the file to a location and update the database)

        // Display success message using JavaScript
        echo '<script>';
        echo 'alert("Photo submitted successfully!");';
        echo 'window.location.href = "Sdashboard.php";'; // Redirect to Sdashboard.php
        echo '</script>';
      } else {
        // Display error message if no file was uploaded
        echo '<script>alert("Please select a photo to submit.");</script>';
      }
    }

    // Query assignments from database
    $sql = "SELECT id, title, description, due_date FROM assignments";
    $result = $conn->query($sql);

    // Display assignments
    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo '<div class="assignment">';
        echo '<h3>' . htmlspecialchars($row["title"]) . '</h3>';
        echo '<p>Description: ' . htmlspecialchars($row["description"]) . '</p>';
        echo '<p>Due Date: ' . htmlspecialchars($row["due_date"]) . '</p>';

        // Assignment submission form
        echo '<form id="assignmentForm" method="post" action="" enctype="multipart/form-data">';
        echo '<input type="hidden" name="assignment_id" value="' . $row["id"] . '">';
        echo '<input type="file" name="photo" id="photoInput" required>';
        echo '<button type="submit">Submit Photo</button>';
        echo '</form>';

        echo '</div>';
      }
    } else {
      echo '<p>No assignments found.</p>';
    }

    // Close connection
    $conn->close();
    ?>

  </main>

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