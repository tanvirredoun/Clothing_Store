// 1. GET HTML ELEMENTS

/*const adminForm = document.getElementById("adminForm");

const messages = document.getElementById("formMessages");

const nameInput = document.getElementById("name");
const dobInput = document.getElementById("dob");
const phoneInput = document.getElementById("phone");
const nidInput = document.getElementById("nid");

const experienceInput = document.getElementById("experience");

const passwordInput = document.getElementById("password");
const confirmPasswordInput = document.getElementById("confirm_password");

const pictureInput = document.getElementById("picture");

const registerBtn = document.getElementById("registerBtn");


// 2. VALIDATION FUNCTION

function validateAdminForm() {

    // Store input values in variables

    let name = nameInput.value.trim();
    let dob = dobInput.value;
    let phone = phoneInput.value.trim();
    let nid = nidInput.value.trim();

    let experience = experienceInput.value.trim();

    let password = passwordInput.value;
    let confirmPassword = confirmPasswordInput.value;

    let picture = pictureInput.files[0];

    let errors = [];


    // VALIDATION 1: NAME

    let namePattern = /^[A-Za-z ]+$/;

    if (name === "") {

        errors.push("Name cannot be empty.");

    }

    else if (name.length < 3 || !namePattern.test(name)) {

        errors.push("Name must contain at least 3 characters and only letters.");

    }


    // VALIDATION 2: DATE OF BIRTH
    // ADMIN MUST BE 21 YEARS OLD...

    if (dob === "") {

        errors.push("Please enter your date of birth.");

    }

    else {

        let birthDate = new Date(dob);
        let today = new Date();

        let age = today.getFullYear() - birthDate.getFullYear();

        let month = today.getMonth() - birthDate.getMonth();

        if (
            month < 0 ||
            (month === 0 && today.getDate() < birthDate.getDate())
        ) {

            age--;

        }

        if (birthDate > today) {

            errors.push("Date of birth cannot be in the future.");

        }

        else if (age < 21) {

            errors.push("Admin must be at least 21 years old.");

        }

    }


    // VALIDATION 3: PHONE NUMBER
    // BANGLADESHI PHONE NUMBER FORMAT

    let phonePattern = /^01[3-9]\d{8}$/;

    if (phone === "") {

        errors.push("Phone number cannot be empty.");

    }

    else if (!phonePattern.test(phone)) {

        errors.push("Enter a valid 11-digit Bangladeshi phone number.");

    }


    // VALIDATION 4: NID NUMBER

    let nidPattern = /^(10|13|17)$/;

    if (nid === "") {

        errors.push("NID number cannot be empty.");

    }

    else if (!/^\d+$/.test(nid)) {

        errors.push("NID must contain numbers only.");

    }

    else if (![10].includes(nid.length)) {

        errors.push("NID must contain 10 digits.");

    }


    // GENDER VALIDATION

    let gender = document.querySelector(
        'input[name="gender"]:checked'
    );

    if (!gender) {

        errors.push("Please select your gender.");

    }


    // VALIDATION 5: WORK EXPERIENCE
    // MINIMUM 30 CHARACTERS

    if (experience.length < 30) {

        errors.push("Work experience must contain at least 30 characters.");

    }


    // SKILLS VALIDATION
    // MINIMUM 2 SKILLS

    let selectedSkills = document.querySelectorAll(
        'input[name="skills[]"]:checked'
    );

    if (selectedSkills.length < 2) {

        errors.push("Please select at least 2 skills.");

    }


    // PICTURE VALIDATION

    if (!picture) {

        errors.push("Please upload your profile picture.");

    }

    else {

        if (!picture.type.startsWith("image/")) {

            errors.push("Only image files are allowed.");

        }

        if (picture.size > 2 * 1024 * 1024) {

            errors.push("Picture size must not exceed 2MB.");

        }

    }


    // PASSWORD VALIDATION

    let passwordPattern =
        /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

    if (password === "") {

        errors.push("Password cannot be empty.");

    }

    else if (!passwordPattern.test(password)) {

        errors.push(
            "Password must contain 8 characters, uppercase, lowercase, number and special character."
        );

    }


    // CONFIRM PASSWORD VALIDATION

    if (confirmPassword === "") {

        errors.push("Please confirm your password.");

    }

    else if (password !== confirmPassword) {

        errors.push("Passwords do not match.");

    }


    // Return all errors

    return errors;

}

// 3. FORM SUBMIT EVENT

adminForm.addEventListener("submit", function(event) {

    // Call validation function

    let errors = validateAdminForm();


    // STOP SUBMISSION AND DISPLAY ERRORS ONLY IF INVALID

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
    // ../../Control/admin_control.php for server-side validation.

});


// 4. CLICK EVENT

registerBtn.addEventListener("click", function() {

    messages.innerHTML = "";

});


// 5. CHANGE EVENT

adminForm.addEventListener("change", function() {

    messages.innerHTML = "";

});


// 6. RESET EVENT

adminForm.addEventListener("reset", function() {

    messages.innerHTML = "";

});*/


// END OF ADMIN VALIDATION
