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

// Fetch notices from the database ordered by created_at in descending order
$sql = "SELECT * FROM notice ORDER BY created_at DESC";
$result = mysqli_query($connection, $sql);

$notices = array();

if (mysqli_num_rows($result) > 0) {
    // Output data of each row
    while ($row = mysqli_fetch_assoc($result)) {
        $notices[] = $row;
    }
}

// Close database connection
mysqli_close($connection);

// Output notices data as JSON
header('Content-Type: application/json');
echo json_encode($notices);
