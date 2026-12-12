<?php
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

// If the page is opened directly (GET), send the user to the form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/Manager/m_registration.html");
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// ---------- Read input safely ----------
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

// ---------- 3. Email ----------
if (empty($email)) {
    $errors[] = "Email cannot be empty.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// ---------- 4. Gender ----------
if (empty($gender)) {
    $errors[] = "Please select your gender.";
} elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors[] = "Invalid gender selected.";
}

// ---------- 5. NID: numbers only, exactly 15 digits ----------
if (empty($nid)) {
    $errors[] = "NID number cannot be empty.";
} elseif (!ctype_digit($nid)) {
    $errors[] = "NID must contain numbers only.";
} elseif (strlen($nid) !== 15) {
    $errors[] = "NID must contain 15 digits.";
}

// ---------- 6. Address ----------
if (empty($address)) {
    $errors[] = "Address cannot be empty.";
} elseif (strlen($address) < 5) {
    $errors[] = "Address must contain at least 5 characters.";
}

// ---------- 7. Department ----------
$allowedDepartments = [
    "Sales and Orders",
    "Customer Service",
    "Delivery Management",
    "Accounts and Finance"
];

if (empty($department)) {
    $errors[] = "Please select a department.";
} elseif (!in_array($department, $allowedDepartments, true)) {
    $errors[] = "Invalid department selected.";
}

// ---------- 8. Date of birth and joining date ----------
$dobValid = false;
$dobDate  = null;

if (empty($dob)) {
    $errors[] = "Please enter your date of birth.";
} else {
    $parts = explode("-", $dob);
    if (count($parts) !== 3 || !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
        $errors[] = "Please enter a valid date of birth.";
    } else {
        $dobDate  = new DateTime($dob);
        $dobValid = true;

        if ($dobDate > new DateTime("today")) {
            $errors[] = "Date of birth cannot be in the future.";
        }
    }
}

if (empty($joiningDate)) {
    $errors[] = "Please select your joining date.";
} else {
    $parts = explode("-", $joiningDate);
    if (count($parts) !== 3 || !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
        $errors[] = "Please enter a valid joining date.";
    } elseif ($dobValid && new DateTime($joiningDate) <= $dobDate) {
        $errors[] = "Joining date must be after your date of birth.";
    }
}

// ---------- 9. Work experience: at least 20 characters ----------
if (strlen($experience) < 20) {
    $errors[] = "Work experience must contain at least 20 characters.";
}

// ---------- 10. Salary: numeric and at least 10,000 ----------
if (empty($salary)) {
    $errors[] = "Please enter your desired salary.";
} elseif (!is_numeric($salary) || (float) $salary <= 0) {
    $errors[] = "Salary must be greater than zero.";
} elseif ((float) $salary < 10000) {
    $errors[] = "Manager salary must be at least 10,000 BDT.";
}

// ---------- 11. Picture: required image, maximum 2MB ----------
if (!isset($_FILES["picture"]) || $_FILES["picture"]["error"] === UPLOAD_ERR_NO_FILE) {
    $errors[] = "Please upload your profile picture.";
} elseif ($_FILES["picture"]["error"] !== UPLOAD_ERR_OK) {
    $errors[] = "There was a problem uploading your picture.";
} else {
    $allowedTypes = ["image/jpeg", "image/png", "image/gif", "image/webp"];
    $type         = function_exists("mime_content_type")
        ? mime_content_type($_FILES["picture"]["tmp_name"])
        : $_FILES["picture"]["type"];

    if (!in_array($type, $allowedTypes, true)) {
        $errors[] = "Only image files (JPG, PNG, GIF, WEBP) are allowed.";
    }
    if ($_FILES["picture"]["size"] > 2 * 1024 * 1024) {
        $errors[] = "Picture size must not exceed 2MB.";
    }
}

// ---------- 12. Password ----------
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
    $success = "Manager registration validated successfully for " . $name . ".";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Registration - Validation</title>
    <link rel="stylesheet" href="../view/Manager/m_registration.css">
</head>

