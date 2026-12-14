// 1. GET HTML ELEMENTS

<<<<<<< HEAD
/*const loginForm = document.getElementById("loginForm");

=======
const loginForm = document.getElementById("loginForm");
>>>>>>> origin/master
const messages = document.getElementById("formMessages");

const userTypeInput = document.getElementById("user_type");
const nameInput = document.getElementById("name");
const passwordInput = document.getElementById("password");

const loginBtn = document.getElementById("loginBtn");

const MIN_PASSWORD_LENGTH = 6; // must match MIN_PASSWORD_LENGTH in Control/login_control.php
const ALLOWED_USER_TYPES = ["admin", "customer", "manager", "deliverystaff"];
const EMAIL_PATTERN = /^[^\s@]+@(?:[A-Za-z0-9-]+\.)+[A-Za-z]{2,}$/;
const USERNAME_PATTERN = /^[A-Za-z0-9 ._-]+$/;


// 2. MESSAGE HELPERS

/** Clear displayed validation messages and reset error box styling. */
function clearMessages() {
    if (!messages) {
        return;
    }

    messages.innerHTML = "";
    messages.style.color = "";
    messages.style.backgroundColor = "";
    messages.style.padding = "";
    messages.style.borderRadius = "";
}

/** Render validation error messages inside #formMessages safely. */
function renderErrors(errors) {
    if (!messages) {
        return;
    }

    const heading = document.createElement("h3");
    heading.textContent = "Please Fix The Following Errors:";

    const list = document.createElement("ul");
    for (const error of errors) {
        const item = document.createElement("li");
        item.textContent = error;
        list.appendChild(item);
    }

    messages.innerHTML = "";
    messages.appendChild(heading);
    messages.appendChild(list);

    messages.style.color = "red";
    messages.style.backgroundColor = "#ffe6e6";
    messages.style.padding = "10px 16px";
    messages.style.borderRadius = "6px";

    if (typeof messages.scrollIntoView === "function") {
        messages.scrollIntoView({
            behavior: "smooth",
            block: "center"
        });
    }
}


// 3. VALIDATION FUNCTION

/** Validate login form inputs and return an array of error messages. */
function validateLoginForm() {
    const userType = userTypeInput ? userTypeInput.value.trim() : "";
    const name = nameInput ? nameInput.value.trim() : "";
    const password = passwordInput ? passwordInput.value : "";

    const errors = [];

    // VALIDATION 1: USER CATEGORY
    if (userType === "") {
        errors.push("Please select a user type.");
    } else if (!ALLOWED_USER_TYPES.includes(userType)) {
        errors.push("Invalid user type selected.");
    }

    // VALIDATION 2: USERNAME / EMAIL
    if (name === "") {
        errors.push("Username/Email cannot be empty.");
    } else if (name.includes("@")) {
        if (!EMAIL_PATTERN.test(name)) {
            errors.push("Please enter a valid email address.");
        }
    } else if (!USERNAME_PATTERN.test(name)) {
        errors.push("Name may only contain letters, numbers, spaces, dots, underscores and hyphens.");
    }

    // VALIDATION 3: PASSWORD
    if (password === "") {
        errors.push("Password cannot be empty.");
    } else if (password.length < MIN_PASSWORD_LENGTH) {
        errors.push("Password must contain at least " + MIN_PASSWORD_LENGTH + " characters.");
    }

    return errors;
}


// 4. EVENT LISTENERS

if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
        clearMessages();

        const errors = validateLoginForm();

        // Stop submission and display errors only if invalid;
        // otherwise submit to ../../Control/login_control.php.
        if (errors.length > 0) {
            event.preventDefault();
            renderErrors(errors);
        }
    });

    loginForm.addEventListener("input", clearMessages);
    loginForm.addEventListener("change", clearMessages);
    loginForm.addEventListener("reset", clearMessages);
}

if (loginBtn) {
    loginBtn.addEventListener("click", clearMessages);
}

// END OF LOGIN VALIDATION*/
