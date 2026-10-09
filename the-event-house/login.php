<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<!-- Login form -->
<h1 data-ar="تسجيل الدخول">Login</h1>

<form class="auth-form" action="#" method="post">
    <label for="email" data-ar="البريد الإلكتروني">Email</label>
    <input type="email" id="email" name="email" required>
    <br><br>

    <label for="password" data-ar="كلمة المرور">Password</label>
    <input type="password" id="password" name="password" required>
    <br><br>

    <button type="submit" data-ar="تسجيل الدخول">Login</button>
</form>

<p data-ar='ما عندك حساب؟ <a href="register.php">إنشاء حساب</a>'>Don't have an account? <a href="register.php">Create an Account</a></p>

</body>
</html>