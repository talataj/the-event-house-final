
<?php
require_once __DIR__ . '/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) ||
            empty($password)) {

        $error = 'Please enter a valid email and password.';

    } else {

        try {

            $stmt = db()->prepare(
                    "SELECT id, name, email, password, role
                 FROM users
                 WHERE email = ?"
            );

            $stmt->execute([$email]);

            $user = $stmt->fetch();

            if ($user &&
                    password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                header('Location: index.php');
                exit;

            } else {

                $error = 'Wrong email or password.';

            }

        } catch (PDOException $ex) {

            $error = 'Database connection error.';

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - The Event House</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .login-container {
            max-width: 420px;
            margin: 60px auto;
            padding: 35px;
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 14px;
            box-sizing: border-box;
        }

        .login-container h1 {
            color: #284739;
            margin-bottom: 25px;
        }

        .login-container label {
            display: block;
            margin-bottom: 8px;
            color: #284739;
            font-weight: bold;
        }

        .login-container input {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #d9d1c4;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .login-container button {
            width: 100%;
            padding: 13px;
            background: #cba75b;
            color: #284739;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-error {
            padding: 12px;
            background: #fce8e8;
            color: #a83232;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .login-container p {
            text-align: center;
            margin-top: 20px;
        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>

<main class="login-container">

    <h1 data-ar="تسجيل الدخول">Welcome back</h1>

    <?php if ($error !== ''): ?>

        <div class="login-error" role="alert">
            <?= e($error) ?>
        </div>

    <?php endif; ?>

    <form action="login.php" method="post">

        <label for="email"
               data-ar="البريد الإلكتروني">
            Email
        </label>

        <input type="email"
               id="email"
               name="email"
               autocomplete="email"
               required>

        <label for="password"
               data-ar="كلمة المرور">
            Password
        </label>

        <input type="password"
               id="password"
               name="password"
               autocomplete="current-password"
               required>

        <button type="submit"
                data-ar="تسجيل الدخول">
            Login
        </button>

    </form>

    <p>
        Don't have an account?
        <a href="index.php">Create an Account</a>
    </p>

</main>

</body>

</html>
