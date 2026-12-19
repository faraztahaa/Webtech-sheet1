<?php
require_once "cartFunctions.php";

// "from=cart" means: the visitor came from the shopping cart and must return there.
$from = $_POST["from"] ?? $_GET["from"] ?? "";
$loginError = "";
$enteredUsername = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enteredUsername = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $user = findUser($enteredUsername);

    // password_verify compares the typed password with the saved hash.
    if ($user !== null && password_verify($password, $user["passwordHash"])) {
        loginUser($user["username"]);
        header("Location: " . pageAfterLogin($from));
        exit;
    }

    $loginError = "Wrong username or password.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - Login</title>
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
    <section class="login-section"> <!-- makes it easier for us to target in task 2 -->
        <h2>Login</h2>
        <p>Sign in with your customer or administrator account.</p>

        <?php if ($from === "cart"): ?>
            <p class="cart-message">Please log in to finish your order. You will return to your shopping cart.</p>
        <?php endif; ?>

        <?php if ($loginError !== ""): ?>
            <p class="cart-message cart-error" role="alert"><?= htmlspecialchars($loginError) ?></p>
        <?php endif; ?>

        <form action="login.php" method="post" novalidate oninput="validateForm()" onsubmit="return validateForm()">
            <!-- Remembers where the visitor came from -->
            <input type="hidden" name="from" value="<?= htmlspecialchars($from) ?>">
            <p>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" autocomplete="username" required
                    value="<?= htmlspecialchars($enteredUsername) ?>">
            </p>

            <p>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" autocomplete="current-password" required>
            </p>
            <button type="submit">Login</button>
        </form>

        <p class="logReg-prompt">
            Do not have an account yet?
            <a href="registration.php<?= $from === "cart" ? "?from=cart" : "" ?>">Register</a>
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
