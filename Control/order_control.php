<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../model/customer_db.php";

function order_json_response(bool $ok, string $message, array $extra = []): void
{
    echo json_encode(array_merge(["ok" => $ok, "message" => $message], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

if (empty($_SESSION["logged_in"]) || ($_SESSION["user_type"] ?? "") !== "customer") {
    order_json_response(false, "Please log in as a customer first.");
}

$customerId = (int) ($_SESSION["user_id"] ?? 0);
$customerName = (string) ($_SESSION["user_name"] ?? "Customer");

$payload = json_decode(file_get_contents("php://input"), true);
if (!is_array($payload)) {
    order_json_response(false, "Invalid request data.");
}

$action = (string) ($payload["action"] ?? "");

try {
    if ($action === "place_order") {
        $order = $payload["order"] ?? [];
        if (!is_array($order) || empty($order["items"]) || !is_array($order["items"])) {
            order_json_response(false, "Cart is empty.");
        }

        $dbOrderId = db_create_order([
            "order_code"   => (string) ($order["id"] ?? ("YC" . time())),
            "customer_id"  => $customerId,
            "customer_name" => $customerName,
            "subtotal"     => (float) ($order["subtotal"] ?? 0),
            "discount"     => (float) ($order["discount"] ?? 0),
            "delivery_fee" => (float) ($order["delivery"] ?? 0),
            "total"        => (float) ($order["total"] ?? 0),
            "status"       => "Pending",
            "items"        => $order["items"],
        ]);

        order_json_response(true, "Order saved to database.", ["db_order_id" => $dbOrderId]);
    }

    $allowedActions = [
        "cancel_order"    => "Cancelled by Customer",
        "mark_delivered"  => "Delivered",
        "return_request"  => "Return Requested",
    ];

    if (!isset($allowedActions[$action])) {
        order_json_response(false, "Unknown action.");
    }

    $orderCode = (string) ($payload["order_code"] ?? "");
    if ($orderCode === "") {
        order_json_response(false, "Order code is missing.");
    }

    $reason = $action === "return_request" ? (string) ($payload["reason"] ?? "") : null;

    if (!db_update_order_status_for_customer($customerId, $orderCode, $allowedActions[$action], $reason)) {
        order_json_response(false, "Order not found or already updated.");
    }

    order_json_response(true, "Order updated in database.");
} catch (Throwable $e) {
    order_json_response(false, "Database error: could not save order right now.");
}
