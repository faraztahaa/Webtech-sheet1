<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="mystyle.css">
    <title>ProJersey Hub - About the Seller</title>
</head>
<body>
    <header>
        <h1>ProJersey Hub</h1>
        <p>Premium Cricket and Football Kits</p>
        
        <!-- Main Site Navigation -->
        <nav aria-label="Main Navigation">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="login.php">Customer Login</a></li>
                <li><a href="about.php">About the Seller</a></li>
            </ul>
        </nav>
    </header>

    <hr>

    <main>
        <section>
            <h2>About the Seller</h2>
            <?php
            $aboutText = 'ProJersey Hub is a web shop for cricket and football jerseys. Our team created it for the Web Technologies course.';
            ?>
            <p><?= htmlspecialchars($aboutText, ENT_QUOTES, 'UTF-8') ?></p>        </section>

        <section>
            <h2>Contact & Imprint Information</h2>
            <!-- The <address> tag is the semantically correct way to supply contact info in HTML5 -->
            <address>
                <strong>Web Shop Owner:</strong> Muhammad Faraz Taha<br>
                <strong>Business Address:</strong> Esplanade 10, 85049 Ingolstadt, Germany<br>
                <strong>Phone Number:</strong> +49 151 1234 5678<br>
                <strong>Email:</strong> support@projerseyhub.local
            </address>
        </section>
    </main>

    <hr>

    <footer>
        <p>&copy; 2026 ProJersey Hub. All rights reserved.</p>
    </footer>
    <script src="display.js"></script>
</body>
</html>