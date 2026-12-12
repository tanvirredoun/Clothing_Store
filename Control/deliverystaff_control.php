<?php
// ============================================================
// Delivery Staff Registration - PHP Server-Side Validation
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

// If the page is opened directly (GET), send the user to the form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/DeliveryStaff/ds_registration.html");
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// ---------- Read input safely ----------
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

// ---------- 1. Name ----------
if (empty($name)) {
    $errors[] = "Name cannot be empty.";
} elseif (strlen($name) < 3 || !preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors[] = "Name must contain at least 3 characters and only letters.";
}

// ---------- 2. Phone number ----------
if (empty($phone)) {
    $errors[] = "Phone number cannot be empty.";
} elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors[] = "Enter a valid 11-digit Bangladeshi phone number.";
}

// ---------- 3. Date of birth: valid, not future, at least 18 years ----------
if (empty($dob)) {
    $errors[] = "Please enter your date of birth.";
} else {
    $parts = explode("-", $dob);

    if (count($parts) !== 3 || !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
        $errors[] = "Please enter a valid date of birth.";
    } else {
        $birth = new DateTime($dob);
        $today = new DateTime("today");

        if ($birth > $today) {
            $errors[] = "Date of birth cannot be in the future.";
        } elseif ($birth->diff($today)->y < 18) {
            $errors[] = "Delivery staff must be at least 18 years old.";
        }
    }
}

// ---------- 4. Gender ----------
if (empty($gender)) {
    $errors[] = "Please select your gender.";
} elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors[] = "Invalid gender selected.";
}

// ---------- 5. NID: numbers only, 10, 13 or 17 digits ----------
if (empty($nid)) {
    $errors[] = "NID number cannot be empty.";
} elseif (!ctype_digit($nid)) {
    $errors[] = "NID must contain numbers only.";
} elseif (!in_array(strlen($nid), [10, 13, 17], true)) {
    $errors[] = "NID must contain 10, 13 or 17 digits.";
}

// ---------- 6. Vehicle type ----------
$allowedVehicles = ["Bicycle", "Motorcycle", "Electric Bike", "Other"];

if (empty($vehicle)) {
    $errors[] = "Please select a vehicle type.";
} elseif (!in_array($vehicle, $allowedVehicles, true)) {
    $errors[] = "Invalid vehicle type selected.";
}

// ---------- 7. Assigned area ----------
$allowedAreas = [
    "Dhaka", "Dinajpur", "Brahmanbaria", "Gazipur",
    "Chattogram", "Sylhet", "Rajshahi", "Comilla", "Other"
];

if (empty($area)) {
    $errors[] = "Please select your assigned area.";
} elseif (!in_array($area, $allowedAreas, true)) {
    $errors[] = "Invalid area selected.";
}

// ---------- 8. Availability ----------
if (empty($availability)) {
    $errors[] = "Please select your availability.";
} elseif (!in_array($availability, ["Full-time", "Part-time"], true)) {
    $errors[] = "Invalid availability selected.";
}

// ---------- 9. Password ----------
$passwordPattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

if ($password === "") {
    $errors[] = "Password cannot be empty.";
} elseif (!preg_match($passwordPattern, $password)) {
    $errors[] = "Password must contain at least 8 characters, uppercase, lowercase, number and special character.";
}

if ($confirm === "") {
    $errors[] = "Please confirm your password.";
} elseif (strcmp($password, $confirm) !== 0) {
    $errors[] = "Passwords do not match.";
}

