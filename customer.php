
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - Customer Profile</title>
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
        <h2>Customer Profile</h2>
        <p>View and update your personal information.</p>

        <!-- Fictional sample data for the HTML-only exercise. -->

        <!-- (ts1) Validate while typing and before submitting; use our own validation for empty fields too. -->
        <form action="#" method="post" novalidate oninput="validateForm()" onsubmit="return validateForm()">
            <p>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="tareq59" autocomplete="username" required>
            </p>
            <p>
                <label for="password">Current Password:</label>
                <input type="password" id="password" name="password" value="Bing0CAI!" autocomplete="off" required>
            </p>

            <!-- (ts1) Submit the form so validation also runs when Save Changes is clicked. Saving still requires a backend. -->
            <button type="submit">Save Changes</button>
        </form>
    </section>

    <section>
        <h2>Recent Orders</h2>
        <p>You have no recent orders.</p>
    </section>

    <section>
        <h2>Account Options</h2>
        <!-- Placeholder: account deletion requires a backend. -->
        <button type="button">Unregister</button>
        <p><a href="logout.php">Logout</a></p>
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