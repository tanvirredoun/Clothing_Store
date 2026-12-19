
// 1. GET HTML ELEMENTS

const loginForm = document.getElementById("loginForm");

const messages = document.getElementById("formMessages");

const userTypeInput = document.getElementById("type_admin"); // radio group exists
const nameInput = document.getElementById("name");
const passwordInput = document.getElementById("password");

const loginBtn = document.getElementById("loginBtn");


// 2. VALIDATION FUNCTION

function validateLoginForm() {

    // Store input values in variables

    const selectedType = document.querySelector("input[name=\"user_type\"]:checked"); let userType = selectedType ? selectedType.value : "";
    let name = nameInput.value.trim();
    let password = passwordInput.value;

    let errors = [];


    // VALIDATION 1: USER TYPE

    if (userType === "") {

        errors.push("Please select a user type.");

    }


    // VALIDATION 2: NAME / EMAIL

    if (name === "") {

        errors.push("Username/Email cannot be empty.");

    }

    else if (name.includes("@") &&
             !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(name)) {

        errors.push("Please enter a valid email address.");

    }


    // VALIDATION 3: PASSWORD

    if (password === "") {

        errors.push("Password cannot be empty.");

    }

    else if (password.length < 8) {

        errors.push("Password must contain at least 8 characters.");

    }


    // Return all errors

    return errors;

}


// 3. FORM SUBMIT EVENT

loginForm.addEventListener("submit", function(event) {

    // Call validation function

    let errors = validateLoginForm();


    // SHOW JS LIST, THEN ALLOW SUBMISSION SO PHP INLINE ERRORS CAN DISPLAY

    if (errors.length > 0) {
        messages.innerHTML =
            "<h3>Please Fix The Following Errors:</h3>" +
            "<ul>" +

            errors.map(function(error) {

                return "<li>" + error + "</li>";

            }).join("") +

            "</ul>";

        messages.style.color = "red";

        messages.style.backgroundColor = "#ffe6e6";

        messages.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });

    }

    // If there are no errors the form is submitted to
    // ../../Control/login_Control.php for server-side validation.

});


// 4. CLICK EVENT

loginBtn.addEventListener("click", function() {

    messages.innerHTML = "";

});


// 5. CHANGE EVENT

loginForm.addEventListener("change", function() {

    messages.innerHTML = "";

});


// 6. RESET EVENT

loginForm.addEventListener("reset", function() {

    messages.innerHTML = "";

});


// END OF LOGIN VALIDATION

// Register button: go to selected role registration page
const registerBtn = document.getElementById("registerBtn");
if (registerBtn) {
    registerBtn.addEventListener("click", function () {
        const selected = document.querySelector('input[name="user_type"]:checked');
        const routes = {
            admin: "../Admin/a_registration.php",
            customer: "../Customer/c_registration.php",
            manager: "../Manager/m_registration.php",
            deliverystaff: "../DeliveryStaff/ds_registration.php"
        };

        if (!selected || !routes[selected.value]) {
            messages.innerHTML = "<p style='color:#b3261e;'>Please select a user type first, then click Register.</p>";
            messages.style.backgroundColor = "";
            return;
        }

        window.location.href = routes[selected.value];
    });
}

