<?php
// Start the session
session_start();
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
if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to check if username and password match
    $sql = "SELECT * FROM registrations WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Store the username in session variable
        $_SESSION['username'] = $username;
        // Login successful, redirect to Sdashboard.html
        header("Location: Sdashboard.php");
        exit();
    } else {
        // Login failed
        echo "Login failed. Incorrect username or password.";
    }
}

// Close connection
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <style>
        /* Reset styles and common styling */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url("https://gyaanarth.com/wp-content/uploads/2021/12/AF1QipPiQqlJFNeXoFgFwV5-2kgdEC91v_XisMzniFPZs1024.jpg");
            background-size: cover;
            background-position: center;
        }

        /* Form box styles */
        .form-box {
            width: 300px;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            backdrop-filter: blur(10px);
            text-align: center;
        }

        h2 {
            color: black;
            font-size: 2em;
            margin-bottom: 20px;
        }

        .inputbox {
            margin-bottom: 20px;
            position: relative;
        }

        .inputbox label {
            position: absolute;
            top: 8px;
            left: 10px;
            font-size: 0.9em;
            color: black;
            pointer-events: none;
            transition: top 0.3s, font-size 0.3s;
        }

        .inputbox input {
            width: 100%;
            height: 40px;
            padding: 10px;
            font-size: 1em;
            border: none;
            border-bottom: 2px solid black;
            outline: none;
        }

        .inputbox input:focus+label,
        .inputbox input:not(:placeholder-shown)+label {
            top: 15px;
            font-size: 0.8em;
        }

        button {
            width: 100%;
            height: 40px;
            margin-bottom: 10px;
            border: none;
            border-radius: 20px;
            background-color: #fff;
            color: black;
            cursor: pointer;
            transition: background-color 0.3s, color 0.3s;
        }

        button:hover {
            background-color: black;
            color: #fff;
        }

        .register a {
            color: black;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="form-box">
        <h2>Login</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
            <div class="inputbox">
                <input type="text" id="username" placeholder="Username" name="username" required>
            </div>
            <div class="inputbox">
                <input type="password" id="password" placeholder="Password (min. 8 characters)" name="password" required minlength="8">
            </div>
            <button type="submit" name="submit" value="student">Login</button>
            <div class="register">
                <p>Don't have an account? <a href="registration.html">Register</a></p>
            </div>
        </form>
    </div>
</body>

</html>