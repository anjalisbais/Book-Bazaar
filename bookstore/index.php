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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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
            <a class="navbar-brand" href="index.html">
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

                <a href="login.php">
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
    <nav class="navbar nav-orderover">
        <div class="container-fluid d-flex justify-content-center align-items-center">
            <i class="fas fa-truck"></i>
            <span class="navbar-text ml-2">
                Enjoy Free Shipping on orders above Rs.500
            </span>
        </div>
    </nav>


    <!-- Main section -->
    <main id="main-site">
        <!-- Carousel -->
        <section id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://www.bookswagon.com/bannerimages/89_inr.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="images/banner2.webp" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="images/banner3.webp" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </section>

        <!-- New & Noteworthy -->
        <section id="newnoteworthy" class="owl-carousel-container">
            <div class="container py-5">
                <h1 class="newnoteworthy-heading">New & Noteworthy</h1>
                <hr>
                <!-- Outer Owl Carousel -->
                <div class="owl-carousel owl-theme">
                    <!-- First Carousel Item -->
                    <form action="manage_cart.php" method="POST">
                        <div class="item py-2">
                            <div class="book">
                                <a href="fiction.html"><img src="images/book1.jpg" alt="book1" class="img-fluid"></a>
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">The Reappearance</h2>
                                    <h3 class="book-author">Holly Jackson</h3>
                                    <div class="price py-2">
                                        <span>Rs.499</span>
                                    </div>
                                    <button type="submit" class="btn btn-warning font-size-12" name="add_to_cart" value="Add to Bag">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="The Reappearance" />
                                    <input type="hidden" name="price" value="499" />
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Second Carousel Item -->
                    <div class="item py-2">
                    <form action="manage_cart.php" method="POST">
                        <div class="book">
                            <a href="fictionproductpage.html?book=book2">
                                <img src="images/book2.webp" alt="book2" class="img-fluid">
                                <div class="newnoteworthy-content-text">
                                    <h2>The Knife</h2>
                                    <h3>Salman Rushdie</h3>
                                    <div class="price py-2">
                                        <span>Rs.899</span>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="The Knife">
                                    <input type="hidden" name="price" value="899">
                                </div>
                            </a>
                        </div>
                    </form>
                </div>

                    <!-- Third Carousel Item -->
                    <div class="item py-2">
                        <div class="book">
                            <form action="manage_cart.php" method="POST">
                                <a href="fiction.html"><img src="images/book3.webp" alt="book3" class="img-fluid"></a>
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">Sati Savitri</h2>
                                    <h3 class="book-author">Devdutt Pattanaik</h3>
                                    <div class="price py-2">
                                        <span>Rs.299</span>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="Sati Savitri" />
                                    <input type="hidden" name="price" value="299" />
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- Add other carousel items here -->
                    <!-- Book Item 4 -->
                    <div class="item py-2">
                        <div class="book">
                            <form action="manage_cart.php" method="POST">
                                <a href="fiction.html"><img src="images/book4.webp" alt="book4" class="img-fluid"></a>
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">Maktub</h2>
                                    <h3 class="book-author">Paulo Coelho</h3>
                                    <div class="price py-2">
                                        <span>Rs.299</span>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="Maktub" />
                                    <input type="hidden" name="price" value="299" />
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Book Item 5 -->
                    <div class="item py-2">
                        <div class="book">
                            <form action="manage_cart.php" method="POST">
                                <a href="BM.html"><img src="images/BM1.webp" alt="book5" class="img-fluid"></a>
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">Zero To One</h2>
                                    <h3 class="book-author">Blake Master</h3>
                                    <div class="price py-2">
                                        <span>Rs.599</span>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="Zero To One" />
                                    <input type="hidden" name="price" value="599" />
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Book Item 6 -->
                    <div class="item py-2">
                        <div class="book">
                            <form action="manage_cart.php" method="POST">
                                <a href="BM.html"><img src="images/BM2.webp" alt="book6" class="img-fluid"></a>
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">The Personal MBA</h2>
                                    <h3 class="book-author">Emily Henry</h3>
                                    <div class="price py-2">
                                        <span>Rs.699</span>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="The Personal MBA" />
                                    <input type="hidden" name="price" value="699" />
                                </div>
                            </form>
                        </div>
                    </div>
                

                    <!-- Book Item 7 -->
                    <div class="item py-2">
                        <div class="book">
                            <form action="manage_cart.php" method="POST">
                                <a href="BM.html"><img src="images/book7.webp" alt="book7" class="img-fluid"></a>
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">The Mother I Never Knew</h2>
                                    <h3 class="book-author">Sudha Murty</h3>
                                    <div class="price py-2">
                                        <span>Rs.299</span>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="The Mother I Never Knew" />
                                    <input type="hidden" name="price" value="299" />
                                </div>
                            </form>
                        </div>
                    </div>
                <!-- End Outer Owl Carousel -->
            </div>
        </section>

        <!-- Summer reads -->
        <section id="summerreads">
            <div class="container py-5">
                <h1 class="newnoteworthy-heading">Summer Reads</h1>
                <hr>
                <div class="owl-carousel owl-theme">
                    <!-- First Carousel Item -->
                    <form action="manage_cart.php" method="POST">
                        <div class="item py-2">
                            <div class="book">
                                <a href="non-fiction.html"><img src="images/srbook1.webp" alt="book1" class="img-fluid"></a>
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">Beach Rivals</h2>
                                    <h3 class="book-author">Georgie Tilney</h3>
                                    <div class="price py-2">
                                        <span>Rs.499</span>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="Beach Rivals" />
                                    <input type="hidden" name="price" value="499" />
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- Second Carousel Item -->
                    <form action="manage_cart.php" method="POST">
                        <div class="item py-2">
                            <div class="book">
                                <a href="fiction.html"><img src="images/srbook2.webp" alt="book2" class="img-fluid"></a>
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">Butter</h2>
                                    <h3 class="book-author">Asako Yuzuki</h3>
                                    <div class="price py-2">
                                        <span>Rs.899</span>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="Butter" />
                                    <input type="hidden" name="price" value="899" />
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- Third Carousel Item -->
                    <form action="manage_cart.php" method="POST">
                        <div class="item py-2">
                            <div class="book">
                                <a href="non-fiction.html"><img src="images/srbook3.webp" alt="book3" class="img-fluid"></a>
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">The Do-Over</h2>
                                    <h3 class="book-author">Lynn Painter</h3>
                                    <div class="price py-2">
                                        <span>Rs.499</span>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="The Do-Over" />
                                    <input type="hidden" name="price" value="499" />
                                </div>
                            </div>
                        </div>
                    </form>
                    <!-- Add other carousel items here -->
                    <!-- Carousel Item -->
                    <form action="manage_cart.php" method="POST">
                        <div class="item py-2">
                            <div class="book">
                                <a href="BM.html"><img src="images/BM3.webp" alt="book4" class="img-fluid"></a>
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">The Psychology Of Money</h2>
                                    <h3 class="book-author">Morgan Housel</h3>
                                    <div class="price py-2">
                                        <span>Rs.399</span>
                                    </div>
                                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                    <input type="hidden" name="item_name" value="The Psychology Of Money" />
                                    <input type="hidden" name="price" value="399" />
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Add other carousel items here -->
                    <form action="manage_cart.php" method="POST">
                            <div class="item py-2">
                                <div class="book">
                                    <a href="non-fiction.html"><img src="images/srbook5.webp" alt="book5" class="img-fluid"></a>
                                    <div class="newnoteworthy-content-text">
                                        <h2 class="book-title">Happy Place</h2>
                                        <h3 class="book-author">Emily Henry</h3>
                                        <div class="price py-2">
                                            <span>Rs.699</span>
                                        </div>
                                        <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                        <input type="hidden" name="item_name" value="Happy Place" />
                                        <input type="hidden" name="price" value="699" />
                                    </div>
                                </div>
                            </div>
                        </form>
                    <<div class="item py-2">
                    <form action="manage_cart.php" method="POST">
                        <div class="book">
                            <a href="non-fiction.html"><img src="images/srbook6.webp" alt="book6" class="img-fluid"></a>
                            <div class="newnoteworthy-content-text">
                                <h2 class="book-title">Things I Wanted To Say</h2>
                                <h3 class="book-author">Monica Murphy</h3>
                                <div class="price py-2">
                                    <span>Rs.599</span>
                                </div>
                                <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                <input type="hidden" name="item_name" value="Things I Wanted To Say" />
                                <input type="hidden" name="price" value="599" />
                            </div>
                        </div>
                    </form>
                </div>

                <div class="item py-2">
                    <form action="manage_cart.php" method="POST">
                        <div class="book">
                            <a href="BM.html"><img src="images/BM4.webp" alt="book7" class="img-fluid"></a>
                            <div class="newnoteworthy-content-text">
                                <h2 class="book-title">Rich Dad Poor Dad</h2>
                                <h3 class="book-author">Robert T. Kiyosaki</h3>
                                <div class="price py-2">
                                    <span>Rs.599</span>
                                </div>
                                <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                                <input type="hidden" name="item_name" value="Rich Dad Poor Dad" />
                                <input type="hidden" name="price" value="599" />
                            </div>
                        </div>
                    </form>
                </div>
                <!-- End Outer Owl Carousel -->
            </div>
        </section>

        <!-- Pre Order Books -->

    <section id="preorderbooks">
    <div class="container py-5">
        <h1 class="newnoteworthy-heading">Pre Order Books</h1>
        <hr>
        <!-- Outer Owl Carousel -->
        <div class="owl-carousel owl-theme">
            <!-- First Carousel Item -->
            <div class="item py-2">
                <form action="manage_cart.php" method="POST">
                    <div class="book">
                        <a href="preorderprodut.html?book=book16"><img src="images/prebook1.webp" alt="book1" class="img-fluid"></a>
                        <div class="newnoteworthy-content-text">
                            <h2 class="book-title">Before We Forget Kindness</h2>
                            <h3 class="book-author">Toshikazu Kawaguchi</h3>
                        </div>
                        <div class="price py-2">
                            <span>Rs.539</span>
                        </div>
                        <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Pre Order Now</button>
                        <input type="hidden" name="item_name" value="Before We Forget Kindness">
                        <input type="hidden" name="price" value="539">
                    </div>
                </form>
            </div>
            <!-- Second Carousel Item -->
            <div class="item py-2">
                <form action="manage_cart.php" method="POST">
                    <div class="book">
                        <a href="preorderprodut.html?book=book17"><img src="images/prebook2.webp" alt="book2" class="img-fluid"></a>
                        <div class="newnoteworthy-content-text">
                            <h2 class="book-title">The Life Impossible</h2>
                            <h3 class="book-author">Matt Haig</h3>
                        </div>
                        <div class="price py-2">
                            <span>Rs.719</span>
                        </div>
                        <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Pre Order Now</button>
                        <input type="hidden" name="item_name" value="The Life Impossible">
                        <input type="hidden" name="price" value="719">
                    </div>
                </form>
            </div>
            <!-- Third Carousel Item -->
            <div class="item py-2">
                <form action="manage_cart.php" method="POST">
                    <div class="book">
                        <a href="preorderprodut.html?book=book18"><img src="images/prebook3.webp" alt="book3" class="img-fluid"></a>
                        <div class="newnoteworthy-content-text">
                            <h2 class="book-title">The Golden Road</h2>
                            <h3 class="book-author">William Dalrymple</h3>
                        </div>
                        <div class="price py-2">
                            <span>Rs.899</span>
                        </div>
                        <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Pre Order Now</button>
                        <input type="hidden" name="item_name" value="The Golden Road">
                        <input type="hidden" name="price" value="899">
                    </div>
                </form>
            </div>
            <!-- Fourth Carousel Item -->
            <div class="item py-2">
                <form action="manage_cart.php" method="POST">
                    <div class="book">
                        <a href="preorderprodut.html?book=book19"><img src="images/prebook4.webp" alt="book4" class="img-fluid"></a>
                        <div class="newnoteworthy-content-text">
                            <h2 class="book-title">Diary Of A Wimpy Kid</h2>
                            <h3 class="book-author">Jeff Kinney</h3>
                        </div>
                        <div class="price py-2">
                            <span>Rs.519</span>
                        </div>
                        <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Pre Order Now</button>
                        <input type="hidden" name="item_name" value="Diary Of A Wimpy Kid">
                        <input type="hidden" name="price" value="519">
                    </div>
                </form>
            </div>
            <!-- Fifth Carousel Item -->
            <div class="item py-2">
                <form action="manage_cart.php" method="POST">
                    <div class="book">
                        <a href="preorderprodut.html?book=book20"><img src="images/prebook5.webp" alt="book5" class="img-fluid"></a>
                        <div class="newnoteworthy-content-text">
                            <h2 class="book-title">The Naga Warriors 1</h2>
                            <h3 class="book-author">Akshat Gupta</h3>
                        </div>
                        <div class="price py-2">
                            <span>Rs.225</span>
                        </div>
                        <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Pre Order Now</button>
                        <input type="hidden" name="item_name" value="The Naga Warriors 1">
                        <input type="hidden" name="price" value="225">
                    </div>
                </form>
            </div>
        </div>
        <!-- End Outer Owl Carousel -->
    </div>
