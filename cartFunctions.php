<?php
/* =========================================================
   (For Task Sheet 5 - Tasks 1, 2 & 3)
   Shared helper functions for the shopping cart, login,
   orders, and milestone discounts.
   ========================================================= */

// 1. Start the session. The session remembers the cart and the logged-in user.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set("Europe/Berlin");

// 2. Settings that are used in several places.
const TAX_RATE = 0.19;                                // 19% German VAT
const MAX_QUANTITY = 10;                              // same limit as the quantity field
const ALLOWED_SIZES = ["s" => "Small", "m" => "Medium", "l" => "Large", "xl" => "Extra Large"];
const DATA_DIR = __DIR__ . "/data";
const USERS_FILE = DATA_DIR . "/users.json";
const ORDERS_FILE = DATA_DIR . "/orders.json";
const DISCOUNTS_FILE = DATA_DIR . "/discounts.json";

// 3. A new visitor starts with an empty cart.
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

/* ---------- Task 2: forms that change orders or accounts ---------- */

// A hidden value connects a submitted form to this browser session.
if (!isset($_SESSION["formToken"])) {
    $_SESSION["formToken"] = bin2hex(random_bytes(16));
}

function checkFormToken() {
    if (($_POST["formToken"] ?? "") !== $_SESSION["formToken"]) {
        http_response_code(403);
        exit("Please reload the page and submit the form again.");
    }
}

// Two people might update the same order. Wait for the first change to
// finish before reading the files. PHP releases the lock when the page ends.
if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }
    $shopLock = fopen(DATA_DIR . "/changes.lock", "c");
  if (!$shopLock || !flock($shopLock, LOCK_EX)) {
        exit("The shop cannot update its data. Please try again.");
    }
}

/* ---------- JSON files ---------- */

// Read a JSON file and return its content as a PHP array.
function readJsonFile($path) {
    if (!file_exists($path)) {
        return [];
    }
    $data = json_decode(file_get_contents($path), true);
    // Never overwrite an unreadable file with an empty list.
    if (!is_array($data)) {
        exit("A shop data file could not be read. Please check the JSON format.");
    }
    return $data;
}

// Save a PHP array as a JSON file. LOCK_EX stops two requests writing at the same time.
function writeJsonFile($path,$data) {
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0775, true);
    }
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return $json !== false && file_put_contents($path, $json, LOCK_EX) === strlen($json);
}

/* ---------- Products ---------- */

// Find one product in products.json by its pid. Returns null if it does not exist.
function getProduct($pid) {$data = readJsonFile(__DIR__ . "/products.json");
    foreach ($data["product"] ?? [] as $product) {
        if ((string)$product["pid"] === (string)$pid) {
            return $product;
        }
    }
    return null;
}

function formatPrice($amount) {
    return "€" . number_format((float)$amount, 2);
}

/* ---------- Shopping cart ---------- */

// Keep a quantity between 1 and MAX_QUANTITY.
function limitQuantity($quantity) {
    return max(1, min(MAX_QUANTITY, (int)$quantity));
}

// Add a product to the cart. The same jersey in another size is a separate line.
function cartAdd($pid,$size, $quantity) {$key = $pid . "-" . $size;                        // e.g. "101-m"
    $alreadyInCart = $_SESSION["cart"][$key]["quantity"] ?? 0;

    $_SESSION["cart"][$key] = [
        "pid" => (int)$pid,
        "size" => $size,
        "quantity" => limitQuantity($alreadyInCart +$quantity)
    ];
}

// Change the amount of one cart line.
function cartUpdate($key,$quantity) {
    if (isset($_SESSION["cart"][$key])) {$_SESSION["cart"][$key]["quantity"] = limitQuantity($quantity);
    }
}

// Remove one cart line.
function cartRemove($key) {
    unset($_SESSION["cart"][$key]);
}

// Number of jerseys in the cart (used for the cart symbol).
function cartCount() {
    $count = 0;
    foreach ($_SESSION["cart"] as $line) {
        $count +=$line["quantity"];
    }
    return $count;
}

/* ---------- Task 3: Discounts ---------- */

function getDiscountSettings() {
    $defaults = [
        "enabled" => true,
        "tier1Every" => 10,
        "tier1Percent" => 10,
        "tier2Every" => 20,
        "tier2Percent" => 20
    ];
    if (!file_exists(DISCOUNTS_FILE)) {
        return $defaults;
    }
    $saved = readJsonFile(DISCOUNTS_FILE);
    return [
        "enabled" => (bool)($saved["enabled"] ?? $defaults["enabled"]),
        "tier1Every" => max(1, (int)($saved["tier1Every"] ?? $defaults["tier1Every"])),
        "tier1Percent" => max(0, min(90, (int)($saved["tier1Percent"] ?? $defaults["tier1Percent"]))),
        "tier2Every" => max(1, (int)($saved["tier2Every"] ?? $defaults["tier2Every"])),
        "tier2Percent" => max(0, min(90, (int)($saved["tier2Percent"] ?? $defaults["tier2Percent"])))
    ];
}

function saveDiscountSettings($enabled, $tier1Every,$tier1Percent, $tier2Every,$tier2Percent) {
    if (!isAdmin()) {
        return "Only administrators can change discount settings.";
    }
    $t1Every = (int)$tier1Every;
    $t1Pct = (int)$tier1Percent;
    $t2Every = (int)$tier2Every;
    $t2Pct = (int)$tier2Percent;

    if ($t1Every < 1 or $t2Every < 1) {
        return "Order intervals must be at least 1.";
    }
    if ($t1Pct < 0 or $t1Pct > 90 or $t2Pct < 0 or $t2Pct > 90) {
        return "Discount percentages must be between 0% and 90%.";
    }

    $settings = [
        "enabled" => (bool)$enabled,
        "tier1Every" => $t1Every,
        "tier1Percent" => $t1Pct,
        "tier2Every" => $t2Every,
        "tier2Percent" => $t2Pct
    ];

    if (!writeJsonFile(DISCOUNTS_FILE, $settings)) {
        return "Discount settings could not be saved.";
    }
    return "";
}

