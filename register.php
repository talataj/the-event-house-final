<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<!-- Account registration form -->
<h1 data-ar="إنشاء حساب">Create an Account</h1>

<form class="auth-form" action="#" method="post">
    <label for="name" data-ar="الاسم الكامل">Full Name</label>
    <input type="text" id="name" name="name"
           autocomplete="name" required>
    <br><br>

    <label for="email" data-ar="البريد الإلكتروني">Email</label>
    <input type="email" id="email" name="email"
           autocomplete="email" required>
    <br><br>

    <label for="password" data-ar="كلمة المرور">Password</label>
    <input type="password" id="password" name="password"
           autocomplete="new-password" required>
    <br><br>

    <label for="confirm-password" data-ar="تأكيد كلمة المرور">Confirm Password</label>
    <input type="password" id="confirm-password"
           name="confirm_password" autocomplete="new-password" required>
    <br><br>

    <label for="role" data-ar="نوع الحساب">Account Type</label>
    <select id="role" name="role" required>
        <option value="" data-ar="اختر نوع الحساب">Choose account type</option>
        <option value="client" data-ar="عميل">Client</option>
        <option value="provider" data-ar="مقدّم خدمة">Provider</option>
    </select>
    <br><br>

    <button type="submit" data-ar="تسجيل">Register</button>
</form>

<p data-ar='عندك حساب؟ <a href="login.php">تسجيل الدخول</a>'>Already have an account? <a href="login.php">Login</a></p>

</body>
</html>