<?php
/* =========================================================
   (For Task Sheet 5 - Task 1)
   Shared helper functions for the shopping cart, the login
   and the orders.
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