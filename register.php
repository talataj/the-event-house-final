
<?php
require_once __DIR__ . '/config.php';

// Prevent registration while logged in
if (!empty($_SESSION['user_id'])) {

    $role = $_SESSION['role'] ?? '';

    if ($role === 'admin') {
        header('Location: admindashboard.php');
    } elseif ($role === 'provider') {
        header('Location: providerdashboard.php');
    } elseif ($role === 'client') {
        header('Location: clientdashboard.php');
    } else {
        header('Location: logout.php');
    }

    exit;
}

// CSRF protection
if (empty($_SESSION['register_csrf'])) {

    $_SESSION['register_csrf'] =
            bin2hex(random_bytes(32));

}

$error = '';

$name = '';
$email = '';
$role = '';

// Process registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
            !is_string($token) ||
            !hash_equals($_SESSION['register_csrf'], $token)
    ) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $name = is_string($_POST['name'] ?? null)
            ? trim($_POST['name'])
            : '';

    $email = is_string($_POST['email'] ?? null)
            ? strtolower(trim($_POST['email']))
            : '';

    $password = is_string($_POST['password'] ?? null)
            ? $_POST['password']
            : '';

    $confirm_password =
            is_string($_POST['confirm_password'] ?? null)
                    ? $_POST['confirm_password']
                    : '';

    $role = is_string($_POST['role'] ?? null)
            ? $_POST['role']
            : '';

    // Validate fields
    if (
            $name === '' ||
            $email === '' ||
            $password === '' ||
            $confirm_password === '' ||
            $role === ''
    ) {

        $error = 'Please complete all fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } elseif (strlen($password) < 8) {

        $error = 'Password must contain at least 8 characters.';

    } elseif (strlen($password) > 72) {

        $error = 'Password is too long.';

    } elseif ($password !== $confirm_password) {

        $error = 'Passwords do not match.';

    } elseif (!in_array($role, ['client', 'provider'], true)) {

        $error = 'Invalid account type.';

    } else {

        try {

            $pdo = db();

            // Check existing email
            $stmt = $pdo->prepare(
                    "SELECT id
                 FROM users
                 WHERE email = ?"
            );

            $stmt->execute([$email]);

            if ($stmt->fetch()) {

                $error = 'This email is already registered.';

            } else {

                // Hash the password
                $hashed_password = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                );

                // Create account
                $stmt = $pdo->prepare(
                        "INSERT INTO users
                    (name, email, password, role)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->execute([
                        $name,
                        $email,
                        $hashed_password,
                        $role
                ]);

                unset($_SESSION['register_csrf']);

                // Registration successful
                header('Location: register.php?success=1');

                exit;

            }

        } catch (PDOException $ex) {

            error_log($ex->getMessage());

            if ($ex->getCode() === '23000') {

                $error = 'This email may already be registered.';

            } else {

                $error = 'Unable to create your account. Please try again.';

            }
        }
    }
}

$success = ($_GET['success'] ?? '') === '1';

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title data-ar="إنشاء حساب - بيت المناسبات">
        Register - The Event House
    </title>

    <link rel="stylesheet" href="style.css?v=21">

    <style>

        .register-page {
            background: #f7f4ed;
        }

        .register-page .register-container {
            max-width: 540px;
            margin: 60px auto;
            padding: 40px;
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 16px;
            box-sizing: border-box;
        }

        .register-kicker {
            color: #967135;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .register-container h1 {
            color: #294333;
            font-family: Georgia, serif;
            font-size: 36px;
            font-weight: 400;
            margin: 0 0 12px;
        }

        .register-intro {
            color: #897567;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 28px;
        }

        .register-page .register-form {
            display: block;
            width: 100%;
        }

        .register-field {
            margin-bottom: 20px;
        }

        .register-field label {
            display: block;
            font-weight: 600;
            font-size: 14px;
            color: #294333;
            margin-bottom: 8px;
        }

        .register-field input,
        .register-field select {
            display: block;
            width: 100%;
            padding: 13px 14px;
            font-size: 14px;
            color: #294333;
            background: #ffffff;
            border: 1px solid #d8d0c2;
            border-radius: 6px;
            box-sizing: border-box;
            outline: none;
        }

        .register-field input:focus,
        .register-field select:focus {
            border-color: #c7a35b;
            box-shadow: 0 0 0 3px rgba(199, 163, 91, 0.12);
        }

        .register-field small {
            display: block;
            color: #897567;
            font-size: 12px;
            margin-top: 7px;
        }

        .register-page .register-button {
            display: block;
            width: 100%;
            background: #c7a35b;
            color: #203728;
            border: none;
            padding: 14px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 25px;
            transition: background 0.2s ease;
        }

        .register-page .register-button:hover {
            background: #b6944e;
        }

        .register-login {
            text-align: center;
            margin: 25px 0 0;
            font-size: 14px;
            color: #897567;
        }

        .register-login a {
            color: #294333;
            font-weight: 600;
        }

        .register-error {
            background: #f8e7e5;
            color: #a83232;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .register-success {
            background: #e1eee3;
            color: #28563b;
            padding: 22px;
            border-radius: 10px;
            line-height: 1.7;
        }

        .register-success h2 {
            font-size: 21px;
            color: #294333;
            margin-top: 0;
        }

        .register-login-button {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #294333;
            color: #ffffff;
            padding: 14px;
            border-radius: 6px;
            margin-top: 22px;
            font-weight: 600;
        }

        @media (max-width: 600px) {

            .register-page .register-container {
                margin: 30px 16px;
                padding: 25px;
            }

            .register-container h1 {
                font-size: 30px;
            }

        }

    </style>

