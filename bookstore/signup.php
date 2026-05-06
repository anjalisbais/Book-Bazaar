<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f0f0f0;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-image: url(images/signup.jpg);
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
    }

    .signup-form {
        background-color: #ffffff;
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0px 0px 10px 0px rgba(0,0,0,0.1);
        width: 300px;
    }

    .signup-form h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    .signup-form input[type="text"],
    .signup-form input[type="password"],
    .signup-form input[type="email"],
    .signup-form input[type="submit"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }

    .signup-form input[type="submit"] {
        background-color: #000000;
        color: white;
        border: none;
        cursor: pointer;
    }

    .signup-form input[type="submit"]:hover {
        background-color: #333333;
    }

    .error-message {
        color: red;
        font-size: 12px;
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
    <div class="signup-form">
        <h2>Sign Up</h2>
        <form action="signupprocess.php" method="POST">
            <input type="text" name="firstname" placeholder="First Name" required>
            <small id="firstnameError" class="error-message">First name should contain only letters.</small>
            <input type="text" name="lastname" placeholder="Last Name" required>
            <small id="lastnameError" class="error-message">Last name should contain only letters.</small>
            <input type="text" name="username" placeholder="Username" required>
            <small id="usernameError" class="error-message">Username should contain only letters and numbers.</small>
            <input type="password" name="password" placeholder="Create Password" required>
            <small id="passwordError" class="error-message">Password must be at least 6 characters long.</small>
            <input type="submit" value="Sign Up">
        </form>
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.querySelector('form');
        const firstname = document.querySelector('input[name="firstname"]');
        const lastname = document.querySelector('input[name="lastname"]');
        const username = document.querySelector('input[name="username"]');
        const password = document.querySelector('input[name="password"]');
        const firstnameError = document.getElementById('firstnameError');
        const lastnameError = document.getElementById('lastnameError');
        const usernameError = document.getElementById('usernameError');
        const passwordError = document.getElementById('passwordError');
        
        // Regular Expressions
        const namePattern = /^[a-zA-Z]+$/;  // For names (only letters)
        const usernamePattern = /^[a-zA-Z0-9]+$/;  // For username (letters and numbers)

        // Real-time validation for first name
        firstname.addEventListener('input', function() {
            if (!namePattern.test(firstname.value)) {
                firstnameError.style.display = 'block';
                firstname.classList.remove('valid');
                firstname.classList.add('invalid');
            } else {
                firstnameError.style.display = 'none';
                firstname.classList.remove('invalid');
                firstname.classList.add('valid');
            }
        });

        // Real-time validation for last name
        lastname.addEventListener('input', function() {
            if (!namePattern.test(lastname.value)) {
                lastnameError.style.display = 'block';
                lastname.classList.remove('valid');
                lastname.classList.add('invalid');
            } else {
                lastnameError.style.display = 'none';
                lastname.classList.remove('invalid');
                lastname.classList.add('valid');
            }
        });

        // Real-time validation for username
        username.addEventListener('input', function() {
            if (!usernamePattern.test(username.value)) {
                usernameError.style.display = 'block';
                username.classList.remove('valid');
                username.classList.add('invalid');
            } else {
                usernameError.style.display = 'none';
                username.classList.remove('invalid');
                username.classList.add('valid');
            }
        });

        // Real-time validation for password
        password.addEventListener('input', function() {
            if (password.value.length < 3) {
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

            // Final check for first name
            if (!namePattern.test(firstname.value)) {
                firstnameError.style.display = 'block';
                firstname.classList.add('invalid');
                valid = false;
            }

            // Final check for last name
            if (!namePattern.test(lastname.value)) {
                lastnameError.style.display = 'block';
                lastname.classList.add('invalid');
                valid = false;
            }

            // Final check for username
            if (!usernamePattern.test(username.value)) {
                usernameError.style.display = 'block';
                username.classList.add('invalid');
                valid = false;
            }

            // Final check for password
            if (password.value.length < 3) {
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
