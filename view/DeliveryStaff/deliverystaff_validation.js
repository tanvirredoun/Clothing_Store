// 1. GET HTML ELEMENTS

const deliveryForm = document.getElementById("deliveryForm");

const messages = document.getElementById("formMessages");

const nameInput = document.getElementById("name");
const dobInput = document.getElementById("dob");
const phoneInput = document.getElementById("phone");
const nidInput = document.getElementById("nid");

const vehicleInput = document.getElementById("vehicle");
const areaInput = document.getElementById("area");

const passwordInput = document.getElementById("password");
const confirmPasswordInput = document.getElementById("confirm_password");

const registerBtn = document.getElementById("registerBtn");

const allowedVehicles = ["Bicycle", "Motorcycle", "Electric Bike", "Other"];

const allowedAreas = [
    "Dhaka", "Dinajpur", "Brahmanbaria", "Gazipur",
    "Chattogram", "Sylhet", "Rajshahi", "Comilla", "Other"
];


// 2. VALIDATION FUNCTION

function validateDeliveryForm() {

    // Store input values in variables

    let name = nameInput.value.trim();
    let dob = dobInput.value;
    let phone = phoneInput.value.trim();
    let nid = nidInput.value.trim();

    let vehicle = vehicleInput.value;
    let area = areaInput.value;

    let password = passwordInput.value;
    let confirmPassword = confirmPasswordInput.value;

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
    // DELIVERY STAFF MUST BE AT LEAST 18 YEARS OLD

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

        else if (age < 18) {

            errors.push("Delivery staff must be at least 18 years old.");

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


    // GENDER VALIDATION

    let gender = document.querySelector(
        'input[name="gender"]:checked'
    );

    if (!gender) {

        errors.push("Please select your gender.");

    }


    // VALIDATION 4: NID NUMBER
    // 10, 13 OR 17 DIGITS

    if (nid === "") {

        errors.push("NID number cannot be empty.");

    }

    else if (!/^\d+$/.test(nid)) {

        errors.push("NID must contain numbers only.");

    }

    else if (![10, 13, 17].includes(nid.length)) {

        errors.push("NID must contain 10, 13 or 17 digits.");

    }


    // VALIDATION 5: VEHICLE TYPE

    if (vehicle === "") {

        errors.push("Please select a vehicle type.");

    }

    else if (!allowedVehicles.includes(vehicle)) {

        errors.push("Invalid vehicle type selected.");

    }


    // VALIDATION 6: ASSIGNED AREA

    if (area === "") {

        errors.push("Please select your assigned area.");

    }

    else if (!allowedAreas.includes(area)) {

        errors.push("Invalid area selected.");

    }


    // VALIDATION 7: AVAILABILITY

    let availability = document.querySelector(
        'input[name="availability"]:checked'
    );

    if (!availability) {

        errors.push("Please select your availability.");

    }


    // PASSWORD VALIDATION

    let passwordPattern =
        /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

    if (password === "") {

        errors.push("Password cannot be empty.");

    }

    else if (!passwordPattern.test(password)) {

        errors.push(
            "Password must contain at least 8 characters, uppercase, lowercase, number and special character."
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

deliveryForm.addEventListener("submit", function(event) {

    // Call validation function

    let errors = validateDeliveryForm();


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
    // ../../Control/deliverystaff_control.php for server-side validation.

});


// 4. CLICK EVENT

registerBtn.addEventListener("click", function() {

    messages.innerHTML = "";

});


// 5. CHANGE EVENT

deliveryForm.addEventListener("change", function() {

    messages.innerHTML = "";

});


// 6. RESET EVENT

deliveryForm.addEventListener("reset", function() {

    messages.innerHTML = "";

});


// END OF DELIVERY STAFF VALIDATION
