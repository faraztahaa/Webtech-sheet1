<?php
require_once "orderFunctions.php";

// A hidden link is not enough. Check the visitor before reading any orders.
if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}
if (!isAdmin()) {
    http_response_code(403);
    exit("Only administrators can view this page.");
}

$views = [
    "new" => "New orders", "process" => "In process",
    "rejected" => "Rejected", "finished" => "Finished",
    "canceled" => "Canceled", "customers" => "Customers",
    "discounts" => "Discounts"
];
$view = $_GET["view"] ?? "new";
if (!is_string($view) || !isset($views[$view])) {
    $view = "new";
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    checkFormToken();
    $action = $_POST["action"] ?? "";
    if ($action === "block" || $action === "unblock") {
        $error = setCustomerBlocked($_POST["username"] ?? "", $action === "block");
    } elseif ($action === "save_discounts") {
        $error = saveDiscountSettings(
            isset($_POST["enabled"]),
            $_POST["tier1Every"] ?? 10,
            $_POST["tier1Percent"] ?? 10,
            $_POST["tier2Every"] ?? 20,
            $_POST["tier2Percent"] ?? 20
        );
    } else {
        $error = changeOrder($_POST["orderId"] ?? "", $action, $_POST["reason"] ?? "");
    }

    if ($error === "") {
        $messages = [
            "process" => "Processing started. See the In process tab.",
            "ship" => "Order marked as shipped. It appears under In process until delivery.",
            "finish" => "Order delivered. See the Finished tab.",
            "reject" => "Order rejected. The customer can see the reason.",
            "block" => "Customer blocked from placing orders.",
            "unblock" => "Customer can place orders again.",
            "save_discounts" => "Discount settings updated."
        ];
        $_SESSION["notice"] = $messages[$action];
        header("Location: admin.php?view=" . $view);
        exit;
    }
}
$notice = $_SESSION["notice"] ?? "";
unset($_SESSION["notice"]);

// Group orders by the tab where the administrator should see them.
$groups = ["new" => [], "process" => [], "rejected" => [], "finished" => [], "canceled" => [], "customers" => [], "discounts" => []];
foreach (array_reverse(readJsonFile(ORDERS_FILE)) as $order) {
    $status = $order["status"];
    if ($status === "ordered") {
        $groups["new"][] = $order;
    } elseif ($status === "processing" || $status === "shipped") {
        $groups["process"][] = $order;
    } elseif (in_array($status, ["rejected", "finished", "canceled"], true)) {
        $groups[$status][] = $order;
    }
}

foreach (readJsonFile(USERS_FILE) as $user) {
    if (($user["role"] ?? "customer") === "customer") {
        $groups["customers"][] = $user;
    }
}

$discountSettings = getDiscountSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="mystyle.css">
    <link rel="stylesheet" href="orders.css">
    <title>ProJersey Hub - <?= $views[$view] ?></title>
</head>
<body>
<header>
    <h1>ProJersey Hub</h1>
    <p>Premium Cricket and Football Kits</p>
    <?php include "nav.php"; ?>
</header>
<main class="order-page">
    <h2>Order management</h2>
    <nav class="order-tabs" aria-label="Order views">
        <?php foreach ($views as $key => $label): ?>
            <a href="admin.php?view=<?= $key ?>" <?= $key === $view ? 'aria-current="page"' : '' ?>>
                <?= $label ?><?php if ($key !== "discounts"): ?> <span><?= count($groups[$key]) ?></span><?php endif; ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <?php if ($notice !== ""): ?>
        <p class="cart-message cart-success" role="status"><?= htmlspecialchars($notice) ?></p>
    <?php endif; ?>
    <?php if ($error !== ""): ?>
        <p class="cart-message cart-error" role="alert"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($view === "customers"): ?>
        <?php if (count($groups["customers"]) === 0): ?>
            <p>No customers have registered yet.</p>
        <?php else: ?>
            <table class="customer-table">
                <thead><tr><th scope="col">Customer</th><th scope="col">Status</th><th scope="col">Action</th></tr></thead>
                <tbody>
                <?php foreach ($groups["customers"] as $customer): ?>
                    <?php $blocked = $customer["blocked"] ?? false; ?>
                    <tr>
                        <td><?= htmlspecialchars($customer["username"]) ?></td>
                        <td><?= $blocked ? "Blocked" : "Active" ?></td>
                        <td>
                            <form method="post" aria-label="Account for <?= htmlspecialchars($customer['username']) ?>">
                                <input type="hidden" name="formToken" value="<?= $_SESSION["formToken"] ?>">
                                <input type="hidden" name="username" value="<?= htmlspecialchars($customer["username"]) ?>">
                                <?php if ($blocked): ?>
                                    <button name="action" value="unblock">Unblock</button>
                                <?php else: ?>
                                    <button class="negative" name="action" value="block">Block</button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php elseif ($view === "discounts"): ?>
        <section class="order-card">
            <h3>Automatic Order Discounts</h3>
            <p class="order-date">
                Next order will be <strong>Order #<?= getNextOrderNumber() ?></strong>.
                When both intervals match (e.g., Order #20), the higher discount applies.
            </p>
            <form method="post" class="order-actions" style="flex-direction: column; align-items: flex-start; gap: 0.75rem;">
                <input type="hidden" name="formToken" value="<?= $_SESSION["formToken"] ?>">
                <label>
                    <input type="checkbox" name="enabled" value="1" <?= $discountSettings["enabled"] ? "checked" : "" ?>>
                    Enable automatic milestone discounts
                </label>
                <p>
                    <label for="tier1Every">Tier 1 — Every</label>
                    <input type="number" id="tier1Every" name="tier1Every" min="1" value="<?= (int)$discountSettings["tier1Every"] ?>" required>
                    <label for="tier1Percent">th order gets</label>
                    <input type="number" id="tier1Percent" name="tier1Percent" min="0" max="90" value="<?= (int)$discountSettings["tier1Percent"] ?>" required> % off
                </p>
                <p>
                    <label for="tier2Every">Tier 2 — Every</label>
                    <input type="number" id="tier2Every" name="tier2Every" min="1" value="<?= (int)$discountSettings["tier2Every"] ?>" required>
                    <label for="tier2Percent">th order gets</label>
                    <input type="number" id="tier2Percent" name="tier2Percent" min="0" max="90" value="<?= (int)$discountSettings["tier2Percent"] ?>" required> % off
                </p>
                <button type="submit" name="action" value="save_discounts">Save discount settings</button>
            </form>
        </section>
    <?php elseif (count($groups[$view]) === 0): ?>
        <p>No orders in this view.</p>
    <?php else: ?>
        <?php
        $visibleOrders = $groups[$view];
        include "orderList.php";
        ?>
    <?php endif; ?>
</main>
<footer><p>&copy; 2026 ProJersey Hub. All rights reserved.</p></footer>
<script src="display.js"></script>
</body>
</html>