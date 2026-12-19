<?php
require_once "cartFunctions.php";

$from = $_POST["from"] ?? $_GET["from"] ?? "";
$registrationError = "";
$enteredUsername = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enteredUsername = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirmPassword"] ?? "";

    // Same rules as validation.js, checked again on the server.
    $usernameValid = strlen($enteredUsername) >= 5
        && preg_match("/[A-Z]/", $enteredUsername)
        && preg_match("/[a-z]/", $enteredUsername);

    if (!$usernameValid) {
        $registrationError = "The username needs at least 5 characters, one uppercase and one lowercase letter.";
    } elseif (strlen($password) < 10) {
        $registrationError = "The password needs at least 10 characters.";
    } elseif ($password !== $confirmPassword) {
        $registrationError = "The two passwords are not the same.";
    } elseif (findUser($enteredUsername) !== null) {
        $registrationError = "This username is already taken.";
    } else {
        // Save the new user. Only the hash of the password is stored, never the password itself.
        $users = readJsonFile(USERS_FILE);
        $users[] = [
            "username" => $enteredUsername,
            "passwordHash" => password_hash($password, PASSWORD_DEFAULT),
            "registered" => date("Y-m-d H:i:s"),
            "role" => "customer",
            "blocked" => false
        ];

        if (writeJsonFile(USERS_FILE, $users)) {
            loginUser($enteredUsername);
            header("Location: " . pageAfterLogin($from));
            exit;
        }

        $registrationError = "Your account could not be saved. Please try again.";
    }
}
?>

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
    <?php include "nav.php"; ?>
</header>

<hr>

<main>
    <section class="registration-section">
        <h2>Customer Registration</h2>
        <p>Create an account to join ProJersey Hub.</p>
        
        <?php if ($registrationError !== ""): ?>
            <p class="cart-message cart-error" role="alert"><?= htmlspecialchars($registrationError) ?></p>
        <?php endif; ?>

        <form id="registrationForm" action="registration.php" method="post" novalidate oninput="validateForm()" onsubmit="return validateForm()">
            <!-- Remembers where the visitor came from -->
            <input type="hidden" name="from" value="<?= htmlspecialchars($from) ?>">
            <p>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" autocomplete="username" required
                    value="<?= htmlspecialchars($enteredUsername) ?>">
            </p>
            <p>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" autocomplete="new-password" required>
            </p>
            <p>
                <label for="confirmPassword">Confirm Password:</label>
                <input type="password" id="confirmPassword" name="confirmPassword" autocomplete="new-password" required>
            </p>
        </form>

        <!-- Cancel uses its own GET form so no registration data is sent. -->
        <form id="cancelForm" action="login.php" method="get">
            <?php if ($from === "cart"): ?>
                <input type="hidden" name="from" value="cart">
            <?php endif; ?>
        </form>
        <p>
            <button type="submit" form="cancelForm">Cancel</button>
            <button type="submit" form="registrationForm">Register</button>
        </p>

        <p class="logReg-prompt">
            Already have an account?
            <a href="login.php<?= $from === "cart" ? "?from=cart" : "" ?>">Login</a>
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
