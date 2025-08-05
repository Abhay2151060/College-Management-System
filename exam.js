const express = require('express');
const mysql = require('mysql2');
const bodyParser = require('body-parser');

const app = express();
const port = 6000;

// Create MySQL connection
const connection = mysql.createConnection({
    host: 'localhost',
    user: 'root', // Replace with your MySQL username
    password: 'root2424', // Replace with your MySQL password
    database: 'project' // Replace with your MySQL database name
});

// Connect to MySQL
connection.connect((err) => {
    if (err) throw err;
    console.log('Connected to MySQL database');
});

// Middleware to parse POST request data
app.use(bodyParser.urlencoded({ extended: true }));

// Handle form submissions
app.post('/apply', (req, res) => {
    const studentName = req.body['student-name'];
    const examCode = req.body['exam-code'];

    // Insert data into MySQL database
    const sql = `INSERT INTO exams (student_name, exam_code) VALUES ('${studentName}', '${examCode}')`;
    connection.query(sql, (err, result) => {
        if (err) throw err;
        console.log('Record inserted');
        res.send('Application submitted successfully');
    });
});

// Handle result request form submissions
app.post('/request-result', (req, res) => {
    const studentId = req.body['student-id'];

    // Query data from MySQL database
    const sql = `SELECT * FROM exams WHERE student_id = ${studentId}`;
    connection.query(sql, (err, result) => {
        if (err) throw err;
        if (result.length > 0) {
            res.send(`Result for Exam Code ${result[0].exam_code}: Passed`);
        } else {
            res.send('No result found for the provided student ID');
        }
    });
});

// Start the server
app.listen(port, () => {
    console.log(`Server is running on port ${port}`);
});