</head>

<body class="register-page">

<?php include 'header.php'; ?>

<main class="register-container">

    <p class="register-kicker"
       data-ar="ابدأ رحلتك معنا">

        YOUR JOURNEY STARTS HERE

    </p>

    <h1 data-ar="إنشاء حساب">

        Create an Account

    </h1>

    <?php if ($success): ?>

        <div class="register-success" role="status">

            <h2 data-ar="تم إنشاء حسابك بنجاح!">

                Account created successfully!

            </h2>

            <p data-ar="أصبح بإمكانك تسجيل الدخول إلى حسابك الجديد.">

                You can now log in to your new account.

            </p>

        </div>

        <a class="register-login-button"
           href="login.php"
           data-ar="تسجيل الدخول">

            Login to Your Account

        </a>

    <?php else: ?>

        <p class="register-intro"
           data-ar="انضم إلى بيت المناسبات وابدأ بتنظيم مناسبتك القادمة أو تقديم خدماتك.">

            Join The Event House to plan your next
            celebration or offer your professional services.

        </p>

        <?php if ($error !== ''): ?>

            <div class="register-error" role="alert">

                <?= e($error) ?>

            </div>

        <?php endif; ?>

        <form class="register-form"
              action="register.php"
              method="post">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e($_SESSION['register_csrf']) ?>">

            <!-- Full Name -->

            <div class="register-field">

                <label for="name"
                       data-ar="الاسم الكامل">

                    Full Name

                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="<?= e($name) ?>"
                       autocomplete="name"
                       required>

            </div>

            <!-- Email -->

            <div class="register-field">

                <label for="email"
                       data-ar="البريد الإلكتروني">

                    Email Address

                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="<?= e($email) ?>"
                       autocomplete="email"
                       required>

            </div>

            <!-- Password -->

            <div class="register-field">

                <label for="password"
                       data-ar="كلمة المرور">

                    Password

                </label>

                <input type="password"
                       id="password"
                       name="password"
                       autocomplete="new-password"
                       minlength="8"
                       maxlength="72"
                       required>

                <small data-ar="استخدم 8 أحرف على الأقل.">

                    Use at least 8 characters.

                </small>

            </div>

            <!-- Confirm Password -->

            <div class="register-field">

                <label for="confirm-password"
                       data-ar="تأكيد كلمة المرور">

                    Confirm Password

                </label>

                <input type="password"
                       id="confirm-password"
                       name="confirm_password"
                       autocomplete="new-password"
                       minlength="8"
                       maxlength="72"
                       required>

            </div>

            <!-- Account Type -->

            <div class="register-field">

                <label for="role"
                       data-ar="نوع الحساب">

                    Account Type

                </label>

                <select id="role"
                        name="role"
                        required>

                    <option value=""
                            data-ar="اختر نوع الحساب">

                        Choose account type

                    </option>

                    <option value="client"
                            <?= $role === 'client' ? 'selected' : '' ?>
                            data-ar="عميل">

                        Client

                    </option>

                    <option value="provider"
                            <?= $role === 'provider' ? 'selected' : '' ?>
                            data-ar="مقدم خدمة">

                        Service Provider

                    </option>

                </select>

            </div>

            <button type="submit"
                    class="register-button"
                    data-ar="إنشاء حساب">

                Create Account

            </button>

        </form>

        <p class="register-login">

            <span data-ar="لديك حساب بالفعل؟">

                Already have an account?

            </span>

            <a href="login.php"
               data-ar="تسجيل الدخول">

                Login

            </a>

        </p>

    <?php endif; ?>

</main>

</body>

</html>
