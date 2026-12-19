<?php
// Task 4 (Freestyle): Lightweight JSON endpoint for AJAX cart actions.
require_once "cartFunctions.php";

header("Content-Type: application/json; charset=UTF-8");

if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST") {
    http_response_code(405);
    echo json_encode(["ok" => false, "error" => "Method not allowed."]);
    exit;
}

$action = $_POST["action"] ?? "add";

if ($action === "add") {
    $pid = $_POST["pid"] ?? "";
    $size = strtolower(trim($_POST["size"] ?? "m"));
    $quantity = limitQuantity($_POST["quantity"] ?? 1);

    $product = getProduct($pid);
    if ($product === null) {
        http_response_code(404);
        echo json_encode(["ok" => false, "error" => "Product not found."]);
        exit;
    }

    if (!isset(ALLOWED_SIZES[$size])) {
        $size = "m";
    }

    cartAdd($product["pid"], $size, $quantity);
    $cart = cartDetails();

    echo json_encode([
        "ok" => true,
        "count" => cartCount(),
        "item" => [
            "name" => $product["name"],
            "imagepath" => $product["imagepath"],
            "sizeLabel" => ALLOWED_SIZES[$size],
            "quantity" => $quantity,
            "priceFormatted" => formatPrice($product["price"])
        ],
        "cartTotalFormatted" => formatPrice($cart["total"])
    ]);
    exit;
}

http_response_code(400);
echo json_encode(["ok" => false, "error" => "Unknown action."]);