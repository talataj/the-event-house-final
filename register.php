<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Account registration form -->
<h1>Create an Account</h1>

<form class="auth-form" action="#" method="post">
    <label for="name">Full Name</label>
    <input type="text" id="name" name="name"
           autocomplete="name" required>
    <br><br>

    <label for="email">Email</label>
    <input type="email" id="email" name="email"
           autocomplete="email" required>
    <br><br>

    <label for="password">Password</label>
    <input type="password" id="password" name="password"
           autocomplete="new-password" required>
    <br><br>

    <label for="confirm-password">Confirm Password</label>
    <input type="password" id="confirm-password"
           name="confirm_password" autocomplete="new-password" required>
    <br><br>

    <label for="role">Account Type</label>
    <select id="role" name="role" required>
        <option value="">Choose account type</option>
        <option value="client">Client</option>
        <option value="provider">Provider</option>
    </select>
    <br><br>

    <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Login</a></p>

</body>
</html>
