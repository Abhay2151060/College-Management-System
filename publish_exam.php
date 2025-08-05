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

// Retrieve form data
$date = $_POST['date'];
$facultyName = $_POST['facultyName'];
$subject = $_POST['subject'];
$examTime = $_POST['examTime'];
$examLink = $_POST['examLink'];

// Prepare SQL statement to insert data into the database
$sql = "INSERT INTO exams (date, faculty_name, subject, exam_time, exam_link) VALUES (?, ?, ?, ?, ?)";

// Prepare and bind parameters
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $date, $facultyName, $subject, $examTime, $examLink);

// Execute the statement
if ($stmt->execute()) {
    // Close statement and connection
    $stmt->close();
    $conn->close();
    // Redirect to dashboard.html
    header("Location: fdashboard.html");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close statement and connection
$stmt->close();
$conn->close();
?>
