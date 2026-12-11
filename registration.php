
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - Customer Registration</title>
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
    <section class="registration-section">
        <h2>Customer Registration</h2>
        <p>Create an account to join ProJersey Hub.</p>

        <!-- (ts1) Server-side registration is still a placeholder; password confirmation is now checked in JavaScript. -->

        <!-- (ts1) Validate while typing and before submitting; use our own validation for empty fields too. -->
        <form id="registrationForm" action="#" method="post" novalidate oninput="validateForm()" onsubmit="return validateForm()">
            <p>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" autocomplete="username" required>
            </p>
            <p>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" autocomplete="new-password" required>
            </p>
            </p>
            <p>
                <label for="confirmPassword">Confirm Password:</label>
                <input type="password" id="confirmPassword" name="confirmPassword" autocomplete="new-password" required>
            </p>
        </form>

        <!-- Cancel uses its own GET form so no registration data is sent. -->
        <form id="cancelForm" action="login.php" method="get"></form>
        <p>
            <button type="submit" form="cancelForm">Cancel</button>
            <button type="submit" form="registrationForm">Register</button>
        </p>

        <p class="logReg-prompt">
            Already have an account?
            <a href="login.php">Login</a>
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
