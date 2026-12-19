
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
    <base href="/clothingstore/view/Manager/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Registration</title>
    <link rel="stylesheet" href="m_registration.css">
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

            <span class="role-tag">MANAGER PANEL</span>

            <h2>Manager Registration</h2>

            <p class="form-description">
                Register your manager account
            </p>

            <!-- CHANGED: Added id and novalidate -->
            <form id="managerForm" action="../../Control/manager_control.php" method="post"
                  enctype="multipart/form-data" novalidate>

                <!-- ADDED: Validation message area -->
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
                        <td><label for="email">Email:</label></td>
                        <td>
                            <input type="email" id="email" name="email"
                            placeholder="Enter your email" value="<?php echo e(old("email")); ?>" required>
                        <?php echo field_error("email"); ?>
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
                        <td><label for="address">Address:</label></td>
                        <td>
                            <textarea id="address" name="address"
                            rows="3" cols="30"
                            placeholder="Enter your address"
                            required><?php echo e(old("address")); ?></textarea>
                        <?php echo field_error("address"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="department">Department:</label></td>
                        <td>
                            <select id="department" name="department" required>
                                <option value="" <?php echo old("department")==="" ? "selected" : ""; ?>>Select Department</option>
                                <option value="Sales and Orders" <?php echo old("department")==="Sales and Orders" ? "selected" : ""; ?>>Sales and Orders</option>
                                <option value="Customer Service" <?php echo old("department")==="Customer Service" ? "selected" : ""; ?>>Customer Service</option>
                                <option value="Delivery Management" <?php echo old("department")==="Delivery Management" ? "selected" : ""; ?>>Delivery Management</option>
                                <option value="Accounts and Finance" <?php echo old("department")==="Accounts and Finance" ? "selected" : ""; ?>>Accounts and Finance</option>
                            </select>
                        <?php echo field_error("department"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="joining_date">Joining Date:</label></td>
                        <td>
                            <input type="date" id="joining_date"
                            name="joining_date" value="<?php echo e(old("joining_date")); ?>" required>
                        <?php echo field_error("joining_date"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="experience">Work Experience:</label>
                        </td>
                        <td>
                            <textarea id="experience" name="experience"
                            rows="3" cols="30"
                            placeholder="Describe your experience"><?php echo e(old("experience")); ?></textarea>
                        <?php echo field_error("experience"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="salary">Salary:</label></td>
                        <td>
                            <!-- CHANGED: Minimum salary set to 10000 -->
                            <input type="number" id="salary" name="salary"
                            placeholder="Enter your desired salary"
                            min="10000" value="<?php echo e(old("salary")); ?>" required>
                        <?php echo field_error("salary"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="picture">Picture:</label></td>
                        <td>
                            <input type="file" id="picture" name="picture"
                            accept="image/*" required>
                        <?php echo field_error("picture"); ?>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>
                            <input type="password" id="password"
                            name="password"
                            placeholder="Enter your password" required>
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

                            <!-- CHANGED: Added registerBtn id -->
                            <button type="submit" class="register-btn"
                            id="registerBtn">
                                Register Manager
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

    <a href="#top" class="fixed-contact">â†‘ Back to Top</a>

    <!-- ADDED: Connect JavaScript file -->
    <script src="manager_validation.js"></script>
</body>
</html>