<body id="top">

    <header class="site-header">
        <h1>YOUR CHOICE</h1>
        <p class="tagline">Your Style, Your Fashion!</p>
    </header>

    <hr>

    <table class="navigation">
        <tr>
            <td><a href="../view/Homepage/clothingstore.html">Home</a></td>
            <td><a href="../view/Homepage/about.html">About Us</a></td>
            <td><a href="../view/Homepage/contact.html">Contact Us</a></td>
            <td><a href="../view/Login/login.html">Login</a></td>
        </tr>
    </table>

    <main class="main-content">

        <section class="form-card">

            <span class="role-tag">MANAGER PANEL</span>

            <h2>Manager Registration</h2>
            <p class="form-description">Register your manager account</p>

            <div id="formMessages">
                <?php foreach ($errors as $error): ?>
                    <p style="color:#b00020; background:#ffe6e6; padding:8px; border-radius:6px;">
                        <?php echo e($error); ?>
                    </p>
                <?php endforeach; ?>

                <?php if ($success !== ""): ?>
                    <p style="color:#1b5e20; background:#e6ffe6; padding:8px; border-radius:6px;">
                        <?php echo e($success); ?>
                    </p>
                <?php endif; ?>
            </div>

            <form id="managerForm" action="" method="post"
                  enctype="multipart/form-data" novalidate>

                <table class="form-table">

                    <tr>
                        <td><label for="name">Name:</label></td>
                        <td>
                            <input type="text" id="name" name="name"
                            placeholder="Enter your name"
                            value="<?php echo e($name); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="phone">Phone Number:</label></td>
                        <td>
                            <input type="tel" id="phone" name="phone"
                            placeholder="Enter your number"
                            value="<?php echo e($phone); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="email">Email:</label></td>
                        <td>
                            <input type="email" id="email" name="email"
                            placeholder="Enter your email"
                            value="<?php echo e($email); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="dob">Date of Birth:</label></td>
                        <td>
                            <input type="date" id="dob" name="dob"
                            value="<?php echo e($dob); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <td>Gender:</td>
                        <td>
                            <input type="radio" id="male" name="gender" value="Male"
                                <?php if ($gender === "Male") echo "checked"; ?> required>
                            <label for="male">Male</label>

                            <input type="radio" id="female" name="gender" value="Female"
                                <?php if ($gender === "Female") echo "checked"; ?>>
                            <label for="female">Female</label>

                            <input type="radio" id="other" name="gender" value="Other"
                                <?php if ($gender === "Other") echo "checked"; ?>>
                            <label for="other">Other</label>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="nid">NID Number:</label></td>
                        <td>
                            <input type="text" id="nid" name="nid" inputmode="numeric"
                            placeholder="Enter your NID number"
                            value="<?php echo e($nid); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="address">Address:</label></td>
                        <td>
                            <textarea id="address" name="address" rows="3" cols="30"
                            placeholder="Enter your address" required><?php echo e($address); ?></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="department">Department:</label></td>
                        <td>
                            <select id="department" name="department" required>
                                <option value="">Select Department</option>
                                <?php foreach ($allowedDepartments as $dept): ?>
                                    <option value="<?php echo e($dept); ?>"
                                        <?php if ($department === $dept) echo "selected"; ?>>
                                        <?php echo e($dept); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="joining_date">Joining Date:</label></td>
                        <td>
                            <input type="date" id="joining_date" name="joining_date"
                            value="<?php echo e($joiningDate); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="experience">Work Experience:</label></td>
                        <td>
                            <textarea id="experience" name="experience" rows="3" cols="30"
                            placeholder="Describe your experience"><?php echo e($experience); ?></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="salary">Salary:</label></td>
                        <td>
                            <input type="number" id="salary" name="salary"
                            placeholder="Enter your desired salary" min="10000"
                            value="<?php echo e($salary); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="picture">Picture:</label></td>
                        <td>
                            <input type="file" id="picture" name="picture"
                            accept="image/*" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>
                            <input type="password" id="password" name="password"
                            placeholder="Enter your password" required>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="confirm_password">Confirm Password:</label></td>
                        <td>
                            <input type="password" id="confirm_password" name="confirm_password"
                            placeholder="Rewrite your password" required>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" class="button-cell">
                            <button type="reset" class="cancel-btn">Cancel</button>
                            <button type="submit" class="register-btn" id="registerBtn">
                                Register Manager
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" class="login-link">
                            Already have an account?
                            <a href="../view/Login/login.html">Login</a>
                        </td>
                    </tr>

                </table>

            </form>

        </section>

    </main>

    <footer class="site-footer">
        <h3>Contact Information</h3>
        <p>Email: your_choice@gmail.com</p>
        <p>Phone: 01311317311</p>
        <hr>
        <p>Copyright &copy; 2026 YOUR CHOICE</p>
    </footer>

    <a href="#top" class="fixed-contact">&uarr; Back to Top</a>

</body>

</html>
