<?php
// VIEW: HTML only. It shows the data it is handed and changes nothing.

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

function render(string $page, array $data): void
{
    viewHeader($page, $data["loggedIn"], $data["dark"]);

    if ($page === "register") {
        viewRegister($data["csrf"]);
    } elseif ($page === "login") {
        viewLogin($data["csrf"], $data["remember"]);
    } elseif ($page === "profile") {
        viewProfile($data["loggedIn"], $data["name"], $data["csrf"]);
    } else {
        viewHome();
    }
}

function viewHeader(string $page, bool $loggedIn, bool $dark): void
{
    $titles = ["home" => "Home", "register" => "Registration",
               "login" => "Login", "profile" => "My Profile"];
    $taglines = ["home" => "Your little corner of stories.",
                 "register" => "Create your customer account",
                 "login" => "Welcome back to your reading corner.",
                 "profile" => "Your personal reading space."];
    $style = $page === "home" ? "index" : $page;
    $menu = ["home" => "Home", "register" => "Register",
             "login" => "Login", "profile" => "My Profile"];
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BookNest - <?= e($titles[$page]) ?></title>
    <link rel="stylesheet" href="assets/<?= e($style) ?>.css">
</head>
<body class="<?= $dark ? "dark-mode" : "" ?>">

    <header class="site-header">
        <div class="brand">
            <h1>BookNest</h1>
            <p><?= e($taglines[$page]) ?></p>
        </div>

        <nav class="nav">
        <?php foreach ($menu as $key => $label): ?>
            <a href="controller.php?page=<?= $key ?>" class="<?= $key === $page ? "active" : "" ?>"><?= $label ?></a>
        <?php endforeach; ?>
        </nav>
    </header>

    <button id="themeBtn" class="theme-button"><?= $dark ? "Light Mode" : "Dark Mode" ?></button>
<?php
}

function viewHome(): void
{
    ?>
    <main>
        <section class="hero">
            <div class="hero-content">
                <p class="small-heading">WELCOME TO BOOKNEST</p>
                <h2>Every book opens a new world.</h2>
                <p>
                    Discover stories, explore new ideas and find
                    your next favourite book with BookNest.
                </p>

                <a href="controller.php?page=register" class="main-button">
                    Create Your Account
                </a>

                <p class="login-text">
                    Already a member?
                    <a href="controller.php?page=login">Login here</a>
                </p>
            </div>

            <div class="hero-card">
                <div class="book-icon">📚</div>
                <h3>A World of Books</h3>
                <p>Read. Discover. Imagine.</p>
            </div>
        </section>

        <section class="features">
            <h2>Why BookNest?</h2>
            <p class="section-description">
                A simple place to manage your reading experience.
            </p>

            <div class="feature-container">
                <div class="feature-card">
                    <span>📖</span>
                    <h3>Discover Books</h3>
                    <p>Explore different stories and reading interests.</p>
                </div>

                <div class="feature-card">
                    <span>👤</span>
                    <h3>Your Account</h3>
                    <p>Create and manage your personal account.</p>
                </div>

                <div class="feature-card">
                    <span>✨</span>
                    <h3>Easy Experience</h3>
                    <p>Enjoy a simple and comfortable interface.</p>
                </div>
            </div>
        </section>

        <section class="welcome-section">
            <h2>Start Your Reading Journey</h2>
            <p>
                Join BookNest and make your reading experience
                more organised and enjoyable.
            </p>
            <a href="controller.php?page=register" class="main-button">
                Join BookNest
            </a>
        </section>
    </main>

    <footer>
        <p>BookNest - Your Trusted Online Bookstore</p>
        <p>Read More. Imagine More.</p>
    </footer>

    <script src="assets/theme.js"></script>
</body>
</html>
<?php
}

function viewRegister(string $csrf): void
{
    ?>
    <main>
        <div class="form-wrapper">

            <div class="form-heading">
                <h2>Join Our BookNest Community</h2>
                <p>Create your account and start your journey.</p>
            </div>

            <form id="registerForm" method="post" action="controller.php?action=register" novalidate>

                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

                <fieldset>
                    <legend>Create Your Account</legend>

                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="full_name"
                           placeholder="Enter your full name">
                    <p id="nameError" class="error"></p>

                    <label for="email">Email Address:</label>
                    <input type="text" id="email" name="email"
                           placeholder="example@gmail.com">
                    <p id="emailError" class="error"></p>

                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password"
                           placeholder="Create a password">
                    <p id="passwordError" class="error"></p>

                    <label for="confirmPassword">Confirm Password:</label>
                    <input type="password" id="confirmPassword" name="confirm_password"
                           placeholder="Enter password again">
                    <p id="confirmError" class="error"></p>

                    <label for="phone">Phone Number:</label>
                    <input type="text" id="phone" name="phone"
                           placeholder="Enter phone number">
                    <p id="phoneError" class="error"></p>

                    <label for="address">Address:</label>
                    <textarea id="address" name="address"
                              rows="4"
                              placeholder="Enter your address"></textarea>
                    <p id="addressError" class="error"></p>

                    <div class="terms">
                        <input type="checkbox" id="terms" name="terms" value="yes">
                        <label for="terms">
                            I agree to the terms and conditions.
                        </label>
                    </div>

                    <p id="termsError" class="error"></p>
                    <p id="errorMessage"></p>

                    <button type="submit" id="registerBtn">
                        Create Account
                    </button>

                </fieldset>

            </form>

            <p class="bottom-text">
                Already have an account?
                <a href="controller.php?page=login">Login here</a>
            </p>

        </div>
    </main>

    <footer>
        <p>BookNest - Your Trusted Online Bookstore</p>
    </footer>

    <script src="assets/theme.js"></script>
    <script src="assets/register.js"></script>
</body>
</html>
<?php
}