</section>

<!-- Half Priced Books -->
<section id="halfpricedbooks">
            <div class="container py-5">
                <h1 class="newnoteworthy-heading">Half Priced Books</h1>
                <hr>
                <!-- Outer Owl Carousel -->
                <div class="owl-carousel owl-theme">
                    <!-- First Carousel Item -->
                    <div class="item py-2">
                    <form action="manage_cart.php" method="POST">
                        <div class="book">
                            <a href="saleproductpage.html?book=book21"><img src="images/hpbook1.webp" alt="book1" class="img-fluid">
                                <div class="newnoteworthy-content-text">
                                    <h2 class="book-title">Unfinished</h2>
                                    <h3 class="book-author">Priyanka Chopra</h3>
                                </div>
                            </a>
                            <div class="price py-2">
                                <span id="originalPrice" class="original-price">Rs.800<br></span>
                                <span id="discount" class="discount-tag">(50% off)</span>
                            </div>
                            <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                            <input type="hidden" name="item_name" value="Unfinished">
                            <input type="hidden" name="price" value="800">
                            <input type="hidden" name="discount" value="50">
                        </div>
                    </form>
                </div>

                <!-- Second Carousel Item -->
                <div class="item py-2">
                <form action="manage_cart.php" method="POST">
                    <div class="book">
                        <a href="saleproductpage.html?book=book22"><img src="images/hpbook2.jpg" alt="book2" class="img-fluid">
                            <div class="newnoteworthy-content-text">
                                <h2 class="book-title">Impressions Of Rajasthan</h2>
                                <h3 class="book-author">Carisse Busquet<br>Gerard Busquet</h3>
                            </div>
                        </a>
                        <div class="price py-2">
                            <span id="originalPrice" class="original-price">Rs.1000<br></span>
                            <span id="discount" class="discount-tag">(50% off)</span>
                        </div>
                        <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                        <input type="hidden" name="item_name" value="Impressions Of Rajasthan">
                        <input type="hidden" name="price" value="1000">
                        <input type="hidden" name="discount" value="50">
                    </div>
                </form>
            </div>

            <!-- Third Carousel Item -->
            <div class="item py-2">
            <form action="manage_cart.php" method="POST">
                <div class="book">
                    <a href="saleproductpage.html?book=book23"><img src="images/hpbook3.avif" alt="book3" class="img-fluid">
                        <div class="newnoteworthy-content-text">
                            <h2 class="book-title">Between Bombay & Mumbai</h2>
                            <h3 class="book-author">Fawzan Husain<br>Ashok Hegde</h3>
                        </div>
                    </a>
                    <div class="price py-2">
                        <span id="originalPrice" class="original-price">Rs.2500<br></span>
                        <span id="discount" class="discount-tag">(50% off)</span>
                    </div>
                    <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                    <input type="hidden" name="item_name" value="Between Bombay & Mumbai">
                    <input type="hidden" name="price" value="2500">
                    <input type="hidden" name="discount" value="50">
                </div>
            </form>
        </div>

        <div class="item py-2">
        <form action="manage_cart.php" method="POST">
            <div class="book">
                <a href="saleproductpage.html?book=book24"><img src="images/hpbook4.jpg" alt="book4" class="img-fluid">
                    <div class="newnoteworthy-content-text">
                        <h2 class="book-title">Exotic Indian Interiors</h2>
                        <h3 class="book-author">Tarun Chopra</h3>
                    </div>
                </a>
                <div class="price py-2">
                    <span id="originalPrice" class="original-price">Rs.1250<br></span>
                    <span id="discount" class="discount-tag">(50% off)</span>
                </div>
                <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
                <input type="hidden" name="item_name" value="Exotic Indian Interiors">
                <input type="hidden" name="price" value="1250">
                <input type="hidden" name="discount" value="50">
            </div>
        </form>
    </div>

    <div class="item py-2">
    <form action="manage_cart.php" method="POST">
        <div class="book">
            <a href="saleproductpage.html?book=book25"><img src="images/hpbook5.webp" alt="book5" class="img-fluid">
                <div class="newnoteworthy-content-text">
                    <h2 class="book-title">Style Your Perfect Wedding</h2>
                    <h3 class="book-author">DK</h3>
                </div>
            </a>
            <div class="price py-2">
                <span id="originalPrice" class="original-price">Rs.2000<br></span>
                <span id="discount" class="discount-tag">(50% off)</span>
            </div>
            <button type="submit" name="add_to_cart" class="btn btn-warning font-size-12">Add to Bag</button>
            <input type="hidden" name="item_name" value="Style Your Perfect Wedding">
            <input type="hidden" name="price" value="2000">
            <input type="hidden" name="discount" value="50">
        </div>
    </form>
