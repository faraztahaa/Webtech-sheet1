<?php
// Task Sheet 5, Task 2. Reuse the session, JSON files and price helper from Task 1.
require_once "cartFunctions.php";

const ORDER_LABELS = [
    "ordered" => "Ordered",
    "processing" => "In process",
    "shipped" => "Shipped · Awaiting delivery",
    "finished" => "Finished",
    "rejected" => "Rejected",
    "canceled" => "Canceled"
];

function beforeShipping($status) {
    return $status === "ordered" || $status === "processing";
}

// Return an error message on failure. An empty string means the change was saved.
function changeOrder($orderId, $action, $reason) {
    $orders = readJsonFile(ORDERS_FILE);

    foreach ($orders as $index => $order) {
        if ((string)$order["orderId"] !== $orderId) {
            continue;
        }

        // Check the saved status again, even if the form came from an old tab.
        $status = $order["status"];
        if (isAdmin()) {
            if ($action === "process" && $status === "ordered") {
                $nextStatus = "processing";
            } elseif ($action === "ship" && beforeShipping($status)) {
                $nextStatus = "shipped";
            } elseif ($action === "reject" && beforeShipping($status)) {
                if (!is_string($reason) || trim($reason) === "") {
                    return "Enter a reason for rejecting the order.";
                }
                $orders[$index]["reason"] = trim($reason);
                $nextStatus = "rejected";
            } elseif ($action === "finish" && $status === "shipped") {
                $nextStatus = "finished";
            } else {
                return "This action is unavailable for the current order status.";
            }
        } else {
            // Customers may only change their own orders.
            if (!isLoggedIn() || $order["username"] !== currentUser()) {
                return "Order not found.";
            }
            if ($action === "cancel" && beforeShipping($status)) {
                $nextStatus = "canceled";
            } elseif ($action === "receive" && $status === "shipped") {
                $nextStatus = "finished";
            } else {
                return "This action is unavailable for the current order status.";
            }
        }

        $orders[$index]["status"] = $nextStatus;
        if (!writeJsonFile(ORDERS_FILE, $orders)) {
            return "The order could not be updated.";
        }
        return "";
    }
    return "Order not found.";
}

// A block only affects checkout. Customers can still view previous orders.
function setCustomerBlocked($username, $blocked) {
    if (!isAdmin()) {
        return "Only administrators can change customer accounts.";
    }
    $users = readJsonFile(USERS_FILE);
    foreach ($users as $index => $user) {
        if ($user["username"] === $username && ($user["role"] ?? "customer") === "customer") {
            $users[$index]["blocked"] = $blocked;
            if (!writeJsonFile(USERS_FILE, $users)) {
                return "The account could not be updated.";
            }
            return "";
        }
    }
    return "Customer not found.";
}
