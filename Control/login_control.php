<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// ---------- Server-side validation ----------
$errors   = [];
$success  = "";
$userType = "";
$name     = isset($_COOKIE["remembered_name"]) ? trim((string) $_COOKIE["remembered_name"]) : "";
$password = "";
$remember = isset($_COOKIE["remembered_name"]) && $_COOKIE["remembered_name"] !== "";

define("MIN_PASSWORD_LENGTH", 8); // must match the minimum used in login.js

$allowedTypes = ["admin", "customer", "manager", "deliverystaff"];

// Already logged in visitors are sent to their page.
if ($_SERVER["REQUEST_METHOD"] !== "POST" && !empty($_SESSION["logged_in"])) {
    if (($_SESSION["user_type"] ?? "") === "admin") {
        header("Location: /clothingstore/view/Admin/admin_dashboard.php");
    } else {
        header("Location: /clothingstore/view/Homepage/clothingstore.php");
    }
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // isset() - check that inputs exist, trim() - remove surrounding whitespace
    $userType = isset($_POST["user_type"]) ? trim($_POST["user_type"]) : "";
    $name     = isset($_POST["name"])      ? trim($_POST["name"])      : "";
    $password = isset($_POST["password"])  ? $_POST["password"]        : "";
    $remember = isset($_POST["remember_me"]);

    // 1. User category must be selected (empty + in_array)
    if (empty($userType)) {
        $errors["user_type"] = "Please select a user type.";
    } elseif (!in_array($userType, $allowedTypes)) {
        $errors["user_type"] = "Invalid user type selected.";
    }

    // 2. Username / email cannot be empty
    if (empty($name)) {
        $errors["name"] = "Name (username or email) cannot be empty.";
    } else {
        // 3. If it looks like an email (contains @), it must be a valid email format
        if (str_contains($name, "@")) {
            if (!filter_var($name, FILTER_VALIDATE_EMAIL)) {
                $errors["name"] = "Please enter a valid email address.";
            }
        } else {
            // otherwise validate as a username
            if (!preg_match("/^[A-Za-z0-9 ._-]+$/", $name)) {
                $errors["name"] = "Name may only contain letters, numbers, spaces, dots, underscores and hyphens.";
            }
        }
    }

    // 4. Password cannot be empty
    if (strlen($password) === 0) {
        $errors["password"] = "Password cannot be empty.";
    }
    // 5. Password must satisfy minimum length
    elseif (strlen($password) < MIN_PASSWORD_LENGTH) {
        $errors["password"] = "Password must be at least " . MIN_PASSWORD_LENGTH . " characters long.";
    }

    if (empty($errors)) {
        require_once __DIR__ . "/../model/auth_db.php";
        try {
            $user = db_find_user_for_login($userType, $name);

            if (!$user || !password_verify($password, (string) ($user["password_hash"] ?? ""))) {
                $errors["password"] = "Invalid credentials or account not found. Please register first.";
            } else {
                // New session ID on login (session security).
                session_regenerate_id(true);

                $_SESSION["logged_in"] = true;
                $_SESSION["user_type"] = $userType;
                $_SESSION["user_name"] = (string) ($user["name"] ?? $name);
                $_SESSION["user_id"]   = (int) ($user["id"] ?? 0);

                // "Remember me" cookie (stores username only, never the password).
                $cookieOptions = [
                    "expires"  => $remember ? time() + (86400 * 30) : time() - 3600,
                    "path"     => "/clothingstore/",
                    "httponly" => true,
                    "samesite" => "Lax",
                ];
                setcookie("remembered_name", $remember ? (string) ($user["name"] ?? $name) : "", $cookieOptions);

                // Last login cookie for a small welcome message.
                setcookie("last_login", date("d M Y, h:i A"), [
                    "expires"  => time() + (86400 * 30),
                    "path"     => "/clothingstore/",
                    "httponly" => true,
                    "samesite" => "Lax",
                ]);

                if ($userType === "customer") {
                    $_SESSION["customer_profile"] = [
                        "name"    => (string) ($user["name"] ?? ""),
                        "phone"   => (string) ($user["phone"] ?? ""),
                        "address" => (string) ($user["address"] ?? ""),
                        "email"   => (string) ($user["email"] ?? ""),
                    ];
                }

                if ($userType === "admin") {
                    header("Location: /clothingstore/view/Admin/admin_dashboard.php");
                } else {
                    header("Location: /clothingstore/view/Homepage/clothingstore.php?login=success");
                }
                exit;
            }
        } catch (Throwable $e) {
            $errors["password"] = "Database error: could not verify login right now.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["form_errors"]  = $errors;
    $_SESSION["form_success"] = $success;
    $_SESSION["form_old"]     = array_diff_key($_POST, array_flip(["password", "confirm_password"]));
}

include __DIR__ . "/../view/Login/login.php";