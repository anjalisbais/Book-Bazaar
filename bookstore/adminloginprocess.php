<?php
session_start();

// Database connection
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'book_bazaar';

$con = new mysqli($host, $user, $password, $database);

// Check the connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    // Fetch admin details from the database
    $query = "SELECT * FROM `admin` WHERE `username` = '$username'";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);
        
        // Verify password
        if ($password === $admin['password']) {
            // Password is correct, start a session
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            // Redirect to admin panel
            header("Location: adminpanel.php");
            exit();
        } else {
            // Invalid password
            echo "<script>alert('Invalid password'); window.location.href = 'adminlogin.php';</script>";
        }
    } else {
        // Invalid username
        echo "<script>alert('Invalid username'); window.location.href = 'adminlogin.php';</script>";
    }
}

// Close the connection
$con->close();
?>
