<?php
// Shows the cart, lets the customer change it and place the order.

require_once "cartFunctions.php";

$orderError = "";

// ---------- 1. Handle the buttons of this page ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";
    $key = $_POST["key"] ?? "";

    if ($action === "update") {
        cartUpdate($key, $_POST["quantity"] ?? 1);
    } elseif ($action === "remove") {
        cartRemove($key);
    } elseif ($action === "order" && isLoggedIn() && cartCount() > 0) {
        checkFormToken();
        $orderId = saveOrder(currentUser());
        if ($orderId > 0) {
            header("Location: shoppingCart.php?ordered=" . $orderId);
            exit;
        }
        if (!isBlocked() && !isAdmin()) {
            $orderError = "Your order could not be saved. Please try again.";
        }
    }

    // Reload the page with GET, so pressing F5 does not send the form again.
    if ($orderError === "") {
        header("Location: shoppingCart.php");
        exit;
    }
}

// ---------- 2. Collect the data to show ----------
$cart = cartDetails();
$orderedId = (int)($_GET["ordered"] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="mystyle.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProJersey Hub - Shopping Cart</title>
</head>
<body>
    <header>
        <h1>ProJersey Hub</h1>
        <p>Premium Cricket and Football Kits</p>

        <?php include "nav.php"; ?>
    </header>

    <hr>

    <main>
        <section class="cart-section">
            <h2>Shopping Cart</h2>

            <?php if ($orderedId > 0): ?>
                <p class="cart-message cart-success" role="status">
                    Thank you<?= isLoggedIn() ? ", " . htmlspecialchars(currentUser()) : "" ?>!
                    Your order no. <?= $orderedId ?> has been saved.