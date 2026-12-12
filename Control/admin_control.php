<?php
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

// If the page is opened directly (GET), send the user to the form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/Admin/a_registration.html");
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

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
    $errors[] = "Name cannot be empty.";
} elseif (strlen($name) < 3 || !preg_match("/^[A-Za-z ]+$/", $name)) {
    $errors[] = "Name must contain at least 3 characters and only letters.";
}

// ---------- 2. Date of birth: valid, not future, at least 21 years ----------
if (empty($dob)) {
    $errors[] = "Please enter your date of birth.";
} else {
    $parts     = explode("-", $dob);
    $validDate = count($parts) === 3
        && checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]);

    if (!$validDate) {
        $errors[] = "Please enter a valid date of birth.";
    } else {
        $birth = new DateTime($dob);
        $today = new DateTime("today");

        if ($birth > $today) {
            $errors[] = "Date of birth cannot be in the future.";
        } elseif ($birth->diff($today)->y < 21) {
            $errors[] = "Admin must be at least 21 years old.";
        }
    }
}

// ---------- 3. Phone number: 11-digit Bangladeshi number ----------
if (empty($phone)) {
    $errors[] = "Phone number cannot be empty.";
} elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors[] = "Enter a valid 11-digit Bangladeshi phone number.";
}

// ---------- 4. NID: numbers only, exactly 10 digits ----------
if (empty($nid)) {
    $errors[] = "NID number cannot be empty.";
} elseif (!ctype_digit($nid)) {
    $errors[] = "NID must contain numbers only.";
} elseif (strlen($nid) !== 10) {
    $errors[] = "NID must contain 10 digits.";
}

// ---------- 5. Gender: one of the allowed values ----------
if (empty($gender)) {
    $errors[] = "Please select your gender.";
} elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
    $errors[] = "Invalid gender selected.";
}

// ---------- 6. Work experience: at least 30 characters ----------
if (strlen($experience) < 30) {
    $errors[] = "Work experience must contain at least 30 characters.";
}

// ---------- 7. Skills: at least 2 valid skills ----------
$allowedSkills = ["Management", "Computer", "Communication", "Accounting"];

if (count($skills) < 2) {
    $errors[] = "Please select at least 2 skills.";
} else {
    foreach ($skills as $skill) {
        if (!in_array($skill, $allowedSkills, true)) {
            $errors[] = "Invalid skill selected.";
            break;
        }
    }
}

// ---------- 8. Picture: required image, maximum 2MB ----------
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

// ---------- 9. Password: 8+ chars, upper, lower, number, special ----------
$passwordPattern = "/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/";

if ($password === "") {
    $errors[] = "Password cannot be empty.";
} elseif (!preg_match($passwordPattern, $password)) {
    $errors[] = "Password must contain 8 characters, uppercase, lowercase, number and special character.";
}

// ---------- 10. Confirm password ----------
if ($confirm === "") {
    $errors[] = "Please confirm your password.";
} elseif (strcmp($password, $confirm) !== 0) {
    $errors[] = "Passwords do not match.";
}

if (empty($errors)) {
    $success = "Admin registration validated successfully for " . $name . ".";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - Validation</title>
    <link rel="stylesheet" href="../view/Admin/a_registration.css">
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

            <span class="admin-tag">ADMIN PANEL</span>

            <h2>Admin Registration</h2>
            <p class="form-description">Create your administrator account</p>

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

            <form id="adminForm" action="" method="post"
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
                        <td><label for="dob">Date of Birth:</label></td>
                        <td>
                            <input type="date" id="dob" name="dob"
                            value="<?php echo e($dob); ?>" required>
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
                        <td><label for="nid">NID Number:</label></td>
                        <td>
                            <input type="text" id="nid" name="nid" inputmode="numeric"
                            placeholder="Enter your NID number"
                            value="<?php echo e($nid); ?>" required>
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
                        <td><label for="experience">Work Experience:</label></td>
                        <td>
                            <textarea id="experience" name="experience" rows="3" cols="30"
                            placeholder="Describe your experience"><?php echo e($experience); ?></textarea>
                        </td>
                    </tr>

                    <tr>
                        <td>Skills:</td>
                        <td>
                            <input type="checkbox" id="management" name="skills[]" value="Management"
                                <?php if (in_array("Management", $skills, true)) echo "checked"; ?>>
                            <label for="management">Management</label>
                            <br>

                            <input type="checkbox" id="computer" name="skills[]" value="Computer"
                                <?php if (in_array("Computer", $skills, true)) echo "checked"; ?>>
                            <label for="computer">Computer</label>
                            <br>

                            <input type="checkbox" id="communication" name="skills[]" value="Communication"
                                <?php if (in_array("Communication", $skills, true)) echo "checked"; ?>>
                            <label for="communication">Communication</label>
                            <br>

                            <input type="checkbox" id="accounting" name="skills[]" value="Accounting"
                                <?php if (in_array("Accounting", $skills, true)) echo "checked"; ?>>
                            <label for="accounting">Accounting</label>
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
                            placeholder="Abcd@123" required>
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
                                Register Admin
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
