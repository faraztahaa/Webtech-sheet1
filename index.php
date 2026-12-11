<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - Home</title>
</head>

<body>
    <header>
        <?php
        $welcomeText = 'Welcome to ProJersey Hub! Explore our premium cricket and football kits.';
        ?>
        <p><?= htmlspecialchars($welcomeText, ENT_QUOTES, 'UTF-8') ?></p>

        <!-- Main Site Navigation -->
        <nav aria-label="Main Navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Customer Login</a></li>
                <li><a href="about.php">About the Seller</a></li>
            </ul>
        </nav>

        <div class="display-controls">
            <button type="button" id="themeButton">Dark mode</button>
        </div>
    </header>

    <hr>

    <main>
        <section>
            <h2>Welcome to Our Store</h2>
            <p>Select a category below to browse our authentic match-day collections.</p>
        </section>

        <section>
            <h2>Shop by Category</h2>
            <!-- Category Navigation fulfilling the 2x2 requirement -->
            <nav aria-label="Category Navigation">
                <ul>
                    <li>
                        <strong><a href="cricketList.php">Cricket Kits</a></strong>
                        <ul>
                            <li><a href="t20List.php">T20 Edition Jerseys</a></li>
                            <li><a href="odiList.php">ODI Edition Jerseys</a></li>
                        </ul>
                    </li>
                    <br>
                    <li>
                        <strong><a href="footballList.php">Football Kits</a></strong>
                        <ul>
                            <li><a href="homeKitsList.php">Home Kits</a></li>
                            <li><a href="awayKitsList.php">Away Kits</a></li>
                        </ul>
                    </li>
                </ul>
            </nav>
        </section>
    </main>

    <hr>

    <footer>
        <p>&copy; 2026 ProJersey Hub. All rights reserved.</p>
        <p> emergency links</p>
        <p><a class="primary-link" href="t20List.php"> directly to our most famous jerseys</a></p>
        <p><a class="secondary-link " href="login.php"> alt route to login hehe</a></p>
    </footer>

    <script src="display.js"></script>

</body>

</html>