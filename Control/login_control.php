<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// ---------- Server-side validation ----------
$errors   = [];
$success  = "";
$userType = "";
$name     = "";
$password = "";

define("MIN_PASSWORD_LENGTH", 8); // must match the minimum used in login.js

$allowedTypes = ["admin", "customer", "manager", "deliverystaff"];

// Already logged in visitors are sent straight to the home page.
if ($_SERVER["REQUEST_METHOD"] !== "POST" && !empty($_SESSION["logged_in"])) {
    header("Location: /clothingstore/view/Homepage/clothingstore.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // isset() - check that inputs exist, trim() - remove surrounding whitespace
    $userType = isset($_POST["user_type"]) ? trim($_POST["user_type"]) : "";
    $name     = isset($_POST["name"])      ? trim($_POST["name"])      : "";
    $password = isset($_POST["password"])  ? $_POST["password"]        : "";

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
        // No database yet: valid validation creates the login session.
        $_SESSION["logged_in"] = true;
        $_SESSION["user_type"] = $userType;
        $_SESSION["user_name"] = $name;

        header("Location: /clothingstore/view/Homepage/clothingstore.php?login=success");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["form_errors"]  = $errors;
    $_SESSION["form_success"] = $success;
    $_SESSION["form_old"]     = array_diff_key($_POST, array_flip(["password", "confirm_password"]));
}

include __DIR__ . "/../view/Login/login.php";