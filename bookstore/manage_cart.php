<?php
// Start the session and enable error reporting
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Check the request method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Debug: Output the contents of the $_POST array
    echo '<pre>';
    print_r($_POST);
    echo '</pre>';

    // Add to cart functionality
    if (isset($_POST['add_to_cart'], $_POST['item_name'], $_POST['price'])) {
        $item_name = htmlspecialchars($_POST['item_name']);
        $price = floatval($_POST['price']);
        $discount = isset($_POST['discount']) ? intval($_POST['discount']) : 0;

        if (isset($_SESSION['cart'])) {
            $myitems = array_column($_SESSION['cart'], 'item_name');

            if (in_array($item_name, $myitems)) {
                echo "<script>
                        alert('Item Already Added');
                        window.location.href = 'index.php';
                      </script>";
            } else {
                $count = count($_SESSION['cart']);
                $_SESSION['cart'][$count] = array(
                    'item_name' => $item_name,
                    'price' => $price,
                    'quantity' => 1,
                    'discount' => $discount
                );
                echo "<script>
                        alert('Item Added to Cart');
                        window.location.href = 'index.php';
                      </script>";
            }
        } else {
            $_SESSION['cart'][0] = array(
                'item_name' => $item_name,
                'price' => $price,
                'quantity' => 1,
                'discount' => $discount
            );
            echo "<script>
                    alert('Item Added to Cart');
                    window.location.href = 'index.php';
                  </script>";
        }
    }
    // Remove item functionality
    elseif (isset($_POST['remove_item'], $_POST['item_name'])) {
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            $item_name = htmlspecialchars($_POST['item_name']);
            foreach ($_SESSION['cart'] as $key => $value) {
                if ($value['item_name'] == $item_name) {
                    unset($_SESSION['cart'][$key]);
                    $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index the array
                    echo "<script>
                            alert('Item Removed');
                            window.location.href = 'cart.php';
                          </script>";
                    exit;
                }
            }
        } else {
            echo "<script>
                    alert('Error: Cart is empty or item not found');
                    window.location.href = 'cart.php';
                  </script>";
        }
    }
    // Modify quantity functionality
    elseif (isset($_POST['mod_quantity'])) {
        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
            $item_name = htmlspecialchars($_POST['item_name']);
            foreach ($_SESSION['cart'] as $key => $value) {
                if ($value['item_name'] == $item_name) {
                    $_SESSION['cart'][$key]['quantity'] = $_POST['mod_quantity']; // Fix: Add $_POST prefix
                    echo "<script>
                            alert('Quantity Updated');
                            window.location.href = 'cart.php';
                          </script>";
                    exit;
                }
            }
        } else {
            echo "<script>
                    alert('Error: Cart is empty or item not found');
                    window.location.href = 'cart.php';
                  </script>";
        }
    }
}
?>
