<?php
require_once __DIR__ . "/../auth.php";
$pageTitle = "Login";
$css = "manage.css";
$username = $_SESSION["oldUsername"] ?? textInput($_COOKIE, "rememberedUser");
unset($_SESSION["oldUsername"]);
require __DIR__ . "/header.php";
?>
<section class="panel">
    <form action="../Controller/loginValidation.php" method="post">
        <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
        <div class="form-group"><label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($username) ?>" required></div>
        <div class="form-group"><label for="password">Password</label>
            <input type="password" id="password" name="password" required></div>
        <p><label><input type="checkbox" name="remember" style="width:auto"> Remember my username</label></p>
        <button type="submit">Login</button>
    </form>
</section>
<?php require __DIR__ . "/footer.php"; ?>
