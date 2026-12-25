
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            WE Student Portal
        </a>

        <div class="navbar-nav ms-auto">

            <?php if (isset($_SESSION['user_id'])) { ?>

                <span class="navbar-text text-white me-3">
                    Hi,
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>

                <a href="logout.php" class="nav-link text-white">
                    Logout
                </a>

            <?php } else { ?>

                <a href="login.php" class="nav-link text-white">
                    Login
                </a>

            <?php } ?>

        </div>

    </div>

</nav>