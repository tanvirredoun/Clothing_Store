
// 1. GET HTML ELEMENTS

/*const loginForm = document.getElementById("loginForm");

const messages = document.getElementById("formMessages");

const userTypeInput = document.getElementById("user_type");
const nameInput = document.getElementById("name");
const passwordInput = document.getElementById("password");

const loginBtn = document.getElementById("loginBtn");


// 2. VALIDATION FUNCTION

function validateLoginForm() {

    // Store input values in variables

    let userType = userTypeInput.value;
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


    // DISPLAY ERROR MESSAGE AND STOP SUBMISSION ONLY IF INVALID

    if (errors.length > 0) {

        event.preventDefault();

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


// END OF LOGIN VALIDATION*/
