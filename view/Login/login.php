
<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$errors  = $_SESSION["form_errors"] ?? [];
$success = $_SESSION["form_success"] ?? "";
$old     = $_SESSION["form_old"] ?? [];

if ($success === "" && !empty($_SESSION["registration_success"])) {
    $success = $_SESSION["registration_success"];
}

unset($_SESSION["form_errors"], $_SESSION["form_success"], $_SESSION["form_old"], $_SESSION["registration_success"]);

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function old($key, $default = "")
{
    global $old;

    if (!array_key_exists($key, $old)) {
        return $default;
    }

    return is_array($old[$key]) ? $old[$key] : (string) $old[$key];
}
function field_error($key)
{
    global $errors;

    if (empty($errors[$key])) {
        return "";
    }

    return '<p class="php-error" style="color:#b3261e; margin:4px 0 0; font-size:13px;">'
        . e($errors[$key]) . '</p>';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <base href="/clothingstore/view/Login/">
    <title>Your Choice - Login</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="/clothingstore/view/shared.css">
</head>

<body>

    <header class="site-header">
        <h1>YOUR CHOICE</h1>
        <p class="tagline">Your Style, Your Fashion!</p>
    </header>

    <hr>

    <table class="navigation" width="100%">
        <tr>
            <td align="center">
                <a href="../Homepage/clothingstore.php">Home</a>
            </td>

            <td align="center">
                <a href="../Homepage/about.php">About Us</a>
            </td>

            <td align="center">
                <a href="../Homepage/contact.php">Contact Us</a>
            </td>
                    <td><a href="../Homepage/cart.php">Cart <span class="cart-count">0</span></a></td>
        </tr>
    </table>

    <h2>Login</h2>

    <form id="loginForm" method="post" action="../../Control/login_control.php" novalidate>

        <table>

            <tr>
                <td>Select User Type:</td>

                <td>
                    <select name="user_type" id="user_type" required>

                        <option value="">Select an option</option>

                        <option value="admin">Admin</option>

                        <option value="customer">Customer</option>

                        <option value="manager">Manager</option>

                        <option value="deliverystaff">Delivery Staff</option>

                    </select>
                <?php echo field_error("user_type"); ?>
                </td>
            </tr>


            <tr>
                <td>Name:</td>

                <td>
                    <input type="text"
                    name="name"
                    id="name"
                    placeholder="Enter your name"
                    required>
                <?php echo field_error("name"); ?>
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
                <?php echo field_error("password"); ?>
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
<?php if ($success !== ""): ?>
            <p style="color:#1b6b43;"><?php echo e($success); ?></p>
        <?php endif; ?>
    </div>


    <hr>

    <p>Don't have an account?</p>

    <p>
        <a href="../Customer/c_registration.php">Register</a>
    </p>

    <hr>

    <p>Copyright &copy; 2026 YOUR CHOICE</p>


    <!-- JavaScript File -->

    <script src="login.js"></script>


    <hr>

    <p class="controller-links">
        PHP Controllers:
        <a href="../../Control/admin_control.php">Admin</a> |
        <a href="../../Control/customer_control.php">Customer</a> |
        <a href="../../Control/manager_control.php">Manager</a> |
        <a href="../../Control/deliverystaff_control.php">Delivery Staff</a> |
        <a href="../../Control/login_control.php">Login</a>
    </p>
</body>

</html>
