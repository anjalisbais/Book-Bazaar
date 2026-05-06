<?php
// Check if the logout button is clicked
if (isset($_POST['logout'])) {
    session_start(); // Move session_start() to the top
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!-- adminpanel.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - The Book Bazaar</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Fontawesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Your custom CSS -->
    <link rel="stylesheet" href="style.css" />

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .header {
            background-color: #343a40;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            margin: 0;
        }

        .header button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 5px;
        }

        .header button:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Panel</h1>
        <form action="adminpanel.php" method="POST">
            <button type="submit" name="logout">Logout</button>
        </form>
    </div>

    <div class="container mt-5">
        <h2>Welcome to the Admin Panel</h2>
        <div class="container mt-5">
            <h2>Order Details</h2>
            
            <div class="table-responsive">
                <table class="table text-center table-bordered">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Address</th>
                            <th>Locality</th>
                            <th>City</th>
                            <th>State</th>
                            <th>Pin Code</th>
                            <th>Orders</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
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

                            $query = "SELECT * FROM `personal_details`";
                            $user_result = mysqli_query($con, $query);
                            while($user_fetch = mysqli_fetch_assoc($user_result)) {
                                echo "
                                <tr>
                                    <td>{$user_fetch['id']}</td>
                                    <td>{$user_fetch['name']}</td>
                                    <td>{$user_fetch['mobile']}</td>
                                    <td>{$user_fetch['address']}</td>
                                    <td>{$user_fetch['locality']}</td>
                                    <td>{$user_fetch['city']}</td>
                                    <td>{$user_fetch['state']}</td>
                                    <td>{$user_fetch['pincode']}</td>
                                    <td>
                                        <table class='table text-center table-bordered'>
                                            <thead>
                                                <tr>
                                                    <th>Item Name</th>
                                                    <th>Price</th>
                                                    <th>Quantity</th>
                                                    <th>Amount</th>
                                                    <th>Date</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                ";
                                $order_query = "SELECT * FROM `order_details` WHERE `id`='{$user_fetch['id']}'";
                                $order_result = mysqli_query($con, $order_query);
                                while($order_fetch = mysqli_fetch_assoc($order_result)) {
                                    echo "
                                                <tr>
                                                    <td>{$order_fetch['item_name']}</td>
                                                    <td>{$order_fetch['price']}</td>
                                                    <td>{$order_fetch['quantity']}</td>
                                                    <td>{$order_fetch['total_amount']}</td>
                                                    <td>{$order_fetch['order_date']}</td>
                                                </tr>
                                    ";
                                }
                                echo "
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                ";
                            }

                            // Close the connection
                            $con->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

   
</body>
</html>
