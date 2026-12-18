<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$errors  = $_SESSION["form_errors"] ?? [];
$success = $_SESSION["form_success"] ?? "";
$old     = $_SESSION["form_old"] ?? [];
unset($_SESSION["form_errors"], $_SESSION["form_success"], $_SESSION["form_old"]);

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
    <base href="/clothingstore/view/Customer/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration - Your Choice</title>
    <link rel="stylesheet" href="c_registration.css">
    <link rel="stylesheet" href="/clothingstore/view/shared.css">
</head>

<body id="top">

    <header class="site-header">
        <h1>YOUR CHOICE</h1>
        <p class="tagline">Your Style, Your Fashion!</p>
    </header>

    <hr>

    <table class="navigation">
        <tr>
            <td><a href="../Homepage/clothingstore.php">Home</a></td>
            <td><a href="../Homepage/about.php">About Us</a></td>
            <td><a href="../Homepage/contact.php">Contact Us</a></td>
                    <td><a href="../Login/login.php">Login</a></td>
                    <td><a href="../Homepage/cart.php">Cart <span class="cart-count">0</span></a></td>
        </tr>
    </table>

    <main class="main-content">

        <section class="form-card">

            <span class="admin-tag">CUSTOMER</span>

            <h2>Customer Registration</h2>
            <p class="form-description">
                Create your customer account
            </p>

            <form id="customerForm" action="../../Control/customer_control.php" method="post" novalidate>

                <div id="formMessages">
<?php if ($success !== ""): ?>
                        <p style="color:#1b6b43; background:#e6f4ea; padding:8px; border-radius:6px;">
                            <?php echo e($success); ?>
                        </p>
                    <?php endif; ?>
                </div>

                <table class="form-table">

                    <tr>
                        <td><label for="name">Name:</label></td>
                        <td>
                            <input type="text" id="name" name="name"
                            placeholder="Enter your name" required>
                        <?php echo field_error("name"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="phone">Phone Number:</label></td>
                        <td>
                            <input type="tel" id="phone" name="phone"
                            placeholder="Enter your number" required>
                        <?php echo field_error("phone"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="address">Address:</label></td>
                        <td>
                            <textarea id="address" name="address" rows="3"
                            placeholder="Enter your address" required></textarea>
                        <?php echo field_error("address"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="email">Email:</label></td>
                        <td>
                            <input type="email" id="email" name="email"
                            placeholder="Enter your email" required>
                        <?php echo field_error("email"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>
                            <input type="password" id="password" name="password"
                            placeholder="Abcd@123" required>
                        <?php echo field_error("password"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="confirm_password">Confirm Password:</label></td>
                        <td>
                            <input type="password" id="confirm_password" name="confirm_password"
                            placeholder="Rewrite your password" required>
                        <?php echo field_error("confirm_password"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td></td>
                        <td class="button-cell">
                            <button type="reset" class="cancel-btn">Cancel</button>
                            <button type="submit" class="register-btn">Register</button>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" class="login-link">
                            Already have an account?
                            <a href="../Login/login.php">Login</a>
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
        <p>Copyright &copy; 2026 Online Clothing Store</p>
    </footer>

    <a href="../Homepage/clothingstore.php" class="fixed-contact">Back to Home</a>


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
