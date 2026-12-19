<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// ============================================================
// Delivery Staff Registration - PHP Validation + Database Save
// File: Control/deliverystaff_control.php
// ============================================================

$errors  = [];
$success = "";

$name         = "";
$phone        = "";
$dob          = "";
$gender       = "";
$nid          = "";
$vehicle      = "";
$area         = "";
$availability = "";

$allowedVehicles = ["Bicycle", "Motorcycle", "Electric Bike", "Other"];
$allowedAreas = [
    "Dhaka", "Dinajpur", "Brahmanbaria", "Gazipur",
    "Chattogram", "Sylhet", "Rajshahi", "Comilla", "Other"
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Read input
    $name         = isset($_POST["name"]) ? trim($_POST["name"]) : "";
    $phone        = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
    $dob          = isset($_POST["dob"]) ? trim($_POST["dob"]) : "";
    $gender       = isset($_POST["gender"]) ? trim($_POST["gender"]) : "";
    $nid          = isset($_POST["nid"]) ? trim($_POST["nid"]) : "";
    $vehicle      = isset($_POST["vehicle"]) ? trim($_POST["vehicle"]) : "";
    $area         = isset($_POST["area"]) ? trim($_POST["area"]) : "";
    $availability = isset($_POST["availability"]) ? trim($_POST["availability"]) : "";
    $password     = isset($_POST["password"]) ? $_POST["password"] : "";
    $confirm      = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";

    // Name
    if (empty($name)) {
        $errors["name"] = "Name cannot be empty.";
    } elseif (strlen($name) < 3 || !preg_match("/^[A-Za-z ]+$/", $name)) {
        $errors["name"] = "Name must contain at least 3 characters and only letters.";
    }

    // Phone number
    if (empty($phone)) {
        $errors["phone"] = "Phone number cannot be empty.";
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors["phone"] = "Enter a valid 11-digit Bangladeshi phone number.";
    }

    // Date of birth
    if (empty($dob)) {
        $errors["dob"] = "Please enter your date of birth.";
    } else {
        $parts = explode("-", $dob);
        if (count($parts) !== 3 || !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
            $errors["dob"] = "Please enter a valid date of birth.";
        } else {
            $birth = new DateTime($dob);
            $today = new DateTime("today");
            if ($birth > $today) {
                $errors["dob"] = "Date of birth cannot be in the future.";
            } elseif ($birth->diff($today)->y < 18) {
                $errors["dob"] = "Delivery staff must be at least 18 years old.";
            }
        }
    }

    // Gender
    if (empty($gender)) {
        $errors["gender"] = "Please select your gender.";
    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $errors["gender"] = "Invalid gender selected.";
    }

    // NID
    if (empty($nid)) {
        $errors["nid"] = "NID number cannot be empty.";
    } elseif (!ctype_digit($nid)) {
        $errors["nid"] = "NID must contain numbers only.";
    } elseif (!in_array(strlen($nid), [10, 13, 17], true)) {
        $errors["nid"] = "NID must contain 10, 13 or 17 digits.";
    }

    // Vehicle type
    if (empty($vehicle)) {
        $errors["vehicle"] = "Please select a vehicle type.";
    } elseif (!in_array($vehicle, $allowedVehicles, true)) {
        $errors["vehicle"] = "Invalid vehicle type selected.";
    }

    // Assigned area
    if (empty($area)) {
        $errors["area"] = "Please select your assigned area.";
    } elseif (!in_array($area, $allowedAreas, true)) {
        $errors["area"] = "Invalid area selected.";
    }

    // Availability
    if (empty($availability)) {
        $errors["availability"] = "Please select your availability.";
    } elseif (!in_array($availability, ["Full-time", "Part-time"], true)) {
        $errors["availability"] = "Invalid availability selected.";
    }

    // Password
    $passwordPattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";
    if ($password === "") {
        $errors["password"] = "Password cannot be empty.";
    } elseif (!preg_match($passwordPattern, $password)) {
        $errors["password"] = "Password must contain at least 8 characters, uppercase, lowercase, number and special character.";
    }

    if ($confirm === "") {
        $errors["confirm_password"] = "Please confirm your password.";
    } elseif (strcmp($password, $confirm) !== 0) {
        $errors["confirm_password"] = "Passwords do not match.";
    }

    if (empty($errors)) {
        require_once __DIR__ . "/../model/delivery_staff_db.php";
        try {
            db_create_delivery_staff([
                "name"          => $name,
                "phone"         => $phone,
                "dob"           => $dob,
                "gender"        => $gender,
                "nid"           => $nid,
                "vehicle"       => $vehicle,
                "area"          => $area,
                "availability"  => $availability,
                "password_hash" => password_hash($password, PASSWORD_DEFAULT),
            ]);

            $success = "Delivery staff registration saved to database for " . $name . ".";
            $_POST = [];
            $name = $phone = $dob = $gender = $nid = $vehicle = $area = $availability = "";
        } catch (Throwable $e) {
            $errors["name"] = "Database error: could not save delivery staff registration right now.";
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["form_errors"]  = $errors;
    $_SESSION["form_success"] = $success;
    $_SESSION["form_old"]     = array_diff_key($_POST, array_flip(["password", "confirm_password"]));
}

include __DIR__ . "/../view/DeliveryStaff/ds_registration.php";
