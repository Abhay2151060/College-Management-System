<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "payment_gateway";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Prepare SQL query
$sql = "SELECT * FROM payments WHERE payment_ gateway = ?"; // Update 'correct_column' with the actual column name
$stmt = $conn->prepare($sql);

if (!$stmt) {
    // Query preparation failed, handle the error
    die("Error preparing statement: " . $conn->error);
}

// Bind parameters
$param = 'some_value';
$stmt->bind_param("s", $param);

// Execute the statement
$result = $stmt->execute();

if (!$result) {
    // Query execution failed, handle the error
    die("Error executing statement: " . $stmt->error);
}

// Process the result...

// Close the statement and connection
$stmt->close();
$conn->close();