function viewLogin(string $csrf, string $remember): void
{
    ?>
    <main>
        <div class="login-container">

            <div class="login-icon">📚</div>

            <h2>Welcome Back!</h2>
            <p>Login to continue your BookNest journey.</p>

            <form id="loginForm" method="post" action="controller.php?action=login" novalidate>

                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">

                <label for="email">Email Address:</label>
                <input type="text" id="email" name="email"
                       value="<?= e($remember) ?>"
                       placeholder="Enter your email">
                <p id="emailError" class="error"></p>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password"
                       placeholder="Enter your password">
                <p id="passwordError" class="error"></p>

                <label class="remember">
                    <input type="checkbox" name="remember" value="yes" <?= $remember !== "" ? "checked" : "" ?>>
                    Remember my email
                </label>

                <p id="loginError" class="error"></p>

                <button type="submit" id="loginBtn">
                    Login
                </button>

            </form>

            <p class="bottom-text">
                New to BookNest?
                <a href="controller.php?page=register">Create an account</a>
            </p>

        </div>
    </main>

    <footer>
        <p>BookNest - Your Trusted Online Bookstore</p>
    </footer>

    <script src="assets/theme.js"></script>
    <script src="assets/login.js"></script>
</body>
</html>
<?php
}

function viewProfile(bool $loggedIn, string $name, string $csrf): void
{
    ?>
    <main>

        <section class="profile-banner">
            <div class="profile-avatar">👤</div>

            <div>
                <h2><?= $loggedIn ? "Welcome, " . e($name) . "!" : "Welcome to Your Profile!" ?></h2>
                <p>Manage your BookNest account in one place.</p>
            </div>
        </section>

        <section class="dashboard">

            <div class="profile-card">
                <h2>Account Information</h2>

                <div class="profile-details">
                    <div class="detail">
                        <span>👤</span>
                        <div>
                            <h3>Full Name</h3>
                            <p id="p-name"><?= $loggedIn ? "Loading..." : "Not provided yet" ?></p>
                        </div>
                    </div>

                    <div class="detail">
                        <span>✉️</span>
                        <div>
                            <h3>Email Address</h3>
                            <p id="p-email"><?= $loggedIn ? "Loading..." : "Not provided yet" ?></p>
                        </div>
                    </div>

                    <div class="detail">
                        <span>📞</span>
                        <div>
                            <h3>Phone Number</h3>
                            <p id="p-phone"><?= $loggedIn ? "Loading..." : "Not provided yet" ?></p>
                        </div>
                    </div>

                    <div class="detail">
                        <span>📍</span>
                        <div>
                            <h3>Address</h3>
                            <p id="p-address"><?= $loggedIn ? "Loading..." : "Not provided yet" ?></p>
                        </div>
                    </div>
                </div>

                <?php if ($loggedIn): ?>
                    <div class="detail">
                        <span>📅</span>
                        <div>
                            <h3>Member Since</h3>
                            <p id="p-joined">Loading...</p>
                        </div>
                    </div>

                    <p id="profileStatus" role="status"></p>
                <?php else: ?>
                    <a href="controller.php?page=register" class="profile-button">
                    Create Account
                </a>
                <?php endif; ?>
            </div>

            <div class="side-content">

                <div class="welcome-card">
                    <h2>📚 Your Reading Corner</h2>
                    <p>
                        Every reader has a story.
                        Start discovering yours with BookNest.
                    </p>
                    <a href="controller.php?page=home">Explore Home</a>
                </div>

                <div class="quick-card">
                    <h2>Quick Links</h2>

                    <a href="controller.php?page=home">🏠 Home Page</a>
                    <a href="controller.php?page=register">📝 Create Account</a>
                    <a href="controller.php?page=login">🔑 Login</a>
                </div>

                <?php if ($loggedIn): ?>
                <div class="logout-card">
                    <h3>Leaving BookNest?</h3>
                    <p>You can return whenever you want.</p>
                    <form method="post" action="controller.php?action=logout">
                        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                        <button type="submit">Logout</button>
                    </form>
                </div>
                <?php endif; ?>

            </div>

        </section>

    </main>

    <footer>
        <p>BookNest - Your Trusted Online Bookstore</p>
    </footer>

    <script src="assets/theme.js"></script>
    <script src="assets/profile.js"></script>
</body>
</html>
<?php
}
