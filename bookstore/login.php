<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Book Bazaar</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" integrity="sha512-tS3S5qG0BlhnQROyJXvNjeEM4UpMXHrQfTGmbQ1gKmelCxlSEBUaxhRBj/EFTzpbP4RVSrpEikbmdJobCvhE3g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" integrity="sha512-sMXtMNL1zRzolHYKEujM2AqCLUR9F2C4/05cdbxjjLSRvMQIciEPCQZo++nk7go3BtSuK9kfa/s+a4f4i5pLkw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Fontawesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Your custom CSS -->
    <link rel="stylesheet" href="style.css" />

    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 80px;
            height: 100vh;
            margin: 0;
            background-image: url("https://cdn.shopify.com/s/files/1/0648/3066/9017/files/SignIn_d042cc21-da30-4fa8-83ea-fbaac6e548e9.jpg?v=1689674498");
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
        }

        .login-container{
            background-color: rgb(217, 233, 248);
            padding: 20px;
            border-radius: 10px;
        }

        .btn-black{
            border: none;
            background-color: rgb(158, 67, 67);
            color: white;
        }

        .login-container h2{
            color: rgb(158, 67, 67);
        }

        .error-message {
            color: red;
            font-size: 14px;
            display: none;
        }

        .valid {
            border-color: green;
        }

        .invalid {
            border-color: red;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Login</h2>
        <form action="loginprocess.php" method="POST">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" class="form-control" id="username" placeholder="Enter your username" required>
                <small id="usernameError" class="error-message">Username is required</small>
            </div>
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
                <small id="passwordError" class="error-message">Password must be at least 6 characters long</small>
            </div>
            <button type="submit" class="btn-black mt-4">Login</button>
            <div class="text-center mt-3">
                <a href="signup.php">Don't have an account? Sign Up</a>
            </div>
            <div class="text-center mt-3">
                <a href="adminlogin.php">Admin Login</a>
            </div>
        </form>
    </div>

    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js" integrity="sha256-pTxD+DSzIwmwhOqTFN+DB+nHjO4iAsbgfyFq5K5bcE0=" crossorigin="anonymous"></script>

    <!-- Custom JavaScript -->
    <script src="index.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector('form');
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            const usernameError = document.getElementById('usernameError');
            const passwordError = document.getElementById('passwordError');

            username.addEventListener('input', function() {
                if (username.value.trim() === '') {
                    usernameError.textContent = "Username is required";
                    usernameError.style.display = 'block';
                    username.classList.remove('valid');
                    username.classList.add('invalid');
                } else {
                    usernameError.style.display = 'none';
                    username.classList.remove('invalid');
                    username.classList.add('valid');
                }
            });

            password.addEventListener('input', function() {
                if (password.value.length < 3) {
                    passwordError.textContent = "Password must be at least 3 characters long";
                    passwordError.style.display = 'block';
                    password.classList.remove('valid');
                    password.classList.add('invalid');
                } else {
                    passwordError.style.display = 'none';
                    password.classList.remove('invalid');
                    password.classList.add('valid');
                }
            });

            form.addEventListener('submit', function(event) {
                let valid = true;

                // Final check for username
                if (username.value.trim() === '') {
                    usernameError.textContent = "Username is required";
                    usernameError.style.display = 'block';
                    username.classList.add('invalid');
                    valid = false;
                }

                // Final check for password
                if (password.value.length < 3) {
                    passwordError.textContent = "Password must be at least 3 characters long";
                    passwordError.style.display = 'block';
                    password.classList.add('invalid');
                    valid = false;
                }

                // Prevent form submission if validation fails
                if (!valid) {
                    event.preventDefault();
                }
            });
        });
    </script>

</body>
</html>
