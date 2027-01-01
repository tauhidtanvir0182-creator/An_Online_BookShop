<?php
require_once __DIR__ . "/../auth.php";
$pageTitle = "Register";
$css = "manage.css";
$old = $_SESSION["old"] ?? ["", ""];
unset($_SESSION["old"]);
require __DIR__ . "/header.php";
?>
<section class="panel">
    <form action="../Controller/registerValidation.php" method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <div class="form-group"><label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($old[0]) ?>" pattern="[A-Za-z0-9_]{3,50}" required></div>
        <div class="form-group"><label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old[1]) ?>" required></div>
        <div class="form-group"><label for="password">Password (at least 6 characters)</label>
            <input type="password" id="password" name="password" minlength="6" required></div>
        <button type="submit">Register</button>
    </form>
</section>
<?php require __DIR__ . "/footer.php"; ?>
