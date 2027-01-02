

<?php
$errors = $errors ?? [];

$name = $name ?? "";
$gender = $gender ?? "";
$email = $email ?? "";
$phone = $phone ?? "";
$adminId = $adminId ?? "";
$role = $role ?? "";
$message = $message ?? "";
$terms = $terms ?? "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Registration | BookNest</title>

    <link rel="stylesheet" href="../assets/admin-register.css">
    <script src="../assets/admin-register.js" defer></script>
</head>

<body>

    <div id="register">

        <h1>BookNest</h1>
        <h2>Admin Registration</h2>

        <p>Create your admin profile to access the dashboard.</p>

        <!-- PHP Database Error -->
        <?php if (!empty($errors["database"])): ?>
            <p style="color:red;">
                <?= htmlspecialchars($errors["database"]) ?>
            </p>
        <?php endif; ?>

        <!-- Registration Success Message -->
        <?php if (isset($_GET["success"]) && $_GET["success"] === "1"): ?>
            <p style="color:green;">
                Admin registered successfully!
            </p>
        <?php endif; ?>

        <form id="registrationForm"
              action="../Controller/admin-register.php"
              method="POST">

            <!-- JavaScript Validation Message -->
            <p id="message"></p>

            <h3>Admin Profile</h3>

            <img id="profilePreview"
                 src="../assets/Images/profile.png"
                 alt="Admin Profile Picture">

            <br><br>

            <!-- Full Name -->
            <label for="adminName">Full Name:</label>

            <input type="text"
                   id="adminName"
                   name="name"
                   placeholder="Enter your full name"
                   value="<?= htmlspecialchars($name) ?>">

            <span style="color:red; display:block;">
                <?= htmlspecialchars($errors["name"] ?? "") ?>
            </span>

            <br><br>

            <!-- Gender -->
            <label for="gender">Gender:</label>

            <select id="gender" name="gender">
                <option value="">Select Gender</option>
                <option value="Male" <?= $gender === "Male" ? "selected" : "" ?>>Male</option>
                <option value="Female" <?= $gender === "Female" ? "selected" : "" ?>>Female</option>
                <option value="Other" <?= $gender === "Other" ? "selected" : "" ?>>Other</option>
            </select>

            <span style="color:red; display:block;">
                <?= htmlspecialchars($errors["gender"] ?? "") ?>
            </span>

            <br><br>

            <!-- Email -->
            <label for="email">Email Address:</label>

            <input type="email"
                   id="email"
                   name="email"
                   placeholder="Enter your email"
                   value="<?= htmlspecialchars($email) ?>">

            <span style="color:red; display:block;">
                <?= htmlspecialchars($errors["email"] ?? "") ?>
            </span>

            <br><br>

            <!-- Phone -->
            <label for="phone">Phone Number:</label>

            <input type="tel"
                   id="phone"
                   name="phone"
                   placeholder="Enter phone number"
                   value="<?= htmlspecialchars($phone) ?>">

            <span style="color:red; display:block;">
                <?= htmlspecialchars($errors["phone"] ?? "") ?>
            </span>
            <span id="phoneMessage"></span>
            <br><br>

            <!-- Admin ID -->
            <label for="adminID">Admin ID / Username:</label>

            <input type="text"
                   id="adminID"
                   name="admin_id"
                   placeholder="Create admin ID"
                   value="<?= htmlspecialchars($adminId) ?>">

            <span style="color:red; display:block;">
                <?= htmlspecialchars($errors["admin_id"] ?? "") ?>
            </span>
              
            <span id="adminIdMessage"></span>
            <br><br>

            <!-- Admin Role -->
            <label for="role">Admin Role:</label>

            <select id="role" name="role">
                <option value="">Select Role</option>
                <option value="Administrator" <?= $role === "Administrator" ? "selected" : "" ?>>Administrator</option>
                <option value="Inventory Manager" <?= $role === "Inventory Manager" ? "selected" : "" ?>>Inventory Manager</option>
                <option value="Order Manager" <?= $role === "Order Manager" ? "selected" : "" ?>>Order Manager</option>
            </select>

            <span style="color:red; display:block;">
                <?= htmlspecialchars($errors["role"] ?? "") ?>
            </span>

            <br><br>

            <!-- Password -->
            <label for="regPassword">Password:</label>

            <input type="password"
                   id="regPassword"
                   name="password"
                   placeholder="Create password">

            <span style="color:red; display:block;">
                <?= htmlspecialchars($errors["password"] ?? "") ?>
            </span>

            <br><br>

            <!-- Confirm Password -->
            <label for="confirmPassword">Confirm Password:</label>

            <input type="password"
                   id="confirmPassword"
                   name="confirm_password"
                   placeholder="Confirm password">

            <span style="color:red; display:block;">
                <?= htmlspecialchars($errors["confirm_password"] ?? "") ?>
            </span>

            <br><br>

            <!-- Additional Message -->
            <button type="button" id="messageBtn">
                Add a Message
            </button>

            <div id="messageBox" class="hidden">

                <h3>Additional Message</h3>

                <textarea id="adminMessage"
                          name="message"
                          rows="5"
                          placeholder="Write your message here..."><?= htmlspecialchars($message) ?></textarea>

                <span style="color:red; display:block;">
                    <?= htmlspecialchars($errors["message"] ?? "") ?>
                </span>

                <br><br>

                <button type="button" id="closeMessage">
                    Close
                </button>

            </div>

            <br><br>

            <!-- Terms and Conditions -->
            <label id="termsLabel">

                <input type="checkbox"
                       id="terms"
                       name="terms"
                       value="accepted"
                       <?= $terms === "accepted" ? "checked" : "" ?>>

                I agree to the Terms and Conditions

            </label>

            <span style="color:red; display:block;">
                <?= htmlspecialchars($errors["terms"] ?? "") ?>
            </span>

            <br><br>

            <!-- Register Button -->
            <button type="submit" id="registerBtn">
                Register
            </button>

        </form>

        <p>
            Already have an account?
            <a href="Admin.php">Login here</a>
        </p>

        <p>
            <a href="homepage.html">Back to BookNest</a>
        </p>

    </div>

</body>
</html>
