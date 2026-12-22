<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrderFlow | Login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #c5d5f8;
            color: #4380d5;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 24px;
        }

        .login-container {
            background: #ffffff;
            padding: 40px;
            width: 100%;
            max-width: 420px;
            border-radius: 16px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.10);
            text-align: center;
        }

        h2 {
            font-size: 26px;
            color: #111827;
            margin-bottom: 8px;
            font-weight: 700;
        }

        h2 + .subtitle,
        .subtitle {
            color: #6b7280;
            font-size: 15px;
            margin-bottom: 28px;
        }

        h2::after {
            content: "";
            display: block;
            width: 48px;
            height: 4px;
            margin: 12px auto 0;
            border-radius: 2px;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
            color: #111827;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid #256ec7;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            background: #ffffff;
            color: #1f2937;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        input.invalid {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
        }

        a {
            display: inline-block;
            color: #2563eb;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 20px;
            text-decoration: none;
            transition: color 0.2s;
        }

        a:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        button {
            width: 100%;
            padding: 14px 34px;
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.35);
        }

        button:active {
            transform: translateY(0);
        }

        #error,
        .error {
            color: #dc2626;
            font-size: 14px;
            display: block;
            text-align: left;
        }

        #error:empty,
        .error:empty {
            display: none;
        }

        .error {
            margin-top: 6px;
            margin-bottom: 4px;
        }

        /* Small helper text at the bottom */
        .signup-link-wrap {
            margin-top: 4px;
            margin-bottom: 18px;
            font-size: 14px;
            color: #6b7280;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <h2>Login Form</h2>

        <form id="myForm" action="LoginSubmit" method="post" novalidate>
            <span id="error"><?= $errors ?? '' ?></span>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" name="email" id="email" required>
                <span class="error" id="emailError"><?= esc($errors['email'] ?? '') ?></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
                <span class="error" id="passwordError"><?= esc($errors['password'] ?? '') ?></span>
            </div>

            <div class="signup-link-wrap">
                Don't have an account?
                <a href="<?= 'SignUp' ?>">Sign up</a>
            </div>

            <button type="submit">Submit</button>
        </form>

        <script src="<?= base_url('assets/js/script.js') ?>"></script>

    </div>

</body>
</html>