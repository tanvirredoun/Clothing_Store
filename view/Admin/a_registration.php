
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
    <base href="/clothingstore/view/Admin/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="a_registration.css">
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

            <span class="admin-tag">ADMIN PANEL</span>

            <h2>Admin Registration</h2>
            <p class="form-description">
                Create your administrator account
            </p>

            <!-- CHANGED: Added id and novalidate -->
            <form id="adminForm" action="../../Control/admin_control.php" method="post"
                  enctype="multipart/form-data" novalidate>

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
                        <td><label for="dob">Date of Birth:</label></td>
                        <td>
                            <input type="date" id="dob" name="dob" value="<?php echo e(old("dob")); ?>" required>
                        <?php echo field_error("dob"); ?>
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
                        <td><label for="nid">NID Number:</label></td>
                        <td>
                            <!-- CHANGED: number to text -->
                            <input type="text" id="nid" name="nid"
                            inputmode="numeric"
                            placeholder="Enter your NID number" value="<?php echo e(old("nid")); ?>" required>
                        <?php echo field_error("nid"); ?>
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
                        <td>Skills:</td>
                        <td>
                            <input type="checkbox" id="management"
                            name="skills[]" value="Management" <?php echo (is_array(old("skills",[])) && in_array("Management", old("skills",[]), true)) ? "checked" : ""; ?>>
                            <label for="management">Management</label>
                            <br>

                            <input type="checkbox" id="computer"
                            name="skills[]" value="Computer" <?php echo (is_array(old("skills",[])) && in_array("Computer", old("skills",[]), true)) ? "checked" : ""; ?>>
                            <label for="computer">Computer</label>
                            <br>

                            <input type="checkbox" id="communication"
                            name="skills[]" value="Communication" <?php echo (is_array(old("skills",[])) && in_array("Communication", old("skills",[]), true)) ? "checked" : ""; ?>>
                            <label for="communication">Communication</label>
                            <br>

                            <input type="checkbox" id="accounting"
                            name="skills[]" value="Accounting" <?php echo (is_array(old("skills",[])) && in_array("Accounting", old("skills",[]), true)) ? "checked" : ""; ?>>
                            <label for="accounting">Accounting</label>
                        <?php echo field_error("skills"); ?>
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

                            <!-- CHANGED: Added id -->
                            <button type="submit" class="register-btn"
                            id="registerBtn">
                                Register Admin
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
    <script src="admin_validation.js"></script>
</body>
</html>



