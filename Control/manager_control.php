<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// ============================================================
// Manager Registration - PHP Server-Side Validation
// File: Control/manager_control.php
// ============================================================

$errors  = [];
$success = "";

$name        = "";
$phone       = "";
$email       = "";
$dob         = "";
$gender      = "";
$nid         = "";
$address     = "";
$department  = "";
$joiningDate = "";
$experience  = "";
$salary      = "";

$allowedDepartments = [
    "Sales and Orders",
    "Customer Service",
    "Delivery Management",
    "Accounts and Finance"
];



if ($_SERVER["REQUEST_METHOD"] === "POST") {

$name        = isset($_POST["name"]) ? trim($_POST["name"]) : "";
$phone       = isset($_POST["phone"]) ? trim($_POST["phone"]) : "";
$email       = isset($_POST["email"]) ? trim($_POST["email"]) : "";
$dob         = isset($_POST["dob"]) ? trim($_POST["dob"]) : "";
$gender      = isset($_POST["gender"]) ? trim($_POST["gender"]) : "";
$nid         = isset($_POST["nid"]) ? trim($_POST["nid"]) : "";
$address     = isset($_POST["address"]) ? trim($_POST["address"]) : "";
$department  = isset($_POST["department"]) ? trim($_POST["department"]) : "";
$joiningDate = isset($_POST["joining_date"]) ? trim($_POST["joining_date"]) : "";
$experience  = isset($_POST["experience"]) ? trim($_POST["experience"]) : "";
$salary      = isset($_POST["salary"]) ? trim($_POST["salary"]) : "";
$password    = isset($_POST["password"]) ? $_POST["password"] : "";
$confirm     = isset($_POST["confirm_password"]) ? $_POST["confirm_password"] : "";

//  Name 
if (empty($name)) {
    $errors["name"] = "Name cannot be empty.";
} elseif (strlen($name) < 3 || !preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors["name"] = "Name must contain at least 3 characters and only letters.";
}

//  Phone number 
if (empty($phone)) {
    $errors["phone"] = "Phone number cannot be empty.";
} elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors["phone"] = "Enter a valid 11-digit Bangladeshi phone number.";
}

// Email
if (empty($email)) {
    $errors["email"] = "Email cannot be empty.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors["email"] = "Please enter a valid email address.";
}

//  Gender
if (empty($gender)) {
    $errors["gender"] = "Please select your gender.";
} elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors["gender"] = "Invalid gender selected.";
}

//  NID
if (empty($nid)) {
    $errors["nid"] = "NID number cannot be empty.";
} elseif (!ctype_digit($nid)) {
    $errors["nid"] = "NID must contain numbers only.";
} elseif (strlen($nid) !== 15) {
    $errors["nid"] = "NID must contain 15 digits.";
}

// Address
if (empty($address)) {
    $errors["address"] = "Address cannot be empty.";
} elseif (strlen($address) < 5) {
    $errors["address"] = "Address must contain at least 5 characters.";
}

// Department 
if (empty($department)) {
    $errors["department"] = "Please select a department.";
} elseif (!in_array($department, $allowedDepartments, true)) {
    $errors["department"] = "Invalid department selected.";
}

// . Date of birth
$dobValid = false;
$dobDate  = null;

if (empty($dob)) {
    $errors["dob"] = "Please enter your date of birth.";
} else {
    $parts = explode("-", $dob);
    if (count($parts) !== 3 || !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
        $errors["dob"] = "Please enter a valid date of birth.";
    } else {
        $dobDate  = new DateTime($dob);
        $dobValid = true;

        if ($dobDate > new DateTime("today")) {
            $errors["dob"] = "Date of birth cannot be in the future.";
        }
    }
}

if (empty($joiningDate)) {
    $errors["joining_date"] = "Please select your joining date.";
} else {
    $parts = explode("-", $joiningDate);
    if (count($parts) !== 3 || !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
        $errors["joining_date"] = "Please enter a valid joining date.";
    } elseif ($dobValid && new DateTime($joiningDate) <= $dobDate) {
        $errors["joining_date"] = "Joining date must be after your date of birth.";
    }
}

//  Work experience
if (strlen($experience) < 20) {
    $errors["experience"] = "Work experience must contain at least 20 characters.";
}

// Salary
if (empty($salary)) {
    $errors["salary"] = "Please enter your desired salary.";
} elseif (!is_numeric($salary) || (float) $salary <= 0) {
    $errors["salary"] = "Salary must be greater than zero.";
} elseif ((float) $salary < 10000) {
    $errors["salary"] = "Manager salary must be at least 10,000 BDT.";
}

//  Picture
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

//  Password 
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
    require_once __DIR__ . '/../model/manager_db.php';
    try {
        $pictureName = null;
        if (isset($_FILES['picture']) && ($_FILES['picture']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/managers';
            if (!is_dir($uploadDir)) { @mkdir($uploadDir, 0777, true); }
            $ext = pathinfo((string)$_FILES['picture']['name'], PATHINFO_EXTENSION);
            $safeExt = preg_replace('/[^a-zA-Z0-9]/', '', (string)$ext);
            $pictureName = 'manager_' . time() . '_' . mt_rand(1000,9999) . ($safeExt ? '.' . strtolower($safeExt) : '');
            @move_uploaded_file($_FILES['picture']['tmp_name'], $uploadDir . '/' . $pictureName);
        }
        db_create_manager([
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'dob' => $dob,
            'gender' => $gender,
            'nid' => $nid,
            'address' => $address,
            'department' => $department,
            'joining_date' => $joiningDate,
            'experience' => $experience,
            'salary' => (float)$salary,
            'picture' => $pictureName,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        $success = "Manager registration saved to database for " . $name . ".";
        $_POST = [];
        $name=$phone=$email=$dob=$gender=$nid=$address=$department=$joiningDate=$experience=$salary='';
    } catch (Throwable $e) {
        $errors['name'] = "Database error: could not save manager registration right now.";
    }
}

}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $_SESSION["form_errors"]  = $errors;
    $_SESSION["form_success"] = $success;
    $_SESSION["form_old"]     = array_diff_key($_POST, array_flip(["password", "confirm_password"]));
}

include __DIR__ . "/../view/Manager/m_registration.php";
