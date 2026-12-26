<?php
$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookNest - <?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="../assets/<?= e($css) ?>">
    <script src="../assets/script.js" defer></script>
</head>
<body>
    <div class="sticky-top">
        <header><h1 id="mainheading">BookNest</h1></header>
        <header><p class="tagline">Find your next favourite read.</p></header>
        <nav>
            <a href="books.php">Book Catalog</a>
            <a href="bookdetails.php">Book Details</a>
            <?php if (isAdmin()) { ?><a href="manage.php">Manage Books</a><?php } ?>
            <?php if (isset($_SESSION["userId"])) { ?>
                <span>Hello, <?= e($_SESSION["username"]) ?></span>
                <form action="../Controller/logout.php" method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <button type="submit">Logout</button>
                </form>
            <?php } else { ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php } ?>
        </nav>
    </div>
    <button type="button" id="darkModeBtn" onclick="changeMode()">Dark Mode</button>
    <main>
        <div class="page-intro"><h2 id="pageheading"><?= e($pageTitle) ?></h2></div>
        <?php if ($flash) { ?>
            <p class="message <?= e($flash[1]) ?>"><?= e($flash[0]) ?></p>
        <?php } ?>
