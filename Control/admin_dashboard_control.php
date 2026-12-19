<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (empty($_SESSION["logged_in"]) || ($_SESSION["user_type"] ?? "") !== "admin") {
    header("Location: /clothingstore/view/Login/login.php");
    exit;
}

require_once __DIR__ . "/../model/admin_db.php";

$errors = [];
$success = "";
$action = "";

$allowedCategories = ["Women", "Men", "Kids"];

/* Build the view shape for the stock-analysis table from database rows. */
function build_admin_orders(): array
{
    $productStock = [];
    foreach (db_get_products() as $product) {
        $productStock[mb_strtolower((string) $product["name"])] = (int) $product["stock"];
    }

    $orders = [];
    foreach (db_get_orders() as $row) {
        $itemsSummary = (string) ($row["items_summary"] ?? "");
        $firstItem = trim(explode(",", $itemsSummary)[0] ?? "");
        $firstItem = trim(preg_replace('/\s+x\d+$/i', "", $firstItem));
        $stock = $productStock[mb_strtolower($firstItem)] ?? 0;

        $orders[] = [
            "id"       => (int) $row["id"],
            "customer" => (string) ($row["customer_name"] ?? ""),
            "item"     => $itemsSummary !== "" ? $itemsSummary : "No items",
            "qty"      => (int) ($row["total_qty"] ?? 0),
            "stock"    => $stock,
            "total"    => (float) ($row["total"] ?? 0),
            "status"   => (string) ($row["status"] ?? "Pending"),
        ];
    }
    return $orders;
}

try {
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = isset($_POST["action"]) ? trim((string) $_POST["action"]) : "";

        if ($action === "add_product") {
            $category = isset($_POST["category"]) ? trim((string) $_POST["category"]) : "";
            $name = isset($_POST["product_name"]) ? trim((string) $_POST["product_name"]) : "";
            $price = isset($_POST["price"]) ? trim((string) $_POST["price"]) : "";
            $stock = isset($_POST["stock"]) ? trim((string) $_POST["stock"]) : "";

            if (empty($category)) {
                $errors["category"] = "Please select a category.";
            } elseif (!in_array($category, $allowedCategories, true)) {
                $errors["category"] = "Invalid category selected.";
            }

            if (empty($name)) {
                $errors["product_name"] = "Product name cannot be empty.";
            } elseif (strlen($name) < 3) {
                $errors["product_name"] = "Product name must contain at least 3 characters.";
            } elseif (!preg_match("/^[A-Za-z0-9 ._-]+$/", $name)) {
                $errors["product_name"] = "Product name contains invalid characters.";
            }

            if ($price === "") {
                $errors["price"] = "Price cannot be empty.";
            } elseif (!is_numeric($price) || (float) $price <= 0) {
                $errors["price"] = "Price must be a number greater than 0.";
            }

            if ($stock === "") {
                $errors["stock"] = "Stock cannot be empty.";
            } elseif (filter_var($stock, FILTER_VALIDATE_INT) === false || (int) $stock < 0) {
                $errors["stock"] = "Stock must be a whole number (0 or more).";
            }

            if (empty($errors)) {
                db_add_product([
                    "category"         => $category,
                    "name"             => $name,
                    "price"            => (float) $price,
                    "stock"            => (int) $stock,
                    "created_by_admin" => (string) ($_SESSION["user_name"] ?? ""),
                ]);
                $success = "Product added to the database successfully.";
                $_POST = [];
            }
        } elseif ($action === "cancel_order") {
            $orderId = isset($_POST["order_id"]) ? (int) $_POST["order_id"] : 0;

            if ($orderId <= 0) {
                $errors["order"] = "Invalid order selected.";
            } elseif (!db_cancel_order($orderId)) {
                $errors["order"] = "Order not found or already cancelled.";
            } else {
                $success = "Order #{$orderId} cancelled after stock analysis.";
            }
        } elseif ($action === "remove_user") {
            $userId = isset($_POST["user_id"]) ? (int) $_POST["user_id"] : 0;
            $role = isset($_POST["role"]) ? trim((string) $_POST["role"]) : "";

            if ($userId <= 0 || $role === "") {
                $errors["user"] = "Invalid user selected.";
            } elseif (!db_delete_user($role, $userId)) {
                $errors["user"] = "User not found or could not be removed.";
            } else {
                $success = $role . " removed from the database successfully.";
            }
        }
    }

    $adminProducts = db_get_products();
    $adminOrders = build_admin_orders();
    $adminUsers = db_get_managed_users();
} catch (Throwable $e) {
    $errors["order"] = "Database error: could not load dashboard data right now.";
    $adminProducts = $adminProducts ?? [];
    $adminOrders = $adminOrders ?? [];
    $adminUsers = $adminUsers ?? [];
}

define("ADMIN_DASHBOARD_INCLUDED", true);
include __DIR__ . "/../view/Admin/admin_dashboard_view.php";
