<?php
require_once __DIR__ . '/config.php';

require_role(['client', 'provider']);

header('Cache-Control: no-store');

$user = current_user();
$user_id = (int) $user['id'];

$dashboard = $user['role'] === 'provider'
        ? 'providerdashboard.php'
        : 'clientdashboard.php';

$name = $user['name'];
$email = $user['email'];

$error = '';
$success = '';

if (!empty($_SESSION['profile_success'])) {
    $success = $_SESSION['profile_success'];
    unset($_SESSION['profile_success']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    csrf_verify();

    $name = trim((string) ($_POST['name'] ?? ''));

    $current_password = (string) ($_POST['current_password'] ?? '');
    $new_password = (string) ($_POST['new_password'] ?? '');
    $confirm_password = (string) ($_POST['confirm_password'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {

        $error = 'Please enter a valid name.';

    } elseif ($current_password === '') {

        $error = 'Please enter your current password.';

    } elseif (
            $new_password !== '' &&
            (strlen($new_password) < 8 || strlen($new_password) > 72)
    ) {

        $error = 'New password must contain between 8 and 72 bytes.';

    } elseif ($new_password !== $confirm_password) {

        $error = 'Passwords do not match.';

    } else {

        try {

            $pdo = db();

            $stmt = $pdo->prepare(
                    "SELECT password FROM users WHERE id = ?"
            );

            $stmt->execute([$user_id]);

            $account = $stmt->fetch();

            if (!$account ||
                    !password_verify(
                            $current_password,
                            $account['password']
                    )
            ) {

                $error = 'Current password is incorrect.';

            } else {

                if ($new_password !== '') {

                    $hashed_password = password_hash(
                            $new_password,
                            PASSWORD_DEFAULT
                    );

                    $stmt = $pdo->prepare(
                            "UPDATE users
                         SET name = ?, password = ?
                         WHERE id = ?"
                    );

                    $stmt->execute([
                            $name,
                            $hashed_password,
                            $user_id
                    ]);

                } else {

                    $stmt = $pdo->prepare(
                            "UPDATE users
                         SET name = ?
                         WHERE id = ?"
                    );

                    $stmt->execute([
                            $name,
                            $user_id
                    ]);
                }

                $_SESSION['name'] = $name;

                session_regenerate_id(true);

                $_SESSION['profile_success'] =
                        'Profile updated successfully!';

                header('Location: editprofile.php');
                exit;
            }

        } catch (PDOException $ex) {

            error_log($ex->getMessage());

            $error = 'Unable to update profile. Please try again.';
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

    <title>Edit Profile - The Event House</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .edit-profile-wrapper {
            max-width: 850px;
            margin: 55px auto;
            padding: 0 24px;
        }

        .profile-back {
            display: inline-block;
            color: #264636;
            text-decoration: none;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .profile-kicker {
            font-size: 12px;
            color: #987a48;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .edit-profile-wrapper h1 {
            font-family: Georgia, serif;
            font-size: 48px;
            font-weight: normal;
            color: #264636;
            margin: 12px 0;
        }

        .profile-intro {
            color: #897567;
            margin-bottom: 30px;
        }

        .profile-form-card {
            background: #fffdf8;
            border: 1px solid #ded6c8;
            border-top: 4px solid #c9a85c;
            border-radius: 20px;
            padding: 35px;
        }

        .profile-form-card h2 {
            font-family: Georgia, serif;
            font-size: 26px;
            color: #264636;
            margin-bottom: 25px;
        }

        .profile-field {
            margin-bottom: 22px;
        }

        .profile-field label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #264636;
            margin-bottom: 10px;
        }

        .profile-field input {
            display: block;
            width: 100%;
            box-sizing: border-box;
            padding: 15px;
            border: 1px solid #ded6c8;
            border-radius: 8px;
            background: #fff;
            font-size: 15px;
            color: #342b25;
        }

        .profile-field input:focus {
            outline: 2px solid #c9a85c;
            outline-offset: 2px;
        }

        .profile-field input[readonly] {
            background: #eee9df;
            color: #76695d;
        }

        .profile-divider {
            border: 0;
            border-top: 1px solid #ded6c8;
            margin: 32px 0;
        }

        .profile-note {
            font-size: 13px;
            color: #897567;
            margin: 8px 0;
        }

        .profile-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .profile-save {
            background: #264636;
            color: white;
            border: none;
            padding: 15px 28px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .profile-save:hover {
            background: #3d6650;
        }

        .profile-cancel {
            color: #264636;
            text-decoration: none;
            font-weight: 600;
        }

        .profile-success {
            background: #e1eee3;
            color: #264636;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        .profile-error {
            background: #fbe5e5;
            color: #ad2929;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 22px;
        }

        @media (max-width: 600px) {

            .edit-profile-wrapper h1 {
                font-size: 36px;
            }

            .profile-form-card {
                padding: 22px;
            }
        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>

<main class="edit-profile-wrapper">

    <a href="<?= e($dashboard) ?>" class="profile-back">
        &larr; Back to Dashboard
    </a>

    <p class="profile-kicker">Your account</p>

    <h1>Edit Profile</h1>

    <p class="profile-intro">
        Manage your personal information and account security.
    </p>

    <div class="profile-form-card">

        <?php if ($success !== ''): ?>

            <div class="profile-success" role="status">
                <?= e($success) ?>
            </div>

        <?php endif; ?>

        <?php if ($error !== ''): ?>

            <div class="profile-error" role="alert">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="editprofile.php">

            <?= csrf_field() ?>

            <h2>Personal Information</h2>

            <div class="profile-field">

                <label for="name">Full Name / Business Name</label>

                <input type="text"
                       id="name"
                       name="name"
                       value="<?= e($name) ?>"
                       maxlength="100"
                       required>

            </div>

            <div class="profile-field">

                <label for="email">Email Address</label>

                <input type="email"
                       id="email"
                       value="<?= e($email) ?>"
                       readonly>

            </div>

            <div class="profile-field">

                <label for="role">Account Type</label>

                <input type="text"
                       id="role"
                       value="<?= e(ucfirst($user['role'])) ?>"
                       readonly>

            </div>

            <hr class="profile-divider">

            <h2>Account Security</h2>

            <div class="profile-field">

                <label for="current_password">
                    Current Password
                </label>

                <input type="password"
                       id="current_password"
                       name="current_password"
                       autocomplete="current-password"
                       required>

                <p class="profile-note">
                    Enter your current password to confirm changes.
                </p>

            </div>

            <div class="profile-field">

                <label for="new_password">
                    New Password
                </label>

                <input type="password"
                       id="new_password"
                       name="new_password"
                       autocomplete="new-password"
                       minlength="8"
                       maxlength="72">

                <p class="profile-note">
                    Leave empty if you do not want to change your password.
                </p>

            </div>

            <div class="profile-field">

                <label for="confirm_password">
                    Confirm New Password
                </label>

                <input type="password"
                       id="confirm_password"
                       name="confirm_password"
                       autocomplete="new-password">

            </div>

            <div class="profile-actions">

                <button type="submit" class="profile-save">
                    Save Changes
                </button>

                <a href="<?= e($dashboard) ?>"
                   class="profile-cancel">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</main>

</body>
</html>
