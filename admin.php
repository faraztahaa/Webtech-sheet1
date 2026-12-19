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
    "canceled" => "Canceled", "customers" => "Customers"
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
            "unblock" => "Customer can place orders again."
        ];
        $_SESSION["notice"] = $messages[$action];
        header("Location: admin.php?view=" . $view);
        exit;
    }
}
$notice = $_SESSION["notice"] ?? "";
unset($_SESSION["notice"]);

// Group orders by the tab where the administrator should see them.
$groups = ["new" => [], "process" => [], "rejected" => [], "finished" => [], "canceled" => [], "customers" => []];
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
                <?= $label ?> <span><?= count($groups[$key]) ?></span>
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
