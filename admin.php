<?php
require_once 'config.php';
require_role(['admin']);

$users = [];
$error = null;
try {
    $users = db()->query('SELECT id, name, email, role, created_at FROM users ORDER BY id DESC')->fetchAll();
} catch (PDOException $ex) {
    $error = db_error();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title data-ar="لوحة التحكم - بيت المناسبات">Dashboard - The Event House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>

<main class="eh-admin">
    <h1 data-ar="لوحة التحكم">Admin Dashboard</h1>
    <p>
        <span data-ar="أهلاً">Welcome</span>
        <strong><?php echo e($_SESSION['name']); ?></strong><span data-ar="،">,</span>
        <span data-ar="عندك صلاحيات التعديل والإضافة والحذف.">you can edit, add and delete content.</span>
    </p>

    <?php if ($error): ?>
        <p class="auth-msg auth-error" data-ar="<?php echo e($error[1]); ?>"><?php echo e($error[0]); ?></p>
    <?php endif; ?>

    <h2 data-ar="المستخدمون المسجّلون">Registered users</h2>
    <div class="eh-table-wrap">
        <table class="eh-table">
            <thead>
            <tr>
                <th data-ar="الاسم">Name</th>
                <th data-ar="البريد الإلكتروني">Email</th>
                <th data-ar="النوع">Type</th>
                <th data-ar="تاريخ التسجيل">Joined</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): $rl = role_label($u['role']); ?>
                <tr>
                    <td><?php echo e($u['name']); ?></td>
                    <td><?php echo e($u['email']); ?></td>
                    <td data-ar="<?php echo e($rl[1]); ?>"><?php echo e($rl[0]); ?></td>
                    <td><?php echo e(substr($u['created_at'], 0, 10)); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>