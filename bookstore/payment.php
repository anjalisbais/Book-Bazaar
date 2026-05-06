<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Book Bazaar</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Fontawesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-styling">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fa-solid fa-book-bookmark"></i> <span class="icon-text">THE BOOK BAZAAR</span>
            </a>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row">
            <!-- Personal Details Form -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h2>Personal Details</h2>
                    </div>
                    <div class="card-body">
                        <form id="purchaseForm" action="purchase.php" method="POST" novalidate>
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" id="name" name="name" class="form-control" required>
                                <small id="nameError" class="text-danger"></small>
                            </div>
                            <div class="mb-3">
                                <label for="mobile" class="form-label">Mobile Number</label>
                                <input type="tel" id="mobile" name="mobile" class="form-control" required>
                                <small id="mobileError" class="text-danger"></small>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea id="address" name="address" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="locality" class="form-label">Locality</label>
                                <input type="text" id="locality" name="locality" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="city" class="form-label">City</label>
                                <input type="text" id="city" name="city" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="state" class="form-label">State</label>
                                <input type="text" id="state" name="state" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="pincode" class="form-label">Pincode</label>
                                <input type="text" id="pincode" name="pincode" class="form-control" required>
                                <small id="pincodeError" class="text-danger"></small>
                            </div>
                            <p>Cash on delivery is applicable</p>
                            <button type="submit" class="btn btn-primary">Place Order</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Order Summary Box -->
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h2>Order Summary</h2>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Item Price</th>
                                    <th>Quantity</th>
                                    <th>Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $grandTotal = 0;
                                if (isset($_SESSION['cart'])) {
                                    foreach ($_SESSION['cart'] as $item) {
                                        $total = $item['price'] * $item['quantity'];
                                        $grandTotal += $total;
                                        echo "<tr>
                                                <td>{$item['item_name']}</td>
                                                <td>Rs.{$item['price']}</td>
                                                <td>{$item['quantity']}</td>
                                                <td>Rs." . number_format($total, 2) . "</td>
                                              </tr>";
                                    }
                                    echo "<tr>
                                            <td colspan='3' class='text-end'><strong>Grand Total</strong></td>
                                            <td><strong>Rs." . number_format($grandTotal, 2) . "</strong></td>
                                          </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Real-time JavaScript Validation -->
    <script>
        document.getElementById("name").addEventListener("input", function() {
            var name = this.value;
            var namePattern = /^[A-Za-z\s]+$/;
            var nameError = document.getElementById("nameError");

            if (!namePattern.test(name)) {
                nameError.textContent = "Name should contain only letters and spaces.";
            } else {
                nameError.textContent = "";
            }
        });

        document.getElementById("mobile").addEventListener("input", function() {
            var mobile = this.value;
            var mobileError = document.getElementById("mobileError");

            if (!/^\d{10}$/.test(mobile)) {
                mobileError.textContent = "Please enter a valid 10-digit mobile number.";
            } else {
                mobileError.textContent = "";
            }
        });

        document.getElementById("pincode").addEventListener("input", function() {
            var pincode = this.value;
            var pincodeError = document.getElementById("pincodeError");

            if (!/^\d{6}$/.test(pincode)) {
                pincodeError.textContent = "Please enter a valid 6-digit pincode.";
            } else {
                pincodeError.textContent = "";
            }
        });
    </script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
