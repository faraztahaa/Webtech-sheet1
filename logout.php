<?php
require_once "cartFunctions.php";

// Log the user out: forget who was logged in and use a fresh session ID.
unset($_SESSION["user"]);
session_regenerate_id(true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - Customer LogOut Page</title>
</head>

<body>
    <header>
        <h1> ProJersey Hub </h1>
        <p> Premium Cricket and football kits </p>
    </header>

<hr>
    <main>
        <h1> LOGOUT SUCCESSFULL </h1>
        <p> you have been sucessfully logged out of your account </p>
        <p> please refer to the below links that will direct you to the About and Main pages </p>

    </main>

    <footer>
        <hr>
        <nav aria-label="Main Navigation">
            <p> To continue back to login click here: </p>
            <a href="login.php">Login page</a>
            <p> To continue back to the main page click here: </p>
            <a href="index.php">main page</a>
        </nav>

    </footer>
    <script src="display.js"></script>
</body>

</html>



