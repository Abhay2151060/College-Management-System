<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Assignments Management</title>
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

  <style>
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
      max-width: 790px;
      margin: 0 auto;
      background-color: #fff;
      padding: 40px;
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      margin-top: 50px;
      margin-bottom: 50px;
    }

    h1 {
      color: #fff;
    }

    /* h2 {
      color: #black;
    }

    h2 {
      color: #black;
    }

    h3 {
      color: #black;
    } */

    form {
      margin-bottom: 20px;
    }

    input,
    textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 1px solid #ddd;
      border-radius: 5px;
    }

    button {
      padding: 10px 20px;
      background-color: #007bff;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background-color: #0056b3;
    }

    .assignment {
      border: 1px solid #ddd;
      border-radius: 5px;
      padding: 10px;
      margin-bottom: 15px;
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
</head>

<body>
  <div class="header">
    <h2>Publish Assignments</h2>
    <button class="back-button" onclick="window.location.href = 'fdashboard.php';">
      Back
    </button>
  </div>

  <main>
    <h2>Assignments Management</h2>
    <section>
      <h3>Create New Assignment</h3>
      <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <input type="text" name="title" placeholder="Assignment Title" required>
        <textarea name="description" placeholder="Assignment Description" rows="4" required></textarea>
        <input type="date" name="due_date" placeholder="Due Date" required>
        <button type="submit" name="submit">Post Assignment</button>
      </form>
    </section>

    <?php
    // Handle form submission and database interaction
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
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

      // Prepare and bind SQL statement
      $title = $_POST["title"];
      $description = $_POST["description"];
      $due_date = $_POST["due_date"];

      $stmt = $conn->prepare("INSERT INTO assignments (title, description, due_date) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $title, $description, $due_date);

      // Execute SQL statement
      if ($stmt->execute()) {
        echo '<p>Assignment posted successfully.</p>';
      } else {
        echo '<p>Error posting assignment: ' . $stmt->error . '</p>';
      }

      // Close statement and connection
      $stmt->close();
      $conn->close();
    }
    ?>
  </main>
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