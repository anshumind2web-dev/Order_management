
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp Form</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            color: black;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        form {
            background-color: white;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            border: 1px solid black;
            border-radius: 8px;
        }

        h4 {
            text-align: center;
            font-size: 22px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid black;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid black;
            border-radius: 4px;
            background-color: white;
            color: black;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: 2px solid black;
            outline-offset: 2px;
        }

        .error {
            color: red;
            font-size: 13px;
            display: block;
            margin-top: -12px;
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: black;
            color: white;
            border: 1px solid black;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: white;
            color: black;
        }
    </style>
</head>

<body>

    <form action="SignUpForm" method="post" id="myForm" novalidate>

        <h4>SignUp Form</h4>

        <!-- First Name -->
        <label>First Name:</label>
        <input type="text"
               id="firstName"
               name="firstName"
               placeholder="Enter Your First Name"
               value="<?= esc($data['firstName'] ?? '') ?>">

        <span class="error" id="firstNameError">
            <?= esc($errors['firstName'] ?? '') ?>
        </span>


        <!-- Last Name -->
        <label>Last Name:</label>
        <input type="text"
               id="lastName"
               name="lastName"
               placeholder="Enter Your Last Name"
               value="<?= esc($data['lastName'] ?? '') ?>">

        <span class="error" id="lastNameError">
            <?= esc($errors['lastName'] ?? '') ?>
        </span>


        <!-- Date Of Birth -->
        <label>Date Of Birth:</label>
        <input type="date"
               name="dateOfBirth"
               id="dateOfBirth"
               max="<?= date('Y-m-d') ?>"
               value="<?= esc($data['dateOfBirth'] ?? '') ?>">

        <span class="error" id="dateOfBirthError">
            <?= esc($errors['dateOfBirth'] ?? '') ?>
        </span>


        <!-- Email -->
        <label>Email:</label>
        <input type="email"
               name="email"
               id="email"
               placeholder="example@gmail.com"
               value="<?= esc($data['email'] ?? '') ?>">

        <span class="error" id="emailError">
            <?= esc($errors['email'] ?? '') ?>
        </span>


        <!-- Phone Number -->
        <label>Phone Number:</label>
        <input type="text"
               name="phoneNumber"
               id="phoneNumber"
               placeholder="Enter your 10 digit number"
               value="<?= esc($data['phoneNumber'] ?? '') ?>">

        <span class="error" id="phoneNumberError">
            <?= esc($errors['phoneNumber'] ?? '') ?>
        </span>


        <!-- Password -->
        <label>Password:</label>
        <input type="password"
               name="password"
               id="password"
               placeholder="Enter your password">

        <span class="error" id="passwordError">
            <?= esc($errors['password'] ?? '') ?>
        </span>


        <!-- User Type -->
        <label>User Type:</label>
        <select name="usertype" id="usertype">

            <option value="1"
                <?= ($data['usertype'] ?? '') == '1' ? 'selected' : '' ?>>
               Admin
            </option>

            <option value="2"
                <?= ($data['usertype'] ?? '') == '2' ? 'selected' : '' ?>>
                I want to sell products
            </option>

        </select>

        <span class="error" id="usertypeError">
            <?= esc($errors['usertype'] ?? '') ?>
        </span>


        <!-- Submit Button -->
        <button type="submit">Submit</button>

    </form>

<script src="<?= base_url('assets/js/script.js') ?>"></script> 

</body>
</html>
