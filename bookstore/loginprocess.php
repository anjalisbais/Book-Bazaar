<?php
$servername = "localhost";
$username = "root";  // Change to your MySQL username
$password = "";  // Change to your MySQL password
$dbname = "book_bazaar"; // Change to your MySQL database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get user input
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if the user exists in the database
    $sql = "SELECT * FROM signup WHERE username = '$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // User found, verify the password
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Password is correct, set session variables and redirect
            $_SESSION['username'] = $row['username'];
            echo "<script>
                    alert('Login successful');
                    window.location.href = 'index.php';
                  </script>";
        } else {
            // Password is incorrect
            echo "<script>
                    alert('Invalid username or password');
                    window.location.href = 'login.php';
                  </script>";
        }
    } else {
        // User does not exist
        echo "<script>
                alert('Invalid username or password');
                window.location.href = 'login.php';
              </script>";
    }

    $conn->close();
}
?>

