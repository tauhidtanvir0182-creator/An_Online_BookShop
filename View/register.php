<?php
require_once __DIR__ . "/../auth.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BookNest - Registration</title>
    <link rel="stylesheet" href="../assets/register.css">
</head>
<body>

    <header class="site-header">
        <h1>BookNest</h1>
        <p>Create your customer account</p>

        <nav class="nav">
            <a href="../index.html">Home</a>
            <a href="../View/register.php" class="active">Register</a>
            <a href="../View/login.php">Login</a>
            <a href="../View/profile.php">My Profile</a>
        </nav>
    </header>

    <button id="themeBtn" class="theme-button">Dark Mode</button>

    <main>
        <div class="form-wrapper">

            <div class="form-heading">
                <h2>Join Our BookNest Community</h2>
                <p>Create your account and start your journey.</p>
            </div>

            <form id="registerForm" action="../Controller/registerValidation.php" method="post" novalidate>
<input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

                <fieldset>
                    <legend>Create Your Account</legend>

                    <label for="name">Full Name:</label>
                    <input type="text" id="name" value="<?= e($name ?? "") ?>" name="full_name"
                           placeholder="Enter your full name">
                    <p id="nameError" class="error"><?= e($errors["name"] ?? "") ?></p>

                    <label for="email">Email Address:</label>
                    <input type="text" id="email" value="<?= e($email ?? "") ?>" name="email"
                           placeholder="example@gmail.com">
                    <p id="emailMessage"></p>
<p id="emailError" class="error"><?= e($errors["email"] ?? "") ?></p>

                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password"
                           placeholder="Create a password">
                    <p id="passwordError" class="error"><?= e($errors["password"] ?? "") ?></p>

                    <label for="confirmPassword">Confirm Password:</label>
                    <input type="password" id="confirmPassword" name="confirm_password"
                           placeholder="Enter password again">
                    <p id="confirmError" class="error"><?= e($errors["confirm"] ?? "") ?></p>

                    <label for="phone">Phone Number:</label>
                    <input type="text" id="phone" value="<?= e($phone ?? "") ?>" name="phone"
                           placeholder="Enter phone number">
                    <p id="phoneError" class="error"><?= e($errors["phone"] ?? "") ?></p>

                    <label for="address">Address:</label>
                    <textarea id="address" name="address"
                              rows="4"
                              placeholder="Enter your address"><?= e($address ?? "") ?></textarea>
                    <p id="addressError" class="error"><?= e($errors["address"] ?? "") ?></p>

                    <div class="terms">
                        <input type="checkbox" id="terms" name="terms" <?= isset($_POST["terms"]) ? "checked" : "" ?>>
                        <label for="terms">
                            I agree to the terms and conditions.
                        </label>
                    </div>

                    <p id="termsError" class="error"><?= e($errors["terms"] ?? "") ?></p>
                    <p id="errorMessage" class="error"><?= e($errors["form"] ?? "") ?></p>

                    <button type="submit" id="registerBtn">
                        Create Account
                    </button>

                </fieldset>

            </form>

            <p class="bottom-text">
                Already have an account?
                <a href="../View/login.php">Login here</a>
            </p>

        </div>
    </main>

    <footer>
        <p>BookNest - Your Trusted Online Bookstore</p>
    </footer>

    <script src="../assets/theme.js"></script>
    <script src="../assets/register.js"></script>

</body>
</html>
