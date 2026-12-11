
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - Customer Login</title>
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
    <section class="login-section"> <!-- makes it easier for us to target in task 2 -->
        <h2>Customer Login</h2>
        <p>Enter your username and password to access your customer area.</p>

        <!-- Placeholder action: server-side login will be added later. -->
        <form action="#" method="post" novalidate oninput="validateForm()" onsubmit="return validateForm()">
            <p>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" autocomplete="username" required>
            </p>

            <p>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </p>
            <button type="submit">Login</button>
        </form>

        <p class="logReg-prompt">
            Do not have an account yet?
            <a href="registration.php">Register</a>
        </p>
    </section>
</main>

<hr>

<footer>
    <p>&copy; 2026 ProJersey Hub. All rights reserved.</p>
</footer>

<!-- (ts1) Load the shared JavaScript validation file. -->
<script src="validation.js"></script>
<script src="display.js"></script>
</body>
</html>
