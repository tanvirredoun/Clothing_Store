<?php
// ============================================================
// Login Form - PHP Server-Side Validation
// File: Control/login_control.php
// ============================================================

$errors   = [];
$success  = "";
$userType = "";
$name     = "";
$password = "";

define("MIN_PASSWORD_LENGTH", 6); // must match MIN_PASSWORD_LENGTH in view/Login/login.js

$allowedTypes = ["admin", "customer", "manager", "deliverystaff"];

// If the page is opened directly (GET), send the user to the login form
<<<<<<< HEAD
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/Login/login.php");
=======
if (!isset($_SERVER["REQUEST_METHOD"]) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/Login/login.html");
>>>>>>> origin/master
    exit;
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function readPostString($key)
{
    return (isset($_POST[$key]) && is_string($_POST[$key])) ? $_POST[$key] : "";
}

// Read and normalize inputs safely
$userType = trim(readPostString("user_type"));
$name     = trim(readPostString("name"));
$password = readPostString("password");

// 1. User category must be selected and valid
if ($userType === "") {
    $errors[] = "Please select a user type.";
} elseif (!in_array($userType, $allowedTypes, true)) {
    $errors[] = "Invalid user type selected.";
}

// 2. Username / email cannot be empty
if ($name === "") {
    $errors[] = "Username/Email cannot be empty.";
} else {
    // 3. If it looks like an email (contains @), validate email format;
    //    otherwise validate as a username
    if (strpos($name, "@") !== false) {
        if (!filter_var($name, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }
    } elseif (!preg_match("/^[A-Za-z0-9 ._-]+$/", $name)) {
        $errors[] = "Name may only contain letters, numbers, spaces, dots, underscores and hyphens.";
    }
}

// 4. Password cannot be empty and must satisfy minimum length
$passwordLength = function_exists("mb_strlen")
    ? mb_strlen($password, "UTF-8")
    : strlen($password);

if ($password === "") {
    $errors[] = "Password cannot be empty.";
} elseif ($passwordLength < MIN_PASSWORD_LENGTH) {
    $errors[] = "Password must contain at least " . MIN_PASSWORD_LENGTH . " characters.";
}

if (empty($errors)) {
    $success = "Validation successful. Logging in as " . $userType . "...";
    // TODO: check credentials against your database / session here
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Your Choice - Login</title>
    <link rel="stylesheet" href="../view/Login/login.css">
</head>

<body>

    <h1>Your Choice</h1>

    <table width="100%">
        <tr>
            <td align="center">
                <a href="../view/Homepage/clothingstore.php">Home</a>
            </td>

            <td align="center">
                <a href="../view/Homepage/about.php">About</a>
            </td>

            <td align="center">
                <a href="../view/Homepage/contact.php">Contact Us</a>
            </td>
        </tr>
    </table>

    <hr>

    <h2>Login</h2>

    <form id="loginForm" method="post" action="" novalidate>

        <table>

            <tr>
                <td>Select User Type:</td>

                <td>
                    <select name="user_type" id="user_type" required>

                        <option value="">Select an option</option>

                        <option value="admin" <?php if ($userType === "admin") echo "selected"; ?>>Admin</option>

                        <option value="customer" <?php if ($userType === "customer") echo "selected"; ?>>Customer</option>

                        <option value="manager" <?php if ($userType === "manager") echo "selected"; ?>>Manager</option>

                        <option value="deliverystaff" <?php if ($userType === "deliverystaff") echo "selected"; ?>>Delivery Staff</option>

                    </select>
                </td>
            </tr>


            <tr>
                <td>Name:</td>

                <td>
                    <input type="text"
                    name="name"
                    id="name"
                    placeholder="Enter your name"
                    value="<?php echo e($name); ?>"
                    required>
                </td>
            </tr>


            <tr>
                <td>Password:</td>

                <td>
                    <input type="password"
                    name="password"
                    id="password"
                    placeholder="Enter your password"
                    required>
                </td>
            </tr>


            <tr>
                <td>
                    <button type="reset">Cancel</button>
                </td>

                <td>
                    <button type="submit" id="loginBtn">Login</button>
                </td>
            </tr>

        </table>

    </form>


    <!-- Display Validation Messages -->

    <div id="formMessages"<?php
        if (!empty($errors)) {
            echo ' style="color:red; background-color:#ffe6e6; padding:10px 16px; border-radius:6px;"';
        } elseif ($success !== "") {
            echo ' style="color:#1b5e20; background-color:#e6ffe6; padding:10px 16px; border-radius:6px;"';
        }
    ?>>
        <?php if (!empty($errors)): ?>
            <h3>Please Fix The Following Errors:</h3>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php elseif ($success !== ""): ?>
            <p><?php echo e($success); ?></p>
        <?php endif; ?>
    </div>


    <hr>

    <p>Don't have an account?</p>

    <p>
        <a href="../view/Customer/c_registration.php">Register</a>
    </p>

    <hr>

    <p>Copyright &copy; 2026 Her Choice</p>


    <!-- JavaScript File -->

    <script src="../view/Login/login.js"></script>

</body>

</html>
