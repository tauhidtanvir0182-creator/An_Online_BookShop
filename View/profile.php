<?php
require_once __DIR__ . "/../auth.php";
requireLogin();
require_once __DIR__ . "/../Model/User.php";
$user = getUser($_SESSION["LoggedInId"]);
if (!$user) { die("Account not found."); }
$message = $_SESSION["ProfileMessage"] ?? "";
$old = $_SESSION["ProfileOld"] ?? $user;
unset($_SESSION["ProfileMessage"], $_SESSION["ProfileOld"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BookNest - My Profile</title>
    <link rel="stylesheet" href="../assets/profile.css">
</head>
<body>

    <header class="site-header">
        <h1>BookNest</h1>
        <p>Your personal reading space.</p>

        <nav class="nav">
            <a href="../index.html">Home</a>
            <a href="register.php">Register</a>
            <a href="login.php">Login</a>
            <a href="profile.php" class="active">My Profile</a>
        </nav>
    </header>

    <button id="themeBtn" class="theme-button">Dark Mode</button>

    <main>

        <section class="profile-banner">
            <div class="profile-avatar">👤</div>

            <div>
                <h2>Welcome to Your Profile!</h2>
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
<p><?= e($user["full_name"]) ?></p>
                        </div>
                    </div>

                    <div class="detail">
                        <span>✉️</span>
                        <div>
                            <h3>Email Address</h3>
<p><?= e($user["email"]) ?></p>
                        </div>
                    </div>

                    <div class="detail">
                        <span>📞</span>
                        <div>
                            <h3>Phone Number</h3>
<p><?= e($user["phone"]) ?></p>
                        </div>
                    </div>

                    <div class="detail">
                        <span>📍</span>
                        <div>
                            <h3>Address</h3>
<p><?= e($user["address"]) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="profile-card">
                <h2>Update Profile</h2>
                <p><?= e($message) ?></p>
                <form id="profileForm" action="../Controller/profileUpdate.php" method="post" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name" value="<?= e($old["full_name"]) ?>">
                    <p id="full_nameError" class="error"></p>
                    <label for="email">Email:</label>
                    <input type="text" id="email" name="email" value="<?= e($old["email"]) ?>">
                    <p id="emailError" class="error"></p>
                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone" value="<?= e($old["phone"]) ?>">
                    <p id="phoneError" class="error"></p>
                    <label for="address">Address:</label>
                    <input type="text" id="address" name="address" value="<?= e($old["address"]) ?>">
                    <p id="addressError" class="error"></p>
                    <button type="submit">Save Changes</button>
                </form>
            </div>

            <div class="side-content">

                <div class="welcome-card">
                    <h2>📚 Your Reading Corner</h2>
                    <p>
                        Every reader has a story.
                        Start discovering yours with BookNest.
                    </p>
                    <a href="../index.html">Explore Home</a>
                </div>

                <div class="quick-card">
                    <h2>Quick Links</h2>

                    <a href="../index.html">🏠 Home Page</a>
                    
                    
                </div>

                <div class="logout-card">
                    <h3>Leaving BookNest?</h3>
                    <p>You can return whenever you want.</p>
                    <form action="../Controller/logout.php" method="post">
<input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
<button type="submit">Logout</button>
</form>
                </div>

            </div>

        </section>

    </main>

    <footer>
        <p>BookNest - Your Trusted Online Bookstore</p>
    </footer>

    <script src="../assets/theme.js"></script>
    <script src="../assets/profile.js"></script>

</body>
</html>
