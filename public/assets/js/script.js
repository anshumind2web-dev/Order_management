
let form = document.getElementById("myForm");

console.log("connected");

if (form) {

    form.addEventListener("submit", function (event) {

        let isValid = true;

        // Common fields (Signup + Login)
        let email = document.getElementById("email").value.trim();
        let password = document.getElementById("password").value;

        let emailError = document.getElementById("emailError");
        let passwordError = document.getElementById("passwordError");

        // Clear common errors
        emailError.textContent = "";
        passwordError.textContent = "";

        // Email validation
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email === "") {
            emailError.textContent = "Email is required";
            isValid = false;
        }
        else if (!emailRegex.test(email)) {
            emailError.textContent = "Enter a valid email address";
            isValid = false;
        }

        // Password validation
        if (password === "") {
            passwordError.textContent = "Password is required";
            isValid = false;
        }

        // Check whether this is the Signup page
        let firstNameField = document.getElementById("firstName");

        if (firstNameField) {

            // Signup-only fields
            let firstName = firstNameField.value.trim();
            let lastName = document.getElementById("lastName").value.trim();
            let dateOfBirth = document.getElementById("dateOfBirth").value;
            let phoneNumber = document.getElementById("phoneNumber").value.trim();
            let houseNumber = document.getElementById("houseNumber").value.trim();
            let city = document.getElementById("city").value.trim();
            let state = document.getElementById("state_name").value.trim();
            let pincode = document.getElementById("pincode").value.trim();
            let usertype = document.getElementById("usertype").value;

            // Error elements
            let firstNameError = document.getElementById("firstNameError");
            let lastNameError = document.getElementById("lastNameError");
            let dateOfBirthError = document.getElementById("dateOfBirthError");
            let phoneNumberError = document.getElementById("phoneNumberError");
            let houseNumberError = document.getElementById("houseNumberError");
            let cityError = document.getElementById("cityError");
            let stateError = document.getElementById("stateError");
            let pincodeError = document.getElementById("pincodeError");
            let usertypeError = document.getElementById("usertypeError");

            // Clear signup errors
            firstNameError.textContent = "";
            lastNameError.textContent = "";
            dateOfBirthError.textContent = "";
            phoneNumberError.textContent = "";
            houseNumberError.textContent = "";
            cityError.textContent = "";
            stateError.textContent = "";
            pincodeError.textContent = "";
            usertypeError.textContent = "";

            // Name validation
            let nameRegex = /^[A-Za-z ]+$/;

            // First Name
            if (firstName === "") {
                firstNameError.textContent = "First name is required";
                isValid = false;
            }
            else if (!nameRegex.test(firstName)) {
                firstNameError.textContent = "Please enter alphabets only";
                isValid = false;
            }
            else if (firstName.length < 2) {
                firstNameError.textContent = "Minimum 2 characters required";
                isValid = false;
            }

            // Last Name
            if (lastName === "") {
                lastNameError.textContent = "Last name is required";
                isValid = false;
            }
            else if (!nameRegex.test(lastName)) {
                lastNameError.textContent = "Please enter alphabets only";
                isValid = false;
            }
            else if (lastName.length < 2) {
                lastNameError.textContent = "Minimum 2 characters required";
                isValid = false;
            }

            // Date of Birth
            let currDate = new Date();
            currDate.setHours(0, 0, 0, 0);

            let enteredDate = new Date(dateOfBirth);

            if (dateOfBirth === "") {
                dateOfBirthError.textContent = "Date of birth is required";
                isValid = false;
            }
            else if (enteredDate > currDate) {
                dateOfBirthError.textContent = "Please enter a past date";
                isValid = false;
            }

            // Phone Number
            let phoneRegex = /^[0-9]{10}$/;

            if (phoneNumber === "") {
                phoneNumberError.textContent = "Phone number is required";
                isValid = false;
            }
            else if (!phoneRegex.test(phoneNumber)) {
                phoneNumberError.textContent = "Enter exactly 10 digits only";
                isValid = false;
            }

            // House Number
            if (houseNumber === "") {
                houseNumberError.textContent = "House Number is required";
                isValid = false;
            }

            // City
            if (city === "") {
                cityError.textContent = "City is required";
                isValid = false;
            }

            // State
            if (state === "") {
                stateError.textContent = "State is required";
                isValid = false;
            }

            // Pincode
            let pincodeRegex = /^[0-9]{6}$/;

            if (pincode === "") {
                pincodeError.textContent = "Pincode is required";
                isValid = false;
            }
            else if (!pincodeRegex.test(pincode)) {
                pincodeError.textContent = "Enter a valid 6-digit pincode";
                isValid = false;
            }

            // Signup-only password length
            if (password !== "" && password.length < 8) {
                passwordError.textContent =
                    "Password must contain at least 8 characters";
                isValid = false;
            }

            // User Type
            if (usertype !== "1" && usertype !== "2") {
                usertypeError.textContent = "Please select a valid user type";
                isValid = false;
            }

            // Confirm Password
            let confirmPassword =
                document.getElementById("confirmPassword").value;

            let confirmPasswordError =
                document.getElementById("confirmPasswordError");

            confirmPasswordError.textContent = "";

            if (confirmPassword === "") {
                confirmPasswordError.textContent =
                    "Confirm password is required";
                isValid = false;
            }
            else if (password !== confirmPassword) {
                confirmPasswordError.textContent =
                    "Passwords do not match";
                isValid = false;
            }
        }

        // Prevent submission if validation fails
        if (!isValid) {
            event.preventDefault();
        }

    });


    // Confirm Password Live Validation
    let confirmPasswordField =
        document.getElementById("confirmPassword");

    let passwordField =
        document.getElementById("password");
    
    if (confirmPasswordField && passwordField) {

        function checkConfirmPassword() {

            let password = passwordField.value;
            let confirmPassword = confirmPasswordField.value;

            let confirmPasswordError =
                document.getElementById("confirmPasswordError");

            if (confirmPassword === "") {
                confirmPasswordError.textContent =
                    "Confirm password is required";
            }
            else if (password !== confirmPassword) {
                confirmPasswordError.textContent =
                    "Passwords do not match";
            }
            else {
                confirmPasswordError.textContent = "";
            }
        }

        passwordField.addEventListener("keyup", checkConfirmPassword);

        confirmPasswordField.addEventListener("keyup", checkConfirmPassword);
    }

}

// Open Modal

function openModal(modalId) {

    let modal = document.getElementById(modalId);

    if (modal) {
        modal.style.display = "flex";
    }

}


// Close Modal

function closeModal(modalId) {

    let modal = document.getElementById(modalId);

    if (modal) {
        modal.style.display = "none";
    }

}
