
<?php
require_once __DIR__ . '/config.php';

require_role(['admin']);

header('Cache-Control: no-store');

$pdo = db();

$admin_id = (int) $_SESSION['user_id'];

// Verify administrator
$stmt = $pdo->prepare(
    "SELECT id FROM users
     WHERE id = ? AND role = 'admin'"
);

$stmt->execute([$admin_id]);

if (!$stmt->fetch()) {
    http_response_code(403);
    exit('Access denied.');
}

// Get user ID
$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid user ID.');
}

// Get user information
$stmt = $pdo->prepare(
    "SELECT id, name, email, role
     FROM users
     WHERE id = ?"
);

$stmt->execute([$id]);

$user = $stmt->fetch();

if (!$user) {
    http_response_code(404);
    exit('User not found.');
}

// Protect administrator accounts
if ($user['role'] === 'admin') {
    http_response_code(403);
    exit('Administrator accounts are protected.');
}

// CSRF protection
if (empty($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] =
        bin2hex(random_bytes(32));
}

$error = '';
$name = $user['name'];
$email = $user['email'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['admin_csrf'], $token)
    ) {
        http_response_code(403);
        exit('Invalid security token.');
    }

    $name = is_string($_POST['name'] ?? null)
        ? trim($_POST['name'])
        : '';

    $email = is_string($_POST['email'] ?? null)
        ? trim($_POST['email'])
        : '';

    if ($name === '' || $email === '') {

        $error = 'Please complete all fields.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = 'Please enter a valid email address.';

    } else {

        try {

            // Check duplicate email
            $stmt = $pdo->prepare(
                "SELECT id FROM users
                 WHERE email = ?
                 AND id != ?"
            );

            $stmt->execute([$email, $id]);

            if ($stmt->fetch()) {

                $error = 'This email is already registered.';

            } else {

                // Update user
                $stmt = $pdo->prepare(
                    "UPDATE users
                     SET name = ?, email = ?
                     WHERE id = ?
                     AND role IN ('client', 'provider')"
                );

                $stmt->execute([
                    $name,
                    $email,
                    $id
                ]);

                $_SESSION['admin_user_message'] =
                    'User updated successfully!';

                header(
                    'Location: admindashboard.php#users'
                );

                exit;
            }

        } catch (PDOException $ex) {

            error_log($ex->getMessage());

            $error = 'Unable to update this user.';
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

    <title>Edit User - The Event House</title>

    <link rel="stylesheet" href="style.css?v=19">

    <style>

        .admin-user-editor {
            max-width: 680px;
            margin: 60px auto;
            padding: 40px;
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-radius: 18px;
            box-sizing: border-box;
        }

        .admin-user-editor h1 {
            color: #493427;
            font-family: Georgia, serif;
            font-size: 38px;
            font-weight: 400;
            margin-bottom: 12px;
        }

        .admin-editor-intro {
            color: #897567;
            margin-bottom: 30px;
        }

        .admin-user-field {
            margin-bottom: 22px;
        }

        .admin-user-field label {
            display: block;
            margin-bottom: 8px;
            color: #493427;
            font-weight: 600;
        }

        .admin-user-field input {
            width: 100%;
            padding: 14px;
            border: 1px solid #d8d0c2;
            border-radius: 8px;
            background: #fffdf8;
            color: #493427;
            font-size: 15px;
            box-sizing: border-box;
        }

        .admin-user-field input[readonly] {
            background: #eee8df;
        }

        .admin-editor-actions {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 30px;
        }

        .admin-save-button {
            padding: 14px 26px;
            background: #493427;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        .admin-save-button:hover {
            background: #604737;
        }

        .admin-editor-error {
            padding: 15px;
            background: #f8e7e5;
            color: #a83232;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 720px) {

            .admin-user-editor {
                margin: 25px 15px;
                padding: 25px;
            }

        }

    </style>

</head>

<body class="admin-page">

<header class="admin-header">

    <a class="admin-brand" href="index.php">

        The Event House

    </a>

    <div>

        <h1>Admin Workspace</h1>

        <a href="admindashboard.php#users">

            &larr; Back to Dashboard

        </a>

    </div>

</header>

<main class="admin-user-editor">

    <h1>Edit User</h1>

    <p class="admin-editor-intro">

        Update the registered user's information.

    </p>

    <?php if ($error !== ''): ?>

        <p class="admin-editor-error">

            <?= e($error) ?>

        </p>

    <?php endif; ?>

    <form method="post"
          action="adminedituser.php?id=<?= $id ?>">

        <input type="hidden"
               name="csrf_token"
               value="<?= e($_SESSION['admin_csrf']) ?>">

        <div class="admin-user-field">

            <label for="name">Full Name</label>

            <input type="text"
                   id="name"
                   name="name"
                   value="<?= e($name) ?>"
                   required>

        </div>

        <div class="admin-user-field">

            <label for="email">Email Address</label>

            <input type="email"
                   id="email"
                   name="email"
                   value="<?= e($email) ?>"
                   required>

        </div>

        <div class="admin-user-field">

            <label for="role">Account Type</label>

            <input type="text"
                   id="role"
                   value="<?= e(ucfirst($user['role'])) ?>"
                   readonly>

        </div>

        <p class="admin-editor-intro">

            Account roles cannot be changed from this page.

        </p>

        <div class="admin-editor-actions">

            <button class="admin-save-button"
                    type="submit">

                Save Changes

            </button>

            <a href="admindashboard.php#users">

                Cancel

            </a>

        </div>

    </form>

</main>

</body>
</html>
