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