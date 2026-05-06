<?php
session_start();

// Function to remove item from cart
if (isset($_POST['remove_item'])) {
    foreach ($_SESSION['cart'] as $key => $value) {
        if ($value['item_name'] == $_POST['item_name']) {
            unset($_SESSION['cart'][$key]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index the array
            echo "<script>
                    alert('Item removed');
                    window.location.href='cart.php';
                  </script>";
        }
    }
}

// Function to modify item quantity
if (isset($_POST['mod_quantity'])) {
    foreach ($_SESSION['cart'] as $key => $value) {
        if ($value['item_name'] == $_POST['item_name']) {
            $_SESSION['cart'][$key]['quantity'] = $_POST['mod_quantity'];
            echo "<script>
                    window.location.href='cart.php';
                  </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Book Bazaar - Cart</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Fontawesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css" />

    <style>
        a {
            color: black; 
            text-decoration: none;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header-container">
        <div class="header-content">
            <div class="header-left">
                <p>WELCOME!</p>
            </div>
            <div class="header-right">
                <a href="#"><i class="fas fa-phone-alt"></i> 7788665544</a>
            </div>
        </div>
    </header>

    <!-- Navbar -->
    <nav class="navbar navbar-styling">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fa-solid fa-book-bookmark"></i> <span class="icon-text">THE BOOK BAZAAR</span>
            </a>
            <div class="middle-nav">
                <form class="d-flex ml-auto" id="searchForm" role="search" onsubmit="searchBooks(); return false;">
                    <input id="searchInput" class="form-control me-2" type="search" placeholder="Search by title, author" aria-label="Search">
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
            <div class="icon-container">
                <a href="cart.php">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <?php
                    // Check if cart session is set
                    if (isset($_SESSION['cart'])) {
                        // Get the count of items in the cart
                        $cartItemCount = count($_SESSION['cart']);
                    } else {
                        // If cart session is not set, set count to 0
                        $cartItemCount = 0;
                    }
                    ?>
                    <span id="cartItemCount">(<?php echo "<strong>{$cartItemCount}</strong>"; ?>)</span>
                </a>
            </div>

                <a href="login.html">
                    <i class="fa-solid fa-user"></i>
                </a>
            </div>
        </div>
    </nav>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid d-flex justify-content-center align-items-center">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="fiction.html">Fiction</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="non-fiction.html">Non-Fiction</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="BM.html">Business & Management</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="#newnoteworthy">New & Noteworthy</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="#summerreads">Summer Reads</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="#halfpricedbooks" style="color: red;">Sale</a>
                </li>
            </ul>
        </div>
    </nav>
    <!-- Main section -->
    <main id="main-site">
        <!-- Shopping cart section -->
        <section id="cart" class="py-3">
            <div class="container-fluid w-75">
                <h5 class="cart-heading">My Bag</h5>
                <div class="row"> <!-- Flex container -->
                    <div class="col-lg-8"> <!-- Cart items -->
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Serial No.</th>
                                    <th scope="col">Item Name</th>
                                    <th scope="col">Item Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Total Amount</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php
                                if (isset($_SESSION['cart'])) {
                                    foreach ($_SESSION['cart'] as $key => $value) {
                                        echo "
                                        <tr>
                                            <td>".($key + 1)."</td>
                                            <td>$value[item_name]</td>
                                            <td>$value[price]<input type='hidden' class='iprice' value='$value[price]'></td>
                                            <td>
                                            <form action='cart.php' method='POST'>
                                                <input class='text-center iquantity' name='mod_quantity' onchange='this.form.submit()' type='number' value='$value[quantity]' min='1' max='10'>
                                                <input type='hidden' name='item_name' value='$value[item_name]'>
                                            </form>
                                            </td>
                                            <td class='itotal'></td>
                                            <td>
                                            <form action='cart.php' method='POST'>
                                                <button name='remove_item' class='btn btn-sm btn-outline-danger'>Remove</button>
                                                <input type='hidden' name='item_name' value='$value[item_name]'>
                                            </form>    
                                            </td>
                                        </tr>
                                        ";
                                    }
                                } else {
                                    echo "<tr><td colspan='6'>Your cart is empty</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Order Summary section -->
                    <div class="col-lg-4">
                        <div class="sub-total border text-center mt-2">
                            <h6 class="font-size-12 font-rale py-3">Order Summary</h6>
                            <div class="border-top py-4">
                                <h5 class="font-baloo font-size-20">Amount Payable:&nbsp;Rs.<span class="text-danger" id="gtotal"></span></h5>
                                <a href="payment.php">
                                    <button type="submit" class="btn-white-cart mt-3">Proceed to Checkout</button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div> <!-- End flex container -->
            </div>
        </section>
    </main>

    <footer>
        <hr>
        <footer id="footer" class="bg-white text-dark py-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-4 col-12">
                        <p class="font-size-14 font-rale text-black-50">Subscribe to our newsletter and stay updated on latest offers, discounts and events near you.</p>
                        <h4 class="heading-footer">Stay In The Know</h4>
                    </div>
                    <div class="col-lg-4 col-12">
                        <form id="subscribeForm" class="form-row">
                            <div class="col">
                                <input type="text" id="emailInput" class="form-control mb-2" placeholder="Email *">
                            </div>
                            <div class="col">
                                <button type="submit" class="btn btn-primary mb-2">Subscribe</button>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-4 col-12">
                        <h4 class="heading-footer-follow-us">Follow Us</h4>
                        <div class="social-icons">
                            <i class="fab fa-instagram"></i>
                            <i class="fab fa-twitter"></i>
                            <i class="fab fa-facebook"></i>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </footer>

        <hr>
        <div class="container-fluid left-content">
            <div class="row">
                <!-- Left side with icon and paragraphs -->
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <a class="navbar-brand" href="#">
                        <i class="fa-solid fa-book-bookmark"></i> <span class="icon-text">THE BOOK BAZAAR</span>
                    </a>
                    <p>THE BOOK BAZAAR draws book lovers of all ages into a community where they can discover great books, engage with booklovers and meet their favourite literary personalities.</p>
                    <p><i class="fas fa-envelope"></i> estore@thebookbazaar.in</p>
                    <p><i class="fab fa-whatsapp"></i> +918530206759</p>
                </div>
                <!-- Right side with "Information" and "Account" sections -->
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="container">
                        <div class="row d-flex">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <h4 class="font-rubik font-size-20">Information</h4>
                                <div class="d-flex flex-column">
                                    <a href="#" class="font-rale font-size-14 text-dark-50 pb-1">About Us</a>
                                    <a href="#" class="font-rale font-size-14 text-dark-50 pb-1">Delivery Information</a>
                                    <a href="#" class="font-rale font-size-14 text-dark-50 pb-1">Privacy Policy</a>
                                    <a href="#" class="font-rale font-size-14 text-dark-50 pb-1">Terms & Conditions</a>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                <h4 class="font-rubik font-size-20">Account</h4>
                                <div class="d-flex flex-column">
                                    <a href="#" class="font-rale font-size-14 text-dark-50 pb-1">My Account</a>
                                    <a href="#" class="font-rale font-size-14 text-dark-50 pb-1">Order History</a>
                                    <a href="#" class="font-rale font-size-14 text-dark-50 pb-1">Wish List</a>
                                    <a href="#" class="font-rale font-size-14 text-dark-50 pb-1">Newsletters</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </footer>
    <hr>
    <div class="copyright text-center bg-white text-dark py-2">
        <p class="font-rale font-size-14">© 2024 The Book Bazaar Pvt. Ltd. All Rights Reserved.</p>
    </div>
    </footer>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <!-- Custom JavaScript -->
    <script>
    var gt = 0;
    var iprice = document.getElementsByClassName('iprice');
    var iquantity = document.getElementsByClassName('iquantity');
    var itotal = document.getElementsByClassName('itotal');
    var gtotal = document.getElementById('gtotal');

    function subtotal() {
        gt = 0;
        for (var i = 0; i < iprice.length; i++) {
            var price = parseFloat(iprice[i].value);
            var quantity = parseInt(iquantity[i].value);
            var total = price * quantity;
            itotal[i].innerText = total.toFixed(2); // Format total to 2 decimal places
            gt += total;
        }
        gtotal.innerText = gt.toFixed(2); // Format grand total to 2 decimal places

        // Save grand total in session
        $.post('save_cart_total.php', { gtotal: gt });
    }

    // Call subtotal function on page load
    window.onload = subtotal;

    // Add event listeners for quantity change to update the subtotal
    for (var i = 0; i < iquantity.length; i++) {
        iquantity[i].addEventListener('change', subtotal);
    }
    </script>
</body>
</html>
