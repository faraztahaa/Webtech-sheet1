<?php
// Task 4 (Freestyle): AJAX endpoint for customer product reviews & verified buyer badges.
require_once "cartFunctions.php";

header("Content-Type: application/json; charset=UTF-8");

const REVIEWS_FILE = DATA_DIR . "/reviews.json";

function hasPurchasedProduct($username, $pid) {
    $orders = readJsonFile(ORDERS_FILE);
    foreach ($orders as $order) {
        if (strtolower($order["username"] ?? "") !== strtolower($username)) {
            continue;
        }
        $status = $order["status"] ?? "";
        if ($status === "canceled" || $status === "rejected") {
            continue;
        }
        foreach ($order["items"] ?? [] as $item) {
            if ((string)($item["pid"] ?? "") === (string)$pid) {
                return true;
            }
        }
    }
    return false;
}

function getProductReviewsSummary($pid) {
    $allReviews = readJsonFile(REVIEWS_FILE);
    $matching = [];
    $sum = 0;

    foreach ($allReviews as $review) {
        if ((string)($review["pid"] ?? "") === (string)$pid) {
            $matching[] = $review;
            $sum += (int)($review["rating"] ?? 0);
        }
    }

    $count = count($matching);
    $average = $count > 0 ? round($sum / $count, 1) : 0;

    return [
        "count" => $count,
        "average" => $average,
        "reviews" => array_reverse($matching)
    ];
}

$method = $_SERVER["REQUEST_METHOD"] ?? "GET";

if ($method === "GET") {
    $pid = $_GET["pid"] ?? "";
    if (getProduct($pid) === null) {
        http_response_code(404);
        echo json_encode(["ok" => false, "error" => "Product not found."]);
        exit;
    }

    $summary = getProductReviewsSummary($pid);
    echo json_encode([
        "ok" => true,
        "count" => $summary["count"],
        "average" => $summary["average"],
        "reviews" => $summary["reviews"]
    ]);
    exit;
}

if ($method === "POST") {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(["ok" => false, "error" => "Please log in as a customer to write a review."]);
        exit;
    }
    if (isAdmin()) {
        http_response_code(403);
        echo json_encode(["ok" => false, "error" => "Only customer accounts can post product reviews."]);
        exit;
    }
    if (isBlocked()) {
        http_response_code(403);
        echo json_encode(["ok" => false, "error" => "Blocked accounts cannot post reviews."]);
        exit;
    }
    if (($_POST["formToken"] ?? "") !== ($_SESSION["formToken"] ?? "")) {
        http_response_code(403);
        echo json_encode(["ok" => false, "error" => "Session token mismatch. Please reload the page."]);
        exit;
    }

    $pid = $_POST["pid"] ?? "";
    $rating = (int)($_POST["rating"] ?? 0);
    $comment = trim($_POST["comment"] ?? "");

    if (getProduct($pid) === null) {
        http_response_code(404);
        echo json_encode(["ok" => false, "error" => "Product not found."]);
        exit;
    }
    if ($rating < 1 || $rating > 5) {
        http_response_code(400);
        echo json_encode(["ok" => false, "error" => "Please select a rating between 1 and 5 stars."]);
        exit;
    }
    if (strlen($comment) < 3 || strlen($comment) > 500) {
        http_response_code(400);
        echo json_encode(["ok" => false, "error" => "Review must be between 3 and 500 characters."]);
        exit;
    }

    $reviews = readJsonFile(REVIEWS_FILE);
    $username = currentUser();
    $newReview = [
        "reviewId" => count($reviews) + 1,
        "pid" => (int)$pid,
        "username" => $username,
        "rating" => $rating,
        "comment" => $comment,
        "verified" => hasPurchasedProduct($username, $pid),
        "date" => date("Y-m-d H:i")
    ];

    $reviews[] = $newReview;
    if (!writeJsonFile(REVIEWS_FILE, $reviews)) {
        http_response_code(500);
        echo json_encode(["ok" => false, "error" => "Could not save your review."]);
        exit;
    }

    $summary = getProductReviewsSummary($pid);
    echo json_encode([
        "ok" => true,
        "review" => $newReview,
        "count" => $summary["count"],
        "average" => $summary["average"]
    ]);
    exit;
}

http_response_code(405);
echo json_encode(["ok" => false, "error" => "Method not allowed."]);