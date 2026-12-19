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
    <base href="/clothingstore/view/DeliveryStaff/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Staff Registration</title>
    <link rel="stylesheet" href="ds_registration.css">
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

            <span class="delivery-tag">DELIVERY STAFF PANEL</span>

            <h2>Delivery Staff Registration</h2>
            <p class="form-description">
                Register your delivery staff account
            </p>

            <form id="deliveryForm" action="../../Control/deliverystaff_control.php"
                  method="post" novalidate>

                <!-- ADDED: Validation messages will appear here -->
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
                            placeholder="Enter your name" value="<?php echo e(old("name")); ?>" required>
                        <?php echo field_error("name"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="phone">Phone Number:</label></td>
                        <td>
                            <input type="tel" id="phone" name="phone"
                            placeholder="Enter your number" value="<?php echo e(old("phone")); ?>" required>
                        <?php echo field_error("phone"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="dob">Date of Birth:</label></td>
                        <td>
                            <input type="date" id="dob" name="dob" value="<?php echo e(old("dob")); ?>" required>
                        <?php echo field_error("dob"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Gender:</td>
                        <td>
                            <input type="radio" id="male" name="gender"
                            value="Male" <?php echo old("gender")==="Male" ? "checked" : ""; ?> required>
                            <label for="male">Male</label>

                            <input type="radio" id="female" name="gender"
                            value="Female" <?php echo old("gender")==="Female" ? "checked" : ""; ?>>
                            <label for="female">Female</label>

                            <input type="radio" id="other" name="gender"
                            value="Other" <?php echo old("gender")==="Other" ? "checked" : ""; ?>>
                            <label for="other">Other</label>
                        <?php echo field_error("gender"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="nid">NID Number:</label></td>
                        <td>
                            <input type="text" id="nid" name="nid"
                            inputmode="numeric"
                            placeholder="Enter your NID number" value="<?php echo e(old("nid")); ?>" required>
                        <?php echo field_error("nid"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="vehicle">Vehicle Type:</label></td>
                        <td>
                            <select id="vehicle" name="vehicle" required>
                                <option value="" <?php echo old("vehicle")==="" ? "selected" : ""; ?>>Select Vehicle</option>
                                <option value="Bicycle">Bicycle</option>
                                <option value="Motorcycle">Motorcycle</option>
                                <option value="Electric Bike">Electric Bike</option>
                                <option value="Other" <?php echo old("gender")==="Other" ? "checked" : ""; ?>>Other</option>
                            </select>
                        <?php echo field_error("vehicle"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="area">Assigned Area:</label></td>
                        <td>
                            <select id="area" name="area" required>
                                <option value="">Select Area</option>
                                <option value="Dhaka">Dhaka</option>
                                <option value="Dinajpur">Dinajpur</option>
                                <option value="Brahmanbaria">Brahmanbaria</option>
                                <option value="Gazipur">Gazipur</option>
                                <option value="Chattogram">Chattogram</option>
                                <option value="Sylhet">Sylhet</option>
                                <option value="Rajshahi">Rajshahi</option>
                                <option value="Comilla">Comilla</option>
                                <option value="Other" <?php echo old("gender")==="Other" ? "checked" : ""; ?>>Other</option>
                            </select>
                        <?php echo field_error("area"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Availability:</td>
                        <td>
                            <input type="radio" id="fulltime" name="availability"
                            value="Full-time" required>
                            <label for="fulltime">Full-time</label>

                            <input type="radio" id="parttime" name="availability"
                            value="Part-time">
                            <label for="parttime">Part-time</label>
                        <?php echo field_error("availability"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>
                            <input type="password" id="password"
                            name="password" placeholder="Abcd@123" required>
                        <?php echo field_error("password"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="confirm_password">
                                Confirm Password:
                            </label>
                        </td>
                        <td>
                            <input type="password" id="confirm_password"
                            name="confirm_password"
                            placeholder="Rewrite your password" required>
                        <?php echo field_error("confirm_password"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" class="button-cell">

                            <button type="reset" class="cancel-btn">
                                Cancel
                            </button>

                            <button type="submit" class="register-btn"
                            id="registerBtn">
                                Register Delivery Staff
                            </button>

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

        <p>Copyright &copy; 2026 YOUR CHOICE</p>

    </footer>

    <a href="#top" class="fixed-contact">&uarr; Back to Top</a>

    <!-- ADDED: Connect JavaScript file -->
    <script src="deliverystaff_validation.js"></script>
</body>
</html>



