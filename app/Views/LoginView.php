<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OrderFlow | Login</title>

 <link rel="stylesheet" href=<?= base_url('assets/Css/style.css')?>>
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
                <a href="<?= 'signUp' ?>">Sign up</a>
            </div>

            <button type="submit">Submit</button>
        </form>

        <script src="<?= base_url('assets/js/script.js') ?>"></script>

    </div>

</body>
</html>