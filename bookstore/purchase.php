<?php
session_start();

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize user inputs
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $locality = $_POST['locality'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];

    // Prepare the personal details INSERT statement
    $sql_personal_details = "INSERT INTO personal_details (name, mobile, address, locality, city, state, pincode) VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    // Initialize a PDO connection (assuming your database credentials are stored elsewhere)
    $dsn = 'mysql:host=localhost;dbname=book_bazaar';
    $username = 'root';
    $password = '';
    
    try {
        $pdo = new PDO($dsn, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Begin a transaction
        $pdo->beginTransaction();

        // Insert personal details
        $stmt_personal_details = $pdo->prepare($sql_personal_details);
        $stmt_personal_details->execute([$name, $mobile, $address, $locality, $city, $state, $pincode]);
        $personal_details_id = $pdo->lastInsertId(); // Get the ID of the inserted row

        // Insert order details
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $item_name = $item['item_name'];
                $price = $item['price'];
                $quantity = $item['quantity'];
                $total_amount = $price * $quantity;

                // Prepare the order details INSERT statement
                $sql_order_details = "INSERT INTO order_details (item_name, price, quantity, total_amount, personal_details_id) VALUES (?, ?, ?, ?, ?)";
                $stmt_order_details = $pdo->prepare($sql_order_details);
                $stmt_order_details->execute([$item_name, $price, $quantity, $total_amount, $personal_details_id]);
            }
        }

        // Commit the transaction
        $pdo->commit();

        // Redirect to a thank you page or order confirmation page
        echo '<script>';
        echo 'alert("Order has been placed!");';
        echo 'setTimeout(function(){ window.location.href = "index.php"; }, 1000);'; // Redirect after 1 second
        echo '</script>';
    } catch(PDOException $e) {
        // Rollback the transaction if an error occurs
        $pdo->rollback();
        echo "Error: " . $e->getMessage();
    }
}
?>