if (empty($errors)) {
    $success = "Delivery staff registration validated successfully for " . $name . ".";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Staff Registration - Validation</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #fff0f5; color: #333; }
        h1, h2 { color: #c2185b; }
        a { color: #c2185b; font-weight: bold; text-decoration: none; }
        a:hover { text-decoration: underline; }
        table { background-color: white; }
        td { padding: 8px; }
        input, select, textarea { padding: 7px; }
        button { background-color: #c2185b; color: white; border: none; padding: 8px 14px; cursor: pointer; }
        button:hover { background-color: #880e4f; }
        .error { color: #b00020; background: #ffe6e6; padding: 8px; border-radius: 6px; }
        .ok { color: #1b5e20; background: #e6ffe6; padding: 8px; border-radius: 6px; }
    </style>
</head>

<body>

    <h1>YOUR CHOICE</h1>

    <table width="100%">
        <tr>
            <td align="center"><a href="../view/Homepage/clothingstore.html">Home</a></td>
            <td align="center"><a href="../view/Homepage/about.html">About Us</a></td>
            <td align="center"><a href="../view/Homepage/contact.html">Contact Us</a></td>
            <td align="right"><a href="../view/Login/login.html">Login</a></td>
        </tr>
    </table>

    <hr>

    <h2>Delivery Staff Registration</h2>

    <div id="formMessages">
        <?php foreach ($errors as $error): ?>
            <p class="error"><?php echo e($error); ?></p>
        <?php endforeach; ?>

        <?php if ($success !== ""): ?>
            <p class="ok"><?php echo e($success); ?></p>
        <?php endif; ?>
    </div>

    <form action="" method="post">

        <table>

            <tr>
                <td>Name:</td>
                <td>
                    <input type="text" name="name" placeholder="Enter your name"
                    value="<?php echo e($name); ?>" required>
                </td>
            </tr>

            <tr>
                <td>Phone Number:</td>
                <td>
                    <input type="tel" name="phone" placeholder="Enter your number"
                    value="<?php echo e($phone); ?>" required>
                </td>
            </tr>

            <tr>
                <td>Date of Birth:</td>
                <td>
                    <input type="date" name="dob" value="<?php echo e($dob); ?>" required>
                </td>
            </tr>

            <tr>
                <td>Gender:</td>
                <td>
                    <input type="radio" name="gender" value="Male"
                        <?php if ($gender === "Male") echo "checked"; ?> required> Male
                    <input type="radio" name="gender" value="Female"
                        <?php if ($gender === "Female") echo "checked"; ?>> Female
                    <input type="radio" name="gender" value="Other"
                        <?php if ($gender === "Other") echo "checked"; ?>> Other
                </td>
            </tr>

            <tr>
                <td>NID Number:</td>
                <td>
                    <input type="text" name="nid" inputmode="numeric"
                    placeholder="Enter your NID number"
                    value="<?php echo e($nid); ?>" required>
                </td>
            </tr>

            <tr>
                <td>Vehicle Type:</td>
                <td>
                    <select name="vehicle" required>
                        <option value="">Select Vehicle</option>
                        <?php foreach ($allowedVehicles as $option): ?>
                            <option value="<?php echo e($option); ?>"
                                <?php if ($vehicle === $option) echo "selected"; ?>>
                                <?php echo e($option); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Assigned Area:</td>
                <td>
                    <select name="area" required>
                        <option value="">Select Area</option>
                        <?php foreach ($allowedAreas as $option): ?>
                            <option value="<?php echo e($option); ?>"
                                <?php if ($area === $option) echo "selected"; ?>>
                                <?php echo e($option); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Availability:</td>
                <td>
                    <input type="radio" name="availability" value="Full-time"
                        <?php if ($availability === "Full-time") echo "checked"; ?> required> Full-time
                    <input type="radio" name="availability" value="Part-time"
                        <?php if ($availability === "Part-time") echo "checked"; ?>> Part-time
                </td>
            </tr>

            <tr>
                <td>Password:</td>
                <td>
                    <input type="password" name="password" placeholder="Abcd@123" required>
                </td>
            </tr>

            <tr>
                <td>Confirm Password:</td>
                <td>
                    <input type="password" name="confirm_password"
                    placeholder="Rewrite your password" required>
                </td>
            </tr>

            <tr>
                <td>
                    <button type="reset">Cancel</button>
                </td>
                <td>
                    <button type="submit">Register</button>
                </td>
            </tr>

            <tr>
                <td>
                    Already have an account?
                    <a href="../view/Login/login.html">Login</a>
                </td>
            </tr>

        </table>

    </form>

</body>

</html>
