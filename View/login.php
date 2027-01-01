<?php
require_once __DIR__ . "/../auth.php";
$loginError = $_SESSION["LoginError"] ?? "";
$message = $_SESSION["LoginMessage"] ?? "";
$email = $_SESSION["LoginEmail"] ?? textInput($_COOKIE, "RememberedEmail");
$remember = $_SESSION["LoginRemember"] ?? isset($_COOKIE["RememberedEmail"]);
unset($_SESSION["LoginRemember"]);
$noAccount = isset($_SESSION["NoAccount"]);
unset($_SESSION["NoAccount"]);
unset($_SESSION["LoginError"], $_SESSION["LoginMessage"], $_SESSION["LoginEmail"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BookNest - Login</title>
    <link rel="stylesheet" href="../assets/login.css">
</head>
<body>

    <header class="site-header">
        <h1>BookNest</h1>
        <p>Welcome back to your reading corner.</p>

        <nav class="nav">
            <a href="../index.html">Home</a>
            <a href="register.php">Register</a>
            <a href="login.php" class="active">Login</a>
            <a href="profile.php">My Profile</a>
        </nav>
    </header>

    <button id="themeBtn" class="theme-button">Dark Mode</button>

    <main>
        <div class="login-container">

            <div class="login-icon">📚</div>

            <h2>Welcome Back!</h2>
            <p>Login to continue your BookNest journey.</p>

            <form id="loginForm" action="../Controller/loginValidation.php" method="post" novalidate>
<input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

                <label for="email">Email Address:</label>
                <input type="text" id="email" name="email" value="<?= e($email) ?>"
                       placeholder="Enter your email">
                <p id="emailError" class="error"></p>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password"
                       placeholder="Enter your password">
                <p id="passwordError" class="error"></p>

                <input type="checkbox" id="remember" name="remember" <?= $remember ? "checked" : "" ?>>
<label for="remember">Remember my email</label>
<p><?= e($message) ?></p>
<p id="loginError" class="error"><?= e($loginError) ?></p>

                <button type="submit" id="loginBtn">
                    Login
                </button>

            </form>

            <p class="bottom-text">
                New to BookNest?
                <a href="register.php">Create an account</a>
            </p>

        </div>
    </main>

    <footer>
        <p>BookNest - Your Trusted Online Bookstore</p>
    </footer>

    <?php if ($noAccount) { ?>
    <script>
        alert("No account found. Please create an account first.");
    </script>
    <?php } ?>

    <script src="../assets/theme.js"></script>
    <script src="../assets/login.js"></script>

</body>
</html>
