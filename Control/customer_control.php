<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// ============================================================
// Customer Registration - PHP Server-Side Validation
// File: Control/customer_control.php
// ============================================================

$errors  = [];
$success = "";

$name    = "";
$phone   = "";
$address = "";
$email   = "";



// ---------- Only validate when the form is submitted (POST) ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

// ---------- Read input safely ----------
$name    = isset($_POST["name"]) ? trim($_POST["name"]) : "";
$phone   = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
$address = isset($_POST["address"]) ? trim($_POST["address"]) : "";
$email   = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$password = isset($_POST["password"]) ? $_POST["password"] : "";
$confirm  = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";

// ---------- 1. Name: letters and spaces, at least 3 characters ----------
if (empty($name)) {
    $errors["name"] = "Name cannot be empty.";
} elseif (strlen($name) < 3 || !preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors["name"] = "Name must contain at least 3 characters and only letters.";
}

// ---------- 2. Phone number: 11-digit Bangladeshi number ----------
if (empty($phone)) {
    $errors["phone"] = "Phone number cannot be empty.";
} elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors["phone"] = "Enter a valid 11-digit Bangladeshi phone number.";
}

// ---------- 3. Address: at least 5 characters ----------
if (empty($address)) {
    $errors["address"] = "Address cannot be empty.";
} elseif (strlen($address) < 5) {
    $errors["address"] = "Address must contain at least 5 characters.";
}

// ---------- 4. Email ----------
if (empty($email)) {
    $errors["email"] = "Email cannot be empty.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Please enter a valid email address.";
}

// ---------- 5. Password: 8+ chars, upper, lower, number, special ----------
$passwordPattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

if ($password === "") {
    $errors["password"] = "Password cannot be empty.";
} elseif (!preg_match($passwordPattern, $password)) {
    $errors["password"] = "Password must contain at least 8 characters, uppercase, lowercase, number and special character.";
}

// ---------- 6. Confirm password ----------
if ($confirm === "") {
    $errors["confirm_password"] = "Please confirm your password.";
} elseif (strcmp($password, $confirm) !== 0) {
    $errors["confirm_password"] = "Passwords do not match.";
}

if (empty($errors)) {
    require_once __DIR__ . '/../model/customer_db.php';
    try {
        $existing = db_find_customer_by_name_or_email($email);
        if ($existing) {
            $errors["email"] = "This email is already registered. Please log in.";
        } else {
            db_create_customer([
                'name' => $name,
                'phone' => $phone,
                'address' => $address,
                'email' => $email,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            $_SESSION["registration_success"] = "Account registered successfully. Please log in with your new account.";
            header("Location: /clothingstore/view/Login/login.php");
            exit;
        }
    } catch (Throwable $e) {
        $errors["email"] = "Database error: could not save registration right now.";
    }
}

}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["form_errors"]  = $errors;
    $_SESSION["form_success"] = $success;
    $_SESSION["form_old"]     = array_diff_key($_POST, array_flip(["password", "confirm_password"]));
}

include __DIR__ . "/../view/Customer/c_registration.php";
