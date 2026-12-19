<?php
/*  Receives the "Add to Shopping Cart" form,
    puts the product into the session cart
    and sends the visitor back to the product page. */
    
require_once "cartFunctions.php";

$pid = $_POST["pid"] ?? "";
$size = $_POST["size"] ?? "";
$quantity = (int)($_POST["quantity"] ?? 0);

// Only accept real products, real sizes and a sensible quantity.
$isValid = getProduct($pid) !== null
    && isset(ALLOWED_SIZES[$size])
    && $quantity >= 1
    && $quantity <= MAX_QUANTITY;

if ($isValid) {
    cartAdd($pid, $size, $quantity);
    header("Location: product.php?pid=" . urlencode($pid) . "&added=1");
} else {
    header("Location: index.php");
}
exit;