function getNextOrderNumber($orders = null) {
    if ($orders === null) {$orders = readJsonFile(ORDERS_FILE);
    }
    $orderId = 1;
    foreach ($orders as $order) {$orderId = max($orderId, (int)$order["orderId"] + 1);
    }
    return $orderId;
}

function getDiscountPercentForOrder($orderNumber,$settings = null) {
    if ($settings === null) {$settings = getDiscountSettings();
    }
    if (!$settings["enabled"] || $orderNumber < 1) {
        return 0;
    }

    $percent = 0;
    if ($settings["tier1Every"] > 0 && $orderNumber %$settings["tier1Every"] === 0) {
        $percent = max($percent,$settings["tier1Percent"]);
    }
    if ($settings["tier2Every"] > 0 && $orderNumber %$settings["tier2Every"] === 0) {
        $percent = max($percent,$settings["tier2Percent"]);
    }
    return $percent;
}

// Build everything the cart page needs: the lines, discount, and sums.
// Prices always come from products.json, never from the browser.
function cartDetails($orders = null) {
    $lines = [];$subtotalNet = 0;

    foreach ($_SESSION["cart"] as $key =>$line) {
        $product = getProduct($line["pid"]);
        if ($product === null) {
            continue;                                 // product was deleted from products.json
        }

        $lineTotal = $product["price"] * $line["quantity"];
        $subtotalNet +=$lineTotal;

        $lines[] = [
            "key" => $key,
            "pid" => $line["pid"],
            "name" => $product["name"],
            "imagepath" => $product["imagepath"],
            "size" => $line["size"],
            "quantity" => $line["quantity"],
            "unitPrice" => $product["price"],
            "lineTotal" => $lineTotal
        ];
    }

    $nextOrderNumber = getNextOrderNumber($orders);
    $discountPercent = getDiscountPercentForOrder($nextOrderNumber);
    $discountAmount = round($subtotalNet * ($discountPercent / 100), 2);$net = round($subtotalNet -$discountAmount, 2);
    $tax = round($net * TAX_RATE, 2);

    return [
        "lines" => $lines,
        "nextOrderNumber" => $nextOrderNumber,
        "subtotalNet" => $subtotalNet,
        "discountPercent" => $discountPercent,
        "discountAmount" => $discountAmount,
        "net" => $net,
        "tax" => $tax,
        "total" => round($net +$tax, 2)
    ];
}

/* ---------- Users ---------- */

function isLoggedIn() {
    return isset($_SESSION["user"]);
}

function currentUser() {
    return $_SESSION["user"] ?? "";
}

// Find a registered user by name (upper/lower case does not matter).
function findUser($username) {
    foreach (readJsonFile(USERS_FILE) as $user) {
        if (strtolower($user["username"]) === strtolower($username)) {
            return $user;
        }
    }
    return null;
}

// Task 2: the role comes from users.json, never from a form field.
// Accounts made before Task 2 have no role and are treated as customers.
function isAdmin() {
    $user = findUser(currentUser());
    return ($user["role"] ?? "customer") === "admin";
}

// Read the current block setting again, even if the user was already logged in.
function isBlocked() {
    $user = findUser(currentUser());
    return $user["blocked"] ?? false;
}

// Log the user in. A fresh session ID is safer after a login.
function loginUser($username) {
    session_regenerate_id(true);
    $_SESSION["user"] = $username;
    $_SESSION["formToken"] = bin2hex(random_bytes(16));
}

// Where to go after login/registration. Only "cart" is accepted, so nobody can
// misuse the parameter to redirect to a foreign website.
function pageAfterLogin($from) {
    if (isAdmin()) {
        return "admin.php";
    }
    return $from === "cart" ? "shoppingCart.php" : "index.php";
}

/* ---------- Orders ---------- */

// Save the current cart as an order in data/orders.json and empty the cart.
// Returns the new order number, or 0 if nothing was saved.
function saveOrder($username) {
    // Checking in PHP also stops checkout from an old, still-open cart tab.
    if (!isLoggedIn() || $username !== currentUser() || findUser($username) === null
        || isAdmin() || isBlocked()) {
        return 0;
    }

    $orders = readJsonFile(ORDERS_FILE);
    $cart = cartDetails($orders);
    if (count($cart["lines"]) === 0) {
        return 0;
    }

    $orderId =$cart["nextOrderNumber"];

    $items = [];
    foreach ($cart["lines"] as $line) {$items[] = [
            "pid" => $line["pid"],
            "name" => $line["name"],
            "size" => $line["size"],
            "quantity" => $line["quantity"],
            "unitPrice" => $line["unitPrice"],
            "lineTotal" => $line["lineTotal"]
        ];
    }

    $orders[] = [
        "orderId" => $orderId,
        "username" => $username,
        "date" => date("Y-m-d H:i:s"),
        "status" => "ordered",
        "items" => $items,
        "subtotalNet" => $cart["subtotalNet"],
        "discountPercent" => $cart["discountPercent"],
        "discountAmount" => $cart["discountAmount"],
        "net" => $cart["net"],
        "tax" => $cart["tax"],
        "total" => $cart["total"]
    ];

    if (!writeJsonFile(ORDERS_FILE, $orders)) {
        return 0;
    }

    $_SESSION["cart"] = [];
    return $orderId;
}
