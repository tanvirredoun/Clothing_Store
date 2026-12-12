<?php
// ---------- Server-side validation ----------
$errors   = [];
$success  = "";
$userType = "";
$name     = "";
$password = "";

define("MIN_PASSWORD_LENGTH", 8); // must match the minimum used in login.js

$allowedTypes = ["admin", "customer", "manager", "deliverystaff"];

// If the page is opened directly (GET), send the user to the login form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../view/Login/login.html");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // isset() - check that inputs exist, trim() - remove surrounding whitespace
    $userType = isset($_POST["user_type"]) ? trim($_POST["user_type"]) : "";
    $name     = isset($_POST["name"])      ? trim($_POST["name"])      : "";
    $password = isset($_POST["password"])  ? $_POST["password"]        : "";

    // 1. User category must be selected (empty + in_array)
    if (empty($userType)) {
        $errors[] = "Please select a user type.";
    } elseif (!in_array($userType, $allowedTypes)) {
        $errors[] = "Invalid user type selected.";
    }

    // 2. Username / email cannot be empty
    if (empty($name)) {
        $errors[] = "Name (username or email) cannot be empty.";
    } else {
        // 3. If it looks like an email (contains @), it must be a valid email format
        if (str_contains($name, "@")) {
            if (!filter_var($name, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Please enter a valid email address.";
            }
        } else {
            // otherwise validate as a username
            if (!preg_match("/^[A-Za-z0-9 ._-]+$/", $name)) {
                $errors[] = "Name may only contain letters, numbers, spaces, dots, underscores and hyphens.";
            }
        }
    }

    // 4. Password cannot be empty
    if (strlen($password) === 0) {
        $errors[] = "Password cannot be empty.";
    }
    // 5. Password must satisfy minimum length
    elseif (strlen($password) < MIN_PASSWORD_LENGTH) {
        $errors[] = "Password must be at least " . MIN_PASSWORD_LENGTH . " characters long.";
    }

    if (empty($errors)) {
        $success = "Validation successful. Logging in as " . htmlspecialchars($userType) . "...";
        // TODO: check credentials against your database / session here
    }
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
                <a href="../view/Homepage/clothingstore.html">Home</a>
            </td>

            <td align="center">
                <a href="../view/Homepage/about.html">About</a>
            </td>

            <td align="center">
                <a href="../view/Homepage/contact.html">Contact Us</a>
            </td>
        </tr>
    </table>

    <hr>

    <h2>Login</h2>

    <form id="loginForm" method="post" action="">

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
                    value="<?php echo htmlspecialchars($name); ?>"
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

    <div id="formMessages">
        <?php
        if (!empty($errors)) {
            foreach ($errors as $error) {
                echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>";
            }
        }
        if ($success !== "") {
            echo "<p style='color:green;'>" . $success . "</p>";
        }
        ?>
    </div>


    <hr>

    <p>Don't have an account?</p>

    <p>
        <a href="../view/Customer/c_registration.html">Register</a>
    </p>

    <hr>

    <p>Copyright &copy; 2026 Her Choice</p>


    <!-- JavaScript File -->

    <script src="../view/Login/login.js"></script>

</body>

</html>
