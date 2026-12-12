
// 1. GET HTML ELEMENTS

const managerForm = document.getElementById("managerForm");
const messages = document.getElementById("formMessages");
const nameInput = document.getElementById("name");
const phoneInput = document.getElementById("phone");
const emailInput = document.getElementById("email");
const dobInput = document.getElementById("dob");
const nidInput = document.getElementById("nid");
const addressInput = document.getElementById("address");
const departmentInput = document.getElementById("department");
const joiningDateInput = document.getElementById("joining_date");
const experienceInput = document.getElementById("experience");
const salaryInput = document.getElementById("salary");
const pictureInput = document.getElementById("picture");
const passwordInput = document.getElementById("password");
const confirmPasswordInput = document.getElementById("confirm_password");
const registerBtn = document.getElementById("registerBtn");


// 2. VALIDATION FUNCTION

function validateManagerForm() {

    let name = nameInput.value.trim();
    let phone = phoneInput.value.trim();
    let email = emailInput.value.trim();
    let dob = dobInput.value;
    let nid = nidInput.value.trim();
    let address = addressInput.value.trim();
    let department = departmentInput.value;
    let joiningDate = joiningDateInput.value;
    let experience = experienceInput.value.trim();
    let salary = salaryInput.value;
    let picture = pictureInput.files[0];
    let password = passwordInput.value;
    let confirmPassword = confirmPasswordInput.value;

    let errors = [];


    // NAME VALIDATION
    let namePattern = /^[A-Za-z ]+$/;

    if (name === "") {
        errors.push("Name cannot be empty.");
    }
    else if (name.length < 3 || !namePattern.test(name)) {
        errors.push("Name must contain at least 3 characters and only letters.");
    }


    // PHONE VALIDATION
    let phonePattern = /^01[3-9]\d{8}$/;

    if (phone === "") {
        errors.push("Phone number cannot be empty.");
    }
    else if (!phonePattern.test(phone)) {
        errors.push("Enter a valid 11-digit Bangladeshi phone number.");
    }


    // EMAIL VALIDATION
    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

    if (email === "") {
        errors.push("Email cannot be empty.");
    }
    else if (!emailPattern.test(email)) {
        errors.push("Please enter a valid email address.");
    }



    // GENDER VALIDATION
    let gender = document.querySelector('input[name="gender"]:checked');

    if (!gender) {
        errors.push("Please select your gender.");
    }


    // NID VALIDATION
    if (nid === "") {
        errors.push("NID number cannot be empty.");
    }
    else if (!/^\d+$/.test(nid)) {
        errors.push("NID must contain numbers only.");
    }
    else if (![15].includes(nid.length)) {
        errors.push("NID must contain 15 digits.");
    }


    // ADDRESS VALIDATION
    if (address === "") {
        errors.push("Address cannot be empty.");
    }
    else if (address.length < 5) {
        errors.push("Address must contain at least 5 characters.");
    }


    // DEPARTMENT VALIDATION
    if (department === "") {
        errors.push("Please select a department.");
    }


    // JOINING DATE VALIDATION
    if (joiningDate === "") {
        errors.push("Please select your joining date.");
    }
    else if (dob !== "" && joiningDate <= dob) {
        errors.push("Joining date must be after your date of birth.");
    }


    // EXPERIENCE VALIDATION
    if (experience.length < 20) {
        errors.push("Work experience must contain at least 20 characters.");
    }


    // SALARY VALIDATION
    if (salary === "") {
        errors.push("Please enter your desired salary.");
    }
    else if (!Number.isFinite(Number(salary)) || Number(salary) <= 0) {
        errors.push("Salary must be greater than zero.");
    }
    else if (Number(salary) < 10000) {
        errors.push("Manager salary must be at least 10,000 BDT.");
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


    return errors;
}


// 3. SUBMIT EVENT

managerForm.addEventListener("submit", function(event) {

    let errors = validateManagerForm();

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
    // ../../Control/manager_control.php for server-side validation.

});


// 4. CLICK EVENT

registerBtn.addEventListener("click", function() {
    messages.innerHTML = "";
});


// 5. CHANGE EVENT

managerForm.addEventListener("change", function() {
    messages.innerHTML = "";
});


// 6. RESET EVENT

managerForm.addEventListener("reset", function() {
    messages.innerHTML = "";
});
