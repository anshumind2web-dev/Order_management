<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrderFlow | Sign Up</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #b4bdcf;
            color: #1f2937;
            padding: 30px 20px;
        }

        form {
            background: #ffffff;
            padding: 30px;
            width: 100%;
            max-width: 900px;
            
            margin: 80px auto;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        h4 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
            color: #111827;
        }

        label {
            display: block;
            margin-top: 14px;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 14px;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
        }

        input.invalid,
        select.invalid {
            border-color: red;
        }

        .error {
            color: red;
            font-size: 13px;
            display: block;
            margin-top: 4px;
        }

        .error:empty {
            display: none;
        }

        /* Address fields in one line */
        .address-row {
            display: flex;
            gap: 10px;
            margin-top: 14px;
        }

        .address-row .field {
            flex: 1;
            min-width: 0;
        }

        .address-row .field label {
            margin-top: 0;
        }

        /* Two-column rows for name/phone/email etc. */
        .two-col {
            display: flex;
            gap: 10px;
        }

        .two-col .field {
            flex: 1;
            min-width: 0;
        }

        .two-col .field label {
            margin-top: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            font-family: Arial, sans-serif;
            cursor: pointer;
            margin-top: 20px;
        }

       
        
    </style>
</head>

<body>
<!-- <pre>
<?php// print_r($list); ?>
</pre> -->
    <form action="SignUpForm" method="post" id="myForm" novalidate>

        <h4>SignUp Form</h4>

        <!-- First Name + Last Name in one row -->
        <div class="two-col">
            <div class="field">
                <label for="firstName">First Name</label>
                <input type="text"
                       id="firstName"
                       name="firstName"
                       placeholder="Enter Your First Name"
                       value="<?= esc($data['firstName'] ?? '') ?>">
                <span class="error" id="firstNameError">
                    <?= esc($errors['firstName'] ?? '') ?>
                </span>
            </div>

            <div class="field">
                <label for="lastName">Last Name</label>
                <input type="text"
                       id="lastName"
                       name="lastName"
                       placeholder="Enter Your Last Name"
                       value="<?= esc($data['lastName'] ?? '') ?>">
                <span class="error" id="lastNameError">
                    <?= esc($errors['lastName'] ?? '') ?>
                </span>
            </div>
        </div>

        <!-- Date Of Birth + Email in one row -->
        <div class="two-col">
            <div class="field">
                <label for="dateOfBirth">Date Of Birth</label>
                <input type="date"
                       name="dateOfBirth"
                       id="dateOfBirth"
                       max="<?= date('Y-m-d') ?>"
                       value="<?= esc($data['dateOfBirth'] ?? '') ?>">
                <span class="error" id="dateOfBirthError">
                    <?= esc($errors['dateOfBirth'] ?? '') ?>
                </span>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email"
                       name="email"
                       id="email"
                       placeholder="example@gmail.com"
                       value="<?= esc($data['email'] ?? '') ?>">
                <span class="error" id="emailError">
                    <?= esc($errors['email'] ?? '') ?>
                </span>
            </div>
        </div>

        <!-- Phone Number -->
        <label for="phoneNumber">Phone Number</label>
        <input type="text"
               name="phoneNumber"
               id="phoneNumber"
               pattern="[0-9]{10}"
                maxlength="10"
               placeholder="Enter your 10 digit number"
               value="<?= esc($data['phoneNumber'] ?? '') ?>">
        <span class="error" id="phoneNumberError">
            <?= esc($errors['phoneNumber'] ?? '') ?>
        </span>

        <!-- ================= ADDRESS ROW (all 6 in one line) ================= -->
        <div class="address-row">
            <div class="field">
                <label for="houseNumber">House Number</label>
                <input type="text"
                       name="houseNumber"
                       id="houseNumber"
                       placeholder="House no."
                       value="<?= esc($data['houseNumber'] ?? '') ?>">
                <span class="error" id="houseNumberError">
                    <?= esc($errors['houseNumber'] ?? '') ?>
                </span>
            </div>

            <div class="field">
                <label for="landmark">Landmark</label>
                <input type="text"
                       name="landmark"
                       id="landmark"
                       placeholder="(optional)"
                       value="<?= esc($data['landmark'] ?? '') ?>">
                <span class="error" id="landmarkError">
                    <?= esc($errors['landmark'] ?? '') ?>
                </span>
            </div>

            <div class="field">
                <label for="city">City</label>
                <input type="text"
                       name="city"
                       id="city"
                       placeholder="City"
                       value="<?= esc($data['city'] ?? '') ?>">
                <span class="error" id="cityError">
                    <?= esc($errors['city'] ?? '') ?>
                </span>
            </div>

            <div class="field">
                <label for="State_name">State</label>
                <select name="state" id="state_name">
                <option value="">Select State</option>

                    <?php foreach ($list as $state): ?>
                    <option value="<?= esc($state['state_name']) ?>">
                        <?= esc($state['state_name']) ?>
                    </option>
                    <?php endforeach; ?>

                </select>

            <span class="error" id="stateError">
            <?= esc($errors['state'] ?? '') ?>
            </span>
            </div>

            <div class="field">
                <label for="pincode">Pincode</label>
                <input type="text"
                       name="pincode"
                       id="pincode"
                    pattern="[1-9][0-9]{5}" maxlength="6"
 
                       placeholder="Pincode"
                       value="<?= esc($data['pincode'] ?? '') ?>">
                <span class="error" id="pincodeError">
                    <?= esc($errors['pincode'] ?? '') ?>
                </span>
            </div>
        </div>
        <!-- =================================================================== -->

        <!-- Password + Confirm Password in one row -->
        <div class="two-col">
            <div class="field">
                <label for="password">Password</label>
                <input type="password"
                       name="password"
                       id="password"
                       placeholder="Enter your password">
                <span class="error" id="passwordError">
                    <?= esc($errors['password'] ?? '') ?>
                </span>
            </div>

            <div class="field">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password"
                       name="confirmPassword"
                       id="confirmPassword"
                       placeholder="Enter your password again">
                <span class="error" id="confirmPasswordError">
                    <?= esc($errors['confirmPassword'] ?? '') ?>
                </span>
            </div>
        </div>

        <!-- User Type -->
        <label for="usertype">User Type</label>
        <select name="usertype" id="usertype">
            <option value="2"
                <?= ($data['usertype'] ?? '') == '2' ? 'selected' : '' ?>>
                Admin
            </option>
            <option value="1"
                <?= ($data['usertype'] ?? '') == '1' ? 'selected' : '' ?>>
                I want to sell products
            </option>
        </select>
        <span class="error" id="usertypeError">
            <?= esc($errors['usertype'] ?? '') ?>
        </span>

        <!-- Submit -->
        <button type="submit">Submit</button>

    </form>

    <script src="<?= base_url('assets/js/script.js') ?>"></script>

</body>
</html>