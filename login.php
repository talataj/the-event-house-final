
<?php
require_once __DIR__ . '/config.php';

// Redirect logged-in users after checking their role from database
if (!empty($_SESSION['user_id'])) {
    try {
        $stmt = db()->prepare(
                "SELECT id, role FROM users WHERE id = ? LIMIT 1"
        );
        $stmt->execute([$_SESSION['user_id']]);
        $loggedInUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($loggedInUser) {
            $_SESSION['role'] = $loggedInUser['role'];

            if ($loggedInUser['role'] === 'admin') {
                header('Location: admindashboard.php');
            } elseif ($loggedInUser['role'] === 'provider') {
                header('Location: providerdashboard.php');
            } elseif ($loggedInUser['role'] === 'client') {
                header('Location: clientdashboard.php');
            } else {
                session_unset();
                session_destroy();
                header('Location: login.php');
            }
            exit;
        } else {
            session_unset();
            session_destroy();
            header('Location: login.php');
            exit;
        }
    } catch (PDOException $ex) {
        error_log($ex->getMessage());
        $error = 'Database connection error.';
    }
}

$error = $error ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $error = 'Please enter a valid email and password.';
    } else {
        try {
            $stmt = db()->prepare(
                    "SELECT id, name, email, password, role
                 FROM users
                 WHERE email = ?
                 LIMIT 1"
            );

            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (
                    $user &&
                    password_verify($password, $user['password']) &&
                    in_array($user['role'], ['admin', 'provider', 'client'], true)
            ) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    header('Location: admindashboard.php');
                } elseif ($user['role'] === 'provider') {
                    header('Location: providerdashboard.php');
                } else {
                    header('Location: clientdashboard.php');
                }

                exit;
            } else {
                $error = 'Wrong email or password.';
            }

        } catch (PDOException $ex) {
            error_log($ex->getMessage());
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

    <title data-ar="تسجيل الدخول - بيت المناسبات">
        Login - The Event House
    </title>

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

        .login-container p a {
            color: #284739;
            font-weight: 600;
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

        <label for="email" data-ar="البريد الإلكتروني">
            Email
        </label>

        <input type="email"
               id="email"
               name="email"
               autocomplete="email"
               required>

        <label for="password" data-ar="كلمة المرور">
            Password
        </label>

        <input type="password"
               id="password"
               name="password"
               autocomplete="current-password"
               required>

        <button type="submit" data-ar="تسجيل الدخول">
            Login
        </button>

    </form>

    <p>
        <span data-ar="ليس لديك حساب؟">
            Don't have an account?
        </span>

        <a href="register.php" data-ar="إنشاء حساب">
            Create an Account
        </a>
    </p>

</main>

</body>
</html>
