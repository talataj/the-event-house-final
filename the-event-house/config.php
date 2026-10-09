<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'event_house');
define('DB_USER', 'root');
define('DB_PASS', '');

/* رمز سري لإنشاء حساب مدير. غيريه لشي ما يعرفه غيرك */
define('ADMIN_CODE', 'EH-admin-2026');

function db() {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function is_logged_in() { return !empty($_SESSION['user_id']); }
function is_admin()     { return is_logged_in() && ($_SESSION['role'] ?? '') === 'admin'; }

function require_role(array $roles) {
    if (!is_logged_in()) { header('Location: login.php'); exit; }
    if (!in_array($_SESSION['role'], $roles, true)) { header('Location: index.php'); exit; }
}

function db_error() {
    return ['Could not connect to the database. Make sure MySQL is running and the database was created.',
        'تعذّر الاتصال بقاعدة البيانات. تأكدي أن MySQL شغّال وأنك أنشأتي القاعدة.'];
}
function role_label($r) {
    $m = ['client'   => ['Customer', 'زبون'],
        'provider' => ['Provider', 'مقدّم خدمة'],
        'admin'    => ['Admin', 'مدير']];
    return $m[$r] ?? [$r, $r];
}