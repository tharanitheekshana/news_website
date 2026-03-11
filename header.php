<?php
// header.php
// Detect if we are in admin folder
$adminFolder = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
?>
<header>
    <div class="container">
        <h1>News</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <?php if($adminFolder): ?>
                <a href="../index.php" class="btn-home">Back to Home</a>
            <?php else: ?>
                <a href="login.php" class="btn-admin">Admin</a>
            <?php endif; ?>
        </nav>
    </div>
</header>