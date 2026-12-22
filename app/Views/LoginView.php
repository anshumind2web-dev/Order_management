
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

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
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background-color: white;
            border: 1px solid black;
            padding: 40px;
            width: 90%;
            max-width: 400px;
            border-radius: 8px;
            text-align: center;
        }

        h2 {
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid black;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid black;
            border-radius: 4px;
            font-size: 15px;
        }

        a {
            display: block;
            color: black;
            margin-bottom: 20px;
            text-decoration: underline;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: black;
            color: white;
            border: 1px solid black;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: white;
            color: black;
        }
        #error{
            color:red;
        }
        .error{
            color:red;
        }

    </style>
</head>

<body>

    <div class="login-container">

        <h2>Login Form</h2>

        <form id="myForm" action="LoginSubmit" method="post" novalidate>
            <span id="error" ><?= $errors??'' ?></span>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="text" name="email" id="email" required>
            </div>

             <span class="error" id="emailError">
            <?= esc($errors['email'] ?? '') ?>
            </span>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="text" name="password" id="password" required>
            </div>

            <span class="error" id="passwordError">
            <?= esc($errors['password'] ?? '') ?>
            </span>

            <a href="SignUpForm">Signup Form</a>

            <button type="submit">Submit</button>

        </form>
        <script src="<?= base_url('assets/js/script.js') ?>"></script> 

    </div>

</body>
</html>
