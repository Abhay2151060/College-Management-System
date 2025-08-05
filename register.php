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
$firstName = $_POST['FirstName'];
$lastName = $_POST['LastName'];
$username = $_POST['username'];
$email = $_POST['Email'];
$mobile = $_POST['Mob_no'];
$password = $_POST['Password'];
$gender = $_POST['Gender'];
$course = $_POST['Course'];
$dob = $_POST['DOB'];
$address = $_POST['Address'];

// Prepare and bind statement
$stmt = $conn->prepare("INSERT INTO registrations (first_name, last_name, username, email, mobile, password, gender, course, dob, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssss", $firstName, $lastName, $username, $email, $mobile, $password, $gender, $course, $dob, $address);

// Execute the statement
if ($stmt->execute()) {
    // Registration successful
    // Close statement and connection
    $stmt->close();
    $conn->close();
    // Redirect to login.php with JavaScript
    echo "<script>alert('Registration successful'); window.location.href = 'login.php';</script>";
    exit(); // Stop further execution
} else {
    echo "Error: " . $stmt->error;
    // Close statement and connection
    $stmt->close();
    $conn->close();
}
