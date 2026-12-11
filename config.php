
<?php

/* --------------------------------------------------
   Debug settings
-------------------------------------------------- */

define('APP_DEBUG', true);

error_reporting(E_ALL);
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

date_default_timezone_set('Asia/Jerusalem');


/* --------------------------------------------------
   Secure session settings
-------------------------------------------------- */

if (session_status() === PHP_SESSION_NONE) {

    $is_https = !empty($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off';

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $is_https,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}


/* --------------------------------------------------
   Security headers
-------------------------------------------------- */

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}


/* --------------------------------------------------
   Database configuration
-------------------------------------------------- */

define('DB_HOST', 'localhost');
define('DB_NAME', 'event_house');
define('DB_USER', 'root');
define('DB_PASS', '');


/* --------------------------------------------------
   Database connection
-------------------------------------------------- */

function db()
{
    static $pdo = null;

    if ($pdo === null) {

        $pdo = new PDO(
            'mysql:host=' . DB_HOST .
            ';dbname=' . DB_NAME .
            ';charset=utf8mb4',

            DB_USER,
            DB_PASS,

            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }

    return $pdo;
}


/* --------------------------------------------------
   Escape HTML output
-------------------------------------------------- */

function e($s)
{
    return htmlspecialchars(
        (string) $s,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


/* --------------------------------------------------
   Check login status
-------------------------------------------------- */

function is_logged_in()
{
    return !empty($_SESSION['user_id']);
}


/* --------------------------------------------------
   Get current user from database
-------------------------------------------------- */

function current_user()
{
    if (!is_logged_in()) {
        return null;
    }

    try {

        $stmt = db()->prepare(
            "SELECT id, name, email, role
             FROM users
             WHERE id = ?
             LIMIT 1"
        );

        $stmt->execute([(int) $_SESSION['user_id']]);

        $user = $stmt->fetch();

        if (!$user) {
            return null;
        }

        if (!in_array(
            $user['role'],
            ['admin', 'provider', 'client'],
            true
        )) {
            return null;
        }

        // Keep session synchronized with database
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];

        return $user;

    } catch (PDOException $ex) {

        error_log($ex->getMessage());

        http_response_code(500);
        exit('Unable to verify account permissions.');
    }
}


/* --------------------------------------------------
   Check administrator role
-------------------------------------------------- */

function is_admin()
{
    $user = current_user();

    return $user !== null && $user['role'] === 'admin';
}


/* --------------------------------------------------
   Protect pages according to account role
-------------------------------------------------- */

function require_role(array $roles)
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }

    $user = current_user();

    if (!$user) {

        session_unset();
        session_destroy();

        header('Location: login.php');
        exit;
    }

    if (!in_array($user['role'], $roles, true)) {

        http_response_code(403);
        exit('Access Denied: You do not have permission to access this page.');
    }
}


/* --------------------------------------------------
   CSRF protection helpers
-------------------------------------------------- */

if (!function_exists('csrf_token')) {

    function csrf_token()
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }
}


if (!function_exists('csrf_field')) {

    function csrf_field()
    {
        return '<input type="hidden" name="csrf_token" value="' .
            e(csrf_token()) . '">';
    }
}


if (!function_exists('csrf_verify')) {

    function csrf_verify()
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            !is_string($token) ||
            empty($_SESSION['csrf']) ||
            !hash_equals($_SESSION['csrf'], $token)
        ) {

            http_response_code(403);

            exit(
            'Invalid security token. Please refresh the page and try again.'
            );
        }
    }
}


/* --------------------------------------------------
   Database error message
-------------------------------------------------- */

function db_error()
{
    return [
        'Could not connect to the database. Make sure MySQL is running and the database was created.',
        'تعذّر الاتصال بقاعدة البيانات. تأكدي أن MySQL شغّال وأنك أنشأتي القاعدة.'
    ];
}


/* --------------------------------------------------
   Account role labels
-------------------------------------------------- */

function role_label($r)
{
    $m = [
        'client' => ['Customer', 'زبون'],
        'provider' => ['Provider', 'مقدّم خدمة'],
        'admin' => ['Admin', 'مدير']
    ];

    return $m[$r] ?? [$r, $r];
}