</div>
</div>
</div>
<!-- End Outer Owl Carousel -->
</div>
</section>

        <!--artist section-->
        <section id="Featuredauthors">
            <div class="container py-5">
                <h1 class="newnoteworthy-heading">Featured Authors</h1>
                <hr>
                <!-- Outer Owl Carousel -->
                <div class="owl-carousel owl-theme">
                    <div class="item py-2">
                        <div class="book artist-section-image">
                            <a href="#"><img src="images/artist1.webp" alt="book4" class="img-fluid"></a>
                            <div class="newnoteworthy-content-text">
                                <h2>Amish Tripathi</h2>
                            </div>
                        </div>
                    </div>
                    <div class="item py-2">
                        <div class="book artist-section-image">
                            <a href="#"><img src="images/artist2.webp" alt="book5" class="img-fluid"></a>
                            <div class="newnoteworthy-content-text">
                                <h2>Chirag Gander</h2>
                            </div>
                        </div>
                    </div>
                    <div class="item py-2">
                        <div class="book artist-section-image">
                            <a href="#"><img src="images/artist3.jpg" alt="book4" class="img-fluid"></a>
                            <div class="newnoteworthy-content-text">
                                <h2>Maria Isabel</h2>
                            </div>
                        </div>
                    </div>
                    <div class="item py-2">
                        <div class="book artist-section-image">
                            <a href="#"><img src="images/artist4.jpg" alt="book4" class="img-fluid"></a>
                            <div class="newnoteworthy-content-text">
                                <h2>Keigo Higashino</h2>
                            </div>
                        </div>
                    </div>
                    <div class="item py-2">
                        <div class="book artist-section-image">
                            <a href="#"><img src="images/artist5.jpg" alt="book4" class="img-fluid"></a>
                            <div class="newnoteworthy-content-text">
                                <h2>Durjoy Dutta</h2>
                            </div>
                        </div>
                    </div>
                    <div class="item py-2">
                        <div class="book artist-section-image">
                            <a href="#"><img src="images/artist6.webp" alt="book4" class="img-fluid"></a>
                            <div class="newnoteworthy-content-text">
                                <h2>Jeff Kiney</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Outer Owl Carousel -->
            </div>
        </section>
        <!--artist section-->
    </main>

    <!-- Footer -->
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

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha256-pTxD+DSzIwmwhOqTFN+DB+nHjO4iAsbgfyFq5K5bcE0=" crossorigin="anonymous"></script>

    <!-- Custom JavaScript -->
    <script src="index.js"></script>
</body>

</html>