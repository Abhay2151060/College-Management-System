<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the date field is set and not empty
    if (isset($_POST['date']) && !empty($_POST['date'])) {
        // Retrieve attendance data from the form
        $date = $_POST['date'];
        // Remove the 'date' key from the array of students
        unset($_POST['date']);
        $students = $_POST; // Assuming each student's attendance status is submitted as part of the POST data

        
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

        // Prepare and bind SQL statement
        $stmt = $conn->prepare("INSERT INTO attendance (date, student_name, attendance_status) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $date, $student_name, $attendance_status);

        // Insert attendance data for each student
        foreach ($students as $student_name => $attendance_status) {
            // Set parameters and execute statement
            $stmt->execute();
        }

        // Close statement and connection
        $stmt->close();
        $conn->close();

        // Redirect to attendance.html
        echo "<script>alert('Attendance submitted successfully!'); window.location.href = 'attendance.html';</script>";
        exit();
    } else {
        echo "Date field is empty or not set.";
    }
}
?>
