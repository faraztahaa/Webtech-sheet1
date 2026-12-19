<?php
require_once "orderFunctions.php";

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}
if (isAdmin()) {
    header("Location: admin.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    checkFormToken();
    $error = changeOrder($_POST["orderId"] ?? "", $_POST["action"] ?? "", "");
    if ($error === "") {
        // Refreshing after a successful change should not submit the form again.
        header("Location: customer.php");
        exit;
    }
}

// Show the newest orders first. Only include the logged-in customer's orders.
$visibleOrders = [];
foreach (array_reverse(readJsonFile(ORDERS_FILE)) as $order) {
    if ($order["username"] === currentUser()) {
        $visibleOrders[] = $order;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="mystyle.css">
    <link rel="stylesheet" href="orders.css">
    <title>ProJersey Hub - My orders</title>
</head>
<body>
<header>
    <h1>ProJersey Hub</h1>
    <p>Premium Cricket and Football Kits</p>
    <?php include "nav.php"; ?>
</header>
<main class="order-page">
    <h2>My orders</h2>
    <?php if (isBlocked()): ?>
        <p class="cart-message cart-error">Your account is blocked by the administrator. You can still view your orders.</p>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <p class="cart-message cart-error" role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <?php if (count($visibleOrders) === 0): ?>
        <p>You haven't placed any orders yet. <a href="index.php">Browse jerseys</a></p>
    <?php else: ?>
        <p>You can cancel an order until it ships. Once it arrives, confirm receipt below.</p>
        <?php include "orderList.php"; ?>
    <?php endif; ?>
</main>
<footer><p>&copy; 2026 ProJersey Hub. All rights reserved.</p></footer>
<script src="display.js"></script>
</body>
</html>
