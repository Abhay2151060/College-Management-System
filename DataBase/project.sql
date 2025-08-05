-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 05, 2024 at 07:21 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- ------------------------------------------------------------------------------------------------------------------------------------------------

--
-- Table structure for table `contactus`
--

-- Create the contactus table
CREATE TABLE IF NOT EXISTS contactus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstName VARCHAR(50) NOT NULL,
    lastName VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



-- --------------------------------------------------------------------------------------------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE login (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(255) NOT NULL,
    user_password VARCHAR(255) NOT NULL,
    user_role ENUM('student', 'faculty') NOT NULL
);


--
-- Dumping data for table `login`
--

-- INSERT INTO login (username, password, role) VALUES
-- ('john_doe', 'password123', 'student'),
-- ('jane_smith', 'securepass', 'faculty'),
-- ('admin', 'adminpass', 'faculty');



-- -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

--
-- Table structure for table `registrations`
--

-- Create the registrations table
CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    course VARCHAR(50) NOT NULL,
    dob DATE NOT NULL,
    address TEXT NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample data into the registrations table
INSERT INTO registrations (first_name, last_name, username, email, mobile, password, gender, course, dob, address)
VALUES
    ('John', 'Doe', 'johndoe', 'john@example.com', '1234567890', 'password123', 'Male', 'BBA', '1990-01-01', '123 Main Street, City, Country'),
    ('Jane', 'Smith', 'janesmith', 'jane@example.com', '9876543210', 'password456', 'Female', 'BBA(IB)', '1995-05-15', '456 Oak Avenue, Town, Country');



-- Create the faculty table
CREATE TABLE faculty (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    subject_name VARCHAR(255) NOT NULL,
    user_role ENUM('faculty') NOT NULL
);



INSERT INTO faculty (username, password, subject_name, user_role) 
VALUES 
    ('Pratibha6884', 'patil123', 'RTIT', 'faculty'),
    ('Yogesh3886', 'yogesh123', 'ST', 'faculty'),
    ('Neha0007', 'neha1234', 'Android', 'faculty'),
    ('Gaurav4532', 'gaurav123', 'Adv. Java', 'faculty');





-- Create the notice table
CREATE TABLE notice (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    faculty VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO notice (title, content, faculty) VALUES
('Important Announcement', 'There will be a faculty meeting tomorrow at 10:00 AM in the conference room.', 'faculty1'),
('Exam Schedule Update', 'Please note that the exam scheduled for next week has been postponed to the following month.', 'faculty2'),
('Workshop Registration Open', 'Registration for the upcoming workshop on advanced programming techniques is now open. Reserve your spot today!', 'faculty3');


-- Create a table to store attendance data
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    attendance_status ENUM('present', 'absent') NOT NULL
);

-- Insert sample attendance data
INSERT INTO attendance (date, student_name, attendance_status) VALUES
('2024-04-07', 'Yash Chauhan', 'present'),
('2024-04-07', 'Shivraj Gaikwad', 'present'),
('2024-04-07', 'Kanishk Gothi', 'absent'),
('2024-04-07', 'Abhay Solapure', 'present'),
('2024-04-07', 'Dnyanu Bankar', 'absent'),
('2024-04-07', 'Jyotsna Mhade', 'present'),
('2024-04-07', 'Jay Kale', 'present'),
('2024-04-07', 'Prathmesh Kandhare', 'absent'),
('2024-04-07', 'Sayali Shinde', 'present'),
('2024-04-07', 'Aditya Bangale', 'absent');

-- Create a table to store Exam publishing data
CREATE TABLE exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    faculty_name VARCHAR(255) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    exam_time TIME NOT NULL,
    exam_link VARCHAR(255) NOT NULL
);

INSERT INTO exams (date, faculty_name, subject, exam_time, exam_link) VALUES 
('2024-04-10', 'Mrs. Pratibha Patil', 'RTIT', '09:00:00', 'http://example.com/exam1'),
('2024-04-12', 'Mr. Yogesh Kangale', 'ADV JAVA', '10:30:00', 'http://example.com/exam2'),
('2024-04-15', 'Mr. Vishwnath Taware', 'SOFTWARE TESTING', '13:00:00', 'http://example.com/exam3'),
('2024-04-18', 'Mrs. Neha Kulkarni', 'ANDRIOD', '15:30:00', 'http://example.com/exam4');


CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    due_date DATE NOT NULL
);
