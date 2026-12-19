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
                    <a href="customer.php">View my orders</a>
                </p>
            <?php endif; ?>

            <?php if ($orderError !== ""): ?>
                <p class="cart-message cart-error" role="alert"><?= htmlspecialchars($orderError) ?></p>
            <?php endif; ?>

            <?php if (count($cart["lines"]) === 0): ?>
                <p class="cart-empty">Your shopping cart is empty.</p>
                <p class="cart-empty"><a href="index.php">Continue shopping</a></p>
            <?php else: ?>
                <?php if ($cart["discountPercent"] > 0): ?>
                    <p class="cart-message cart-success" role="status">
                        Lucky Order #<?= $cart["nextOrderNumber"] ?>!
                        A <strong><?= $cart["discountPercent"] ?>% discount</strong> is automatically applied to this order.
                    </p>
                <?php endif; ?>

                <table class="cart-table">
                    <thead>
                        <tr>
                            <th scope="col">Product</th>
                            <th scope="col">Size</th>
                            <th scope="col">Price per item</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Total</th>
                            <th scope="col">Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart["lines"] as $line): ?>
                            <tr>
                                <td class="cart-product">
                                    <img src="<?= htmlspecialchars($line["imagepath"]) ?>" alt="" width="50" height="50">
                                    <a href="product.php?pid=<?= urlencode($line["pid"]) ?>"><?= htmlspecialchars($line["name"]) ?></a>
                                </td>
                                <td><?= htmlspecialchars(ALLOWED_SIZES[$line["size"]] ?? $line["size"]) ?></td>
                                <td><?= formatPrice($line["unitPrice"]) ?></td>
                                <td>
                                    <!-- Change the amount of this product -->
                                    <form action="shoppingCart.php" method="post" class="cart-amount-form">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="key" value="<?= htmlspecialchars($line["key"]) ?>">
                                        <input type="number" name="quantity" value="<?= $line["quantity"] ?>"
                                               min="1" max="<?= MAX_QUANTITY ?>" required
                                               aria-label="Amount of <?= htmlspecialchars($line["name"]) ?>">
                                        <button type="submit">Update</button>
                                    </form>
                                </td>
                                <td><?= formatPrice($line["lineTotal"]) ?></td>
                                <td>
                                    <!-- Remove this product from the cart -->
                                    <form action="shoppingCart.php" method="post">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="key" value="<?= htmlspecialchars($line["key"]) ?>">
                                        <button type="submit" class="cart-remove-button">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <?php if ($cart["discountPercent"] > 0): ?>
                            <tr>
                                <th scope="row" colspan="4">Subtotal (excl. VAT)</th>
                                <td colspan="2"><?= formatPrice($cart["subtotalNet"]) ?></td>
                            </tr>
                            <tr>
                                <th scope="row" colspan="4">Order #<?= $cart["nextOrderNumber"] ?> Discount (<?= $cart["discountPercent"] ?>%)</th>
                                <td colspan="2">-<?= formatPrice($cart["discountAmount"]) ?></td>
                            </tr>
                            <tr>
                                <th scope="row" colspan="4">Discounted net price</th>
                                <td colspan="2"><?= formatPrice($cart["net"]) ?></td>
                            </tr>
                        <?php else: ?>
                            <tr>
                                <th scope="row" colspan="4">Price without tax</th>
                                <td colspan="2"><?= formatPrice($cart["net"]) ?></td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <th scope="row" colspan="4">German VAT (<?= TAX_RATE * 100 ?>%)</th>
                            <td colspan="2"><?= formatPrice($cart["tax"]) ?></td>
                        </tr>
                        <tr class="cart-total-row">
                            <th scope="row" colspan="4">Total price (incl. VAT)</th>
                            <td colspan="2"><?= formatPrice($cart["total"]) ?></td>
                        </tr>
                    </tfoot>
                </table>

                <div class="cart-order-box">
                    <?php if (isLoggedIn() && isBlocked()): ?>
                        <p class="cart-message cart-error" role="alert">
                            Your account is blocked by the administrator. You cannot place orders.
                        </p>
                        <button class="cart-order-button" type="button" disabled>Order now</button>
                    <?php elseif (isLoggedIn() && isAdmin()): ?>
                        <p>Use a customer account to place an order.</p>
                    <?php elseif (isLoggedIn()): ?>
                        <!-- Logged in: the customer may order -->
                        <p>You are logged in as <strong><?= htmlspecialchars(currentUser()) ?></strong>.</p>
                        <form action="shoppingCart.php" method="post">
                            <input type="hidden" name="action" value="order">
                            <input type="hidden" name="formToken" value="<?= $_SESSION["formToken"] ?>">
                            <button type="submit" class="cart-order-button">Order now</button>
                        </form>
                    <?php else: ?>
                        <!-- Not logged in: offer the authentication instead of the order button -->
                        <p>Please log in to place your order.</p>
                        <p>
                            <a class="cart-order-button" href="login.php?from=cart">Login to order</a>
                            <a class="cart-secondary-button" href="registration.php?from=cart">Create an account</a>
                        </p>
                    <?php endif; ?>
                </div>

                <p class="cart-empty"><a href="index.php">Continue shopping</a></p>
            <?php endif; ?>
        </section>
    </main>

    <hr>

    <footer>
        <p>&copy; 2026 ProJersey Hub. All rights reserved.</p>
    </footer>
    <script src="display.js"></script>
</body>
</html>