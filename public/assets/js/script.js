
let form = document.getElementById("myForm");

console.log("connected");

if (form) {

    form.addEventListener("submit", function(event) {

        let isValid = true;

        // Common fields (Signup + Login)
        let email = document.getElementById("email").value.trim();
        let password = document.getElementById("password").value;
        let emailError = document.getElementById("emailError");
        let passwordError = document.getElementById("passwordError");

        // Clear common errors
        emailError.textContent = "";
        passwordError.textContent = "";

        // Email Validation (Common)
        let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (email === "") {
            emailError.textContent = "Email is required";
            isValid = false;
        }
        else if (!emailRegex.test(email)) {
            emailError.textContent = "Enter a valid email address";
            isValid = false;
        }

        // Password Validation (Common)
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
            let houseNUmber=document.getElementById(houseNUmber).value.trim();
            let city=document.getElementById(city).value.trim();
            let state=document.getElementById(state).value.trim();
            let country=document.getElementById(country).value.trim();
            let pincode=document.getElementById(pincode).value.trim();
            let usertype = document.getElementById("usertype").value;
            let firstNameError = document.getElementById("firstNameError");
            let lastNameError = document.getElementById("lastNameError");
            let dateOfBirthError = document.getElementById("dateOfBirthError");
            let phoneNumberError = document.getElementById("phoneNumberError");
            let usertypeError = document.getElementById("usertypeError");
            let houseNumberError=document.getElementById("houseNumberError");
            let cityError=document.getElementById("cityError");
            let stateError=document.getElementById("stateError");
            let countryError=document.getElementById("countryError");
            let pincodeError=document.getElementById("pincodeError");


            // Clear signup errors
            firstNameError.textContent = "";
            lastNameError.textContent = "";
            dateOfBirthError.textContent = "";
            phoneNumberError.textContent = "";
            usertypeError.textContent = "";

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
            //HouseNumber
            if(houseNUmber===""){
                houseNumberError.textContent="House Number is required";
                isValid=false;
            }

            //city
            if(city===""){
                cityError.textContent="City is required";
            }   
            //state
            if(state===""){
                stateError.textContent="State is required";
            }
            //country
            if(country===""){
                countryError.textContent="Country is required";
            }

            //pincode
            if(pincode===""){
                pincodeError.textContent="Pincode is required";
            }
            // Signup-only password length
            if (password !== "" && password.length < 8) {
                passwordError.textContent = "Password must contain at least 8 characters";
                isValid = false;
            }

            // User Type
            if (usertype !== "1" && usertype !== "2") {
                usertypeError.textContent = "Please select a valid user type";
                isValid = false;
            }
        }

        // Stop form submission
        if (!isValid) {
            event.preventDefault();
            console.log("Validation failed");
        }

    });

}
