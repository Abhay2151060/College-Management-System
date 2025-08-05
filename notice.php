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
        echo "Notice published successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($connection);
    }
}

// Close database connection
mysqli_close($connection);
?>
