<?php require_once "cartFunctions.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="mystyle.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - Cricket Kits</title>
</head>
<body>
    <header>
        <h1>ProJersey Hub</h1>
        <p>Premium Cricket and Football Kits</p>
        
        <?php include "nav.php"; ?>
    </header>

    <hr>

    <main>
        <section>
            <h2>Cricket Kits</h2>
            <p>Select a cricket subcategory to view our authentic match-day jerseys.</p>
            
            <nav aria-label="Cricket Categories">
                <ul>
                    <li>
                        <h3><a href="t20List.php">T20 Edition Jerseys</a></h3>
                        <p>High-performance kits designed for the fast-paced T20 format.</p>
                    </li>
                    <li>
                        <h3><a href="odiList.php">ODI Edition Jerseys</a></h3>
                        <p>Classic 50-over match kits featuring traditional national colors.</p>
                    </li>
                </ul>
            </nav>
        </section>
    </main>

    <hr>

    <footer>
        <p>&copy; 2026 ProJersey Hub. All rights reserved.</p>
    </footer>
    <script src="display.js" defer></script>
    <script src="collection.js" defer></script>
    <script src="pricing.js" defer></script>
</body>
</html>