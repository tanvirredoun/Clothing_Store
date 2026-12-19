<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// ============================================================
// Admin Registration - PHP Server-Side Validation
// File: Control/admin_control.php
// ============================================================

$errors  = [];
$success = "";

$name       = "";
$dob        = "";
$phone      = "";
$nid        = "";
$gender     = "";
$experience = "";
$skills     = [];



// ---------- Only validate when the form is submitted (POST) ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {

// ---------- Read input safely ----------
$name       = isset($_POST["name"]) ? trim($_POST["name"]) : "";
$dob        = isset($_POST["dob"]) ? trim($_POST["dob"]) : "";
$phone      = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
$nid        = isset($_POST["nid"]) ? trim($_POST["nid"]) : "";
$gender     = isset($_POST["gender"]) ? trim($_POST["gender"]) : "";
$experience = isset($_POST["experience"]) ? trim($_POST["experience"]) : "";
$skills     = (isset($_POST["skills"]) && is_array($_POST["skills"])) ? $_POST["skills"] : [];
$password   = isset($_POST["password"]) ? $_POST["password"] : "";
$confirm    = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";

// ---------- 1. Name: not empty, at least 3 letters ----------
if (empty($name)) {
    $errors["name"] = "Name cannot be empty.";
} elseif (strlen($name) < 3 || !preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors["name"] = "Name must contain at least 3 characters and only letters.";
}

// ---------- 2. Date of birth: valid, not future, at least 21 years ----------
if (empty($dob)) {
    $errors["dob"] = "Please enter your date of birth.";
} else {
    $parts     = explode("-", $dob);
    $validDate = count($parts) === 3
        && checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]);

    if (!$validDate) {
        $errors["dob"] = "Please enter a valid date of birth.";
    } else {
        $birth = new DateTime($dob);
        $today = new DateTime("today");

        if ($birth > $today) {
            $errors["dob"] = "Date of birth cannot be in the future.";
        } elseif ($birth->diff($today)->y < 21) {
            $errors["dob"] = "Admin must be at least 21 years old.";
        }
    }
}

// ---------- 3. Phone number: 11-digit Bangladeshi number ----------
if (empty($phone)) {
    $errors["phone"] = "Phone number cannot be empty.";
} elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors["phone"] = "Enter a valid 11-digit Bangladeshi phone number.";
}

// ---------- 4. NID: numbers only, exactly 10 digits ----------
if (empty($nid)) {
    $errors["nid"] = "NID number cannot be empty.";
} elseif (!ctype_digit($nid)) {
    $errors["nid"] = "NID must contain numbers only.";
} elseif (strlen($nid) !== 10) {
    $errors["nid"] = "NID must contain 10 digits.";
}

// ---------- 5. Gender: one of the allowed values ----------
if (empty($gender)) {
    $errors["gender"] = "Please select your gender.";
} elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors["gender"] = "Invalid gender selected.";
}

// ---------- 6. Work experience: at least 30 characters ----------
if (strlen($experience) < 30) {
    $errors["experience"] = "Work experience must contain at least 30 characters.";
}

// ---------- 7. Skills: at least 2 valid skills ----------
$allowedSkills = ["Management", "Computer", "Communication", "Accounting"];

if (count($skills) < 2) {
    $errors["skills"] = "Please select at least 2 skills.";
} else {
    foreach ($skills as $skill) {
        if (!in_array($skill, $allowedSkills, true)) {
            $errors["skills"] = "Invalid skill selected.";
            break;
        }
    }
}

// ---------- 8. Picture: required image, maximum 2MB ----------
if (!isset($_FILES["picture"]) || $_FILES["picture"]["error"] === UPLOAD_ERR_NO_FILE) {
    $errors["picture"] = "Please upload your profile picture.";
} elseif ($_FILES["picture"]["error"] !== UPLOAD_ERR_OK) {
    $errors["picture"] = "There was a problem uploading your picture.";
} else {
    $allowedTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];
    $type         = function_exists("mime_content_type")
        ? mime_content_type($_FILES["picture"]["tmp_name"])
        : $_FILES["picture"]["type"];

    if (!in_array($type, $allowedTypes, true)) {
        $errors["picture"] = "Only image files (JPG, PNG, GIF, WEBP) are allowed.";
    }
    if ($_FILES["picture"]["size"] > 2 * 1024 * 1024) {
        $errors["picture"] = "Picture size must not exceed 2MB.";
    }
}

// ---------- 9. Password: 8+ chars, upper, lower, number, special ----------
$passwordPattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

if ($password === "") {
    $errors["password"] = "Password cannot be empty.";
} elseif (!preg_match($passwordPattern, $password)) {
    $errors["password"] = "Password must contain 8 characters, uppercase, lowercase, number and special character.";
}

// ---------- 10. Confirm password ----------
if ($confirm === "") {
    $errors["confirm_password"] = "Please confirm your password.";
} elseif (strcmp($password, $confirm) !== 0) {
    $errors["confirm_password"] = "Passwords do not match.";
}

if (empty($errors)) {
    require_once __DIR__ . '/../model/admin_db.php';
    try {
        $pictureName = null;
        if (isset($_FILES['picture']) && ($_FILES['picture']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/admins';
            if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }
            $ext = pathinfo((string)$_FILES['picture']['name'], PATHINFO_EXTENSION);
            $safeExt = preg_replace('/[^a-zA-Z0-9]/', '', (string)$ext);
            $pictureName = 'admin_' . time() . '_' . mt_rand(1000,9999) . ($safeExt ? '.' . strtolower($safeExt) : '');
            @move_uploaded_file($_FILES['picture']['tmp_name'], $uploadDir . '/' . $pictureName);
        }
        db_create_admin([
            'name' => $name,
            'dob' => $dob,
            'phone' => $phone,
            'nid' => $nid,
            'gender' => $gender,
            'experience' => $experience,
            'skills' => implode(', ', $skills),
            'picture' => $pictureName,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        $success = "Admin registration saved to database for " . $name . ".";
        $_POST = [];
        $name=$dob=$phone=$nid=$gender=$experience=''; $skills=[];
    } catch (Throwable $e) {
        $errors['name'] = "Database error: could not save admin registration right now.";
    }
}

}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["form_errors"]  = $errors;
    $_SESSION["form_success"] = $success;
    $_SESSION["form_old"]     = array_diff_key($_POST, array_flip(["password", "confirm_password"]));
}

include __DIR__ . "/../view/Admin/a_registration.php";
