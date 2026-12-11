<?php
require_once __DIR__ . "/config.php";

$eh_page = basename($_SERVER["PHP_SELF"]);

// CSRF token for the register modal (same token register.php verifies)
if (!is_logged_in() && empty($_SESSION['register_csrf'])) {
    $_SESSION['register_csrf'] = bin2hex(random_bytes(32));
}

// CSRF token for the login modal (same token login.php verifies)
if (!is_logged_in() && empty($_SESSION['login_csrf'])) {
    $_SESSION['login_csrf'] = bin2hex(random_bytes(32));
}

// Dashboard link depending on the user role
$eh_role = $_SESSION['role'] ?? '';
$eh_dashboards = [
    'admin'    => 'admindashboard.php',
    'provider' => 'providerdashboard.php',
    'client'   => 'clientdashboard.php',
];
$eh_dashboard = $eh_dashboards[$eh_role] ?? '';

// Initial letter for the user avatar
$eh_initial = '';
if (is_logged_in() && !empty($_SESSION['name'])) {
    $eh_initial = mb_strtoupper(mb_substr($_SESSION['name'], 0, 1, 'UTF-8'), 'UTF-8');
}
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cairo:wght@400;600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@400;600&display=swap">
<style>
    :root{
        --eh-green:#264636;
        --eh-green-soft:#3d6650;
        --eh-gold:#c9a85c;
        --eh-gold-dark:#8a6d2f;
        --eh-cream:#faf6f0;
        --eh-line:#e3dccd;
    }
    /* ===== Fonts ===== */
    :root{
        --font-body:'Inter','Cairo',system-ui,-apple-system,'Segoe UI',sans-serif;
        --font-heading:'Playfair Display',Georgia,serif;
    }
    html[dir="rtl"]{
        --font-body:'Cairo','Inter',system-ui,'Segoe UI',Tahoma,sans-serif;
        --font-heading:'Amiri','Cairo',serif;
    }
    body{background:var(--eh-cream);font-family:var(--font-body)}
    button,input,select,textarea{font-family:inherit}
    h1,h2,h3,
    .register-container h1,
    .profile-page .public-services-title{font-family:var(--font-heading)}
    /* الخط المائل بالعربي بيطلع مشوّه */
    html[dir="rtl"] em,html[dir="rtl"] i{font-style:normal}

    /* ===== Header ===== */
    .eh-header{
        position:sticky;top:0;z-index:900;
        background:rgba(250,246,240,.88);
        -webkit-backdrop-filter:saturate(1.4) blur(12px);
        backdrop-filter:saturate(1.4) blur(12px);
        border-bottom:1px solid var(--eh-line);
        transition:box-shadow .25s ease;
    }
    .eh-header.scrolled{box-shadow:0 8px 26px rgba(38,70,54,.10)}
    .eh-header-inner{
        max-width:1320px;margin:0 auto;padding:14px 40px;
        display:flex;align-items:center;gap:32px;
    }

    .eh-logo{
        display:inline-flex;align-items:center;gap:10px;
        font-family:var(--font-heading);font-size:25px;
        color:var(--eh-green);text-decoration:none;white-space:nowrap;
    }
    .eh-logo::before{
        content:"";width:11px;height:11px;border-radius:50%;
        background:var(--eh-gold);box-shadow:0 0 0 4px rgba(201,168,92,.22);
    }

    .eh-menu{
        flex:1;display:flex;align-items:center;
        justify-content:space-between;gap:24px;
    }
    .eh-nav{display:flex;align-items:center;gap:4px}
    .eh-nav a{
        padding:9px 16px;border-radius:999px;
        color:var(--eh-green);font-size:14px;font-weight:600;
        text-decoration:none;transition:background .2s,color .2s;
    }
    .eh-nav a:hover{background:rgba(201,168,92,.18)}
    .eh-nav a.active{background:var(--eh-green);color:#fff}

    .eh-actions{display:flex;align-items:center;gap:10px}

    /* Language switch */
    .eh-lang{
        display:inline-flex;border:1px solid var(--eh-gold);border-radius:999px;
        background:#fff;padding:3px;cursor:pointer;
    }
    .eh-lang span{
        padding:5px 12px;font-size:12px;font-weight:700;border-radius:999px;
        color:var(--eh-gold-dark);transition:.2s;
    }
    .eh-lang span.on{background:var(--eh-green);color:#fff}

    /* Buttons */
    .eh-btn{
        display:inline-flex;align-items:center;justify-content:center;
        font:inherit;font-size:14px;font-weight:700;
        padding:10px 22px;border-radius:999px;cursor:pointer;
        text-decoration:none;transition:.2s;
    }
    .eh-btn-outline{background:transparent;color:var(--eh-green);border:1px solid var(--eh-green)}
    .eh-btn-outline:hover{background:var(--eh-green);color:#fff}
    .eh-btn-gold{background:var(--eh-gold);color:var(--eh-green);border:1px solid var(--eh-gold)}
    .eh-btn-gold:hover{background:var(--eh-gold-dark);border-color:var(--eh-gold-dark);color:#fff}
    .eh-full{width:100%;margin-top:18px;border-radius:6px}

    /* Logged-in user chip */
    .eh-user{
        display:inline-flex;align-items:center;gap:10px;
        padding:4px 16px 4px 4px;padding-inline:4px 16px;
        background:#fff;border:1px solid var(--eh-line);border-radius:999px;
        font-size:14px;font-weight:700;color:var(--eh-green);
    }
    .eh-avatar{
        display:grid;place-items:center;width:32px;height:32px;border-radius:50%;
        background:var(--eh-gold);color:var(--eh-green);font-size:15px;font-weight:700;
    }

    /* Mobile burger */
    .eh-burger{
        display:none;margin-inline-start:auto;
        width:44px;height:44px;border:1px solid var(--eh-line);border-radius:12px;
        background:#fff;cursor:pointer;
        flex-direction:column;align-items:center;justify-content:center;gap:5px;
    }
    .eh-burger span{
        display:block;width:20px;height:2px;border-radius:2px;
        background:var(--eh-green);transition:transform .25s,opacity .25s;
    }
    .eh-burger.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
    .eh-burger.open span:nth-child(2){opacity:0}
    .eh-burger.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}

    /* ===== Modals ===== */
    .eh-modal{position:fixed;inset:0;background:rgba(38,70,54,.55);display:none;align-items:center;justify-content:center;z-index:1000;padding:20px}
    .eh-modal.open{display:flex}
    .eh-box{position:relative;background:var(--eh-cream);width:100%;max-width:400px;padding:36px 32px;border-radius:14px;max-height:90vh;overflow-y:auto;border-top:4px solid var(--eh-gold);box-shadow:0 20px 50px rgba(0,0,0,.25)}
    .eh-box h2{font-family:var(--font-heading);color:var(--eh-green);margin:0 0 20px;font-weight:400;font-size:28px}
    .eh-box label{display:block;font-size:13px;font-weight:600;color:var(--eh-green);margin:14px 0 6px}
    .eh-box input,.eh-box select{width:100%;box-sizing:border-box;padding:11px 12px;border:1px solid var(--eh-line);border-radius:6px;background:#fff;font:inherit;font-size:14px}
    .eh-box input:focus,.eh-box select:focus{outline:2px solid var(--eh-gold);border-color:var(--eh-gold)}
    .eh-close{position:absolute;top:10px;inset-inline-end:14px;background:none;border:0;font-size:28px;color:var(--eh-green);cursor:pointer}
    .eh-switch{text-align:center;font-size:13px;margin:18px 0 0;color:#555}
    .eh-switch a{color:var(--eh-gold-dark);font-weight:700;margin-inline-start:6px}

    /* ===== Shared helpers used by other pages ===== */
    .auth-msg{max-width:420px;margin:12px auto;padding:10px 14px;border-radius:4px;font-size:14px}
    .auth-error{background:#fbeaea;color:#8a1f1f;border:1px solid #e5b5b5}
    .auth-ok{background:#e8f2ec;color:var(--eh-green);border:1px solid #bcd6c5}
    .eh-admin{max-width:1000px;margin:40px auto;padding:0 24px;color:var(--eh-green)}
    .eh-table-wrap{overflow-x:auto}
    .eh-table{width:100%;border-collapse:collapse;background:#fff}
    .eh-table th,.eh-table td{padding:12px 14px;border-bottom:1px solid var(--eh-line);text-align:start;font-size:14px}
    .eh-table th{background:var(--eh-green);color:#fff}
    html[dir="rtl"] .eh-box h2{font-weight:700}
    html[dir="rtl"] .eh-logo{font-weight:700}

    /* ===== Responsive ===== */
    @media(max-width:960px){
        .eh-header-inner{padding:12px 20px;gap:16px}
        .eh-burger{display:inline-flex}
        .eh-menu{
            display:none;position:absolute;top:100%;inset-inline:0;
            flex-direction:column;align-items:stretch;gap:18px;
            padding:18px 20px 24px;
            background:var(--eh-cream);
            border-bottom:1px solid var(--eh-line);
            box-shadow:0 18px 30px rgba(38,70,54,.12);
        }
        .eh-menu.open{display:flex}
        .eh-nav{flex-direction:column;align-items:stretch;gap:4px}
        .eh-nav a{padding:13px 16px;border-radius:12px}
        .eh-actions{
            flex-wrap:wrap;justify-content:center;
            padding-top:18px;border-top:1px solid var(--eh-line);
        }
    }
</style>

<header class="eh-header" id="ehHeader">
    <div class="eh-header-inner">

        <a class="eh-logo" href="index.php" data-en="The Event House" data-ar="بيت المناسبات">The Event House</a>

        <button type="button" class="eh-burger" id="ehBurger" aria-label="Menu" aria-expanded="false" aria-controls="ehMenu">
            <span></span><span></span><span></span>
        </button>

        <div class="eh-menu" id="ehMenu">

            <div class="eh-nav" role="navigation" aria-label="Main">
                <a href="index.php" <?php if($eh_page=="index.php") echo 'class="active"'; ?> data-en="Home" data-ar="الرئيسية">Home</a>
                <a href="services.php" <?php if($eh_page=="services.php") echo 'class="active"'; ?> data-en="Services" data-ar="الخدمات">Services</a>
                <a href="professionals.php" <?php if(in_array($eh_page,["professionals.php","professional-profile.php","profile.php","booking.php"])) echo 'class="active"'; ?> data-en="Professionals" data-ar="المحترفون">Professionals</a>
                <a href="about.php" <?php if($eh_page=="about.php") echo 'class="active"'; ?> data-en="About" data-ar="من نحن">About</a>
                <?php if (is_logged_in() && $eh_dashboard !== ''): ?>
                    <a href="<?php echo e($eh_dashboard); ?>" <?php if($eh_page==$eh_dashboard) echo 'class="active"'; ?> data-en="Dashboard" data-ar="لوحة التحكم">Dashboard</a>
                <?php endif; ?>
            </div>

            <div class="eh-actions">

                <button type="button" id="langBtn" class="eh-lang" aria-label="Language">
                    <span class="on">EN</span><span>عربي</span>
                </button>

                <?php if (is_logged_in()): ?>
                    <span class="eh-user">
                        <span class="eh-avatar" aria-hidden="true"><?php echo e($eh_initial); ?></span>
                        <?php echo e($_SESSION['name']); ?>
                    </span>
                    <a class="eh-btn eh-btn-outline" href="logout.php" data-en="Logout" data-ar="تسجيل الخروج">Logout</a>
                <?php else: ?>
                    <button type="button" class="eh-btn eh-btn-outline" data-open="loginModal"
                            data-en="My Account" data-ar="حسابي">My Account</button>

                    <button type="button" class="eh-btn eh-btn-gold" data-open="registerModal"
                            data-en="Create Account" data-ar="إنشاء حساب">Create Account</button>
                <?php endif; ?>

            </div>
        </div>
    </div>
</header>

<?php if (!is_logged_in()): ?>

    <div class="eh-modal" id="loginModal" aria-hidden="true">
        <div class="eh-box" role="dialog" aria-modal="true">
            <button class="eh-close" data-close aria-label="Close" data-aria-en="Close" data-aria-ar="إغلاق">&times;</button>
            <h2 data-en="Welcome back" data-ar="أهلاً بعودتك">Welcome back</h2>
            <form action="login.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['login_csrf'] ?? ''); ?>">

                <label data-en="Email" data-ar="البريد الإلكتروني">Email</label>
                <input type="email" name="email" autocomplete="email" required>
                <label data-en="Password" data-ar="كلمة المرور">Password</label>
                <input type="password" name="password" autocomplete="current-password" required>
                <button type="submit" class="eh-btn eh-btn-gold eh-full" data-en="Login" data-ar="تسجيل الدخول">Login</button>
            </form>
            <p class="eh-switch">
                <span data-en="No account yet?" data-ar="ما عندك حساب؟">No account yet?</span>
                <a href="#" data-open="registerModal" data-en="Create Account" data-ar="إنشاء حساب">Create Account</a>
            </p>
        </div>
    </div>

    <div class="eh-modal" id="registerModal" aria-hidden="true">
        <div class="eh-box" role="dialog" aria-modal="true">
            <button class="eh-close" data-close aria-label="Close" data-aria-en="Close" data-aria-ar="إغلاق">&times;</button>
            <h2 data-en="Create your account" data-ar="أنشئ حسابك">Create your account</h2>
            <form action="register.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['register_csrf'] ?? ''); ?>">

                <label data-en="Full name" data-ar="الاسم الكامل">Full name</label>
                <input type="text" name="name" autocomplete="name" required>

                <label data-en="Email" data-ar="البريد الإلكتروني">Email</label>
                <input type="email" name="email" autocomplete="email" required>

                <label data-en="Password" data-ar="كلمة المرور">Password</label>
                <input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>

                <label data-en="Confirm Password" data-ar="تأكيد كلمة المرور">Confirm Password</label>
                <input type="password" name="confirm_password" minlength="8" maxlength="72" autocomplete="new-password" required>

                <label data-en="Account Type" data-ar="نوع الحساب">Account Type</label>
                <select name="role" required>
                    <option value="" data-en="Choose account type" data-ar="اختر نوع الحساب">Choose account type</option>
                    <option value="client" data-en="Customer (books services)" data-ar="زبون (يحجز الخدمات)">Customer (books services)</option>
                    <option value="provider" data-en="Service Provider" data-ar="مقدّم خدمة">Service Provider</option>
                </select>

                <button type="submit" class="eh-btn eh-btn-gold eh-full" data-en="Create Account" data-ar="إنشاء حساب">Create Account</button>
            </form>
            <p class="eh-switch">
                <span data-en="Already have an account?" data-ar="عندك حساب؟">Already have an account?</span>
                <a href="#" data-open="loginModal" data-en="Login" data-ar="تسجيل الدخول">Login</a>
            </p>
        </div>
    </div>

<?php endif; ?>

<script>
    /* ننتظر لحد ما الصفحة كلها تتحمّل، عشان الكود يلاقي كل العناصر اللي عليها data-ar */
    document.addEventListener('DOMContentLoaded', function () {
        var html = document.documentElement;

        /* احفظ النص الإنجليزي الأصلي لأي عنصر عنده data-ar بدون data-en */
        document.querySelectorAll('[data-ar]').forEach(function (el) {
            if (!el.hasAttribute('data-en')) el.setAttribute('data-en', el.innerHTML);
        });

        function setLang(lang) {
            html.lang = lang;
            html.dir = lang === 'ar' ? 'rtl' : 'ltr';

            document.querySelectorAll('[data-ar]').forEach(function (el) {
                el.innerHTML = el.getAttribute('data-' + lang);
            });
            document.querySelectorAll('[data-ph-ar]').forEach(function (el) {
                el.placeholder = el.getAttribute('data-ph-' + lang);
            });
            document.querySelectorAll('[data-aria-ar]').forEach(function (el) {
                el.setAttribute('aria-label', el.getAttribute('data-aria-' + lang));
            });

            var spans = document.querySelectorAll('#langBtn span');
            spans[0].classList.toggle('on', lang === 'en');
            spans[1].classList.toggle('on', lang === 'ar');
            try { localStorage.setItem('eh_lang', lang); } catch (e) {}
        }

        document.getElementById('langBtn').addEventListener('click', function () {
            setLang(html.lang === 'ar' ? 'en' : 'ar');
        });

        var saved = 'en';
        try { saved = localStorage.getItem('eh_lang') || 'en'; } catch (e) {}
        setLang(saved);

        /* ظل خفيف للهيدر عند التمرير */
        var header = document.getElementById('ehHeader');
        function onScroll() { header.classList.toggle('scrolled', window.scrollY > 8); }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();

        /* قائمة الموبايل */
        var burger = document.getElementById('ehBurger');
        var menu = document.getElementById('ehMenu');
        function setMenu(open) {
            menu.classList.toggle('open', open);
            burger.classList.toggle('open', open);
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        burger.addEventListener('click', function () {
            setMenu(!menu.classList.contains('open'));
        });
        menu.querySelectorAll('.eh-nav a').forEach(function (a) {
            a.addEventListener('click', function () { setMenu(false); });
        });
        window.addEventListener('resize', function () {
            if (window.innerWidth > 960) setMenu(false);
        });

        /* النوافذ المنبثقة (تسجيل الدخول / إنشاء حساب) */
        var regForm = document.querySelector('#registerModal form');
        if (regForm) {
            /* تأكيد كلمة المرور */
            regForm.addEventListener('submit', function (e) {
                var pw = regForm.elements['password'].value;
                var cf = regForm.elements['confirm_password'];
                if (pw !== cf.value) {
                    e.preventDefault();
                    cf.setCustomValidity(html.lang === 'ar' ? 'كلمتا المرور غير متطابقتين' : 'Passwords do not match');
                    cf.reportValidity();
                }
            });
            regForm.elements['confirm_password'].addEventListener('input', function () {
                this.setCustomValidity('');
            });
        }

        function closeAll() {
            document.querySelectorAll('.eh-modal').forEach(function (m) { m.classList.remove('open'); });
        }
        document.querySelectorAll('[data-open]').forEach(function (b) {
            b.addEventListener('click', function (e) {
                e.preventDefault();
                closeAll();
                setMenu(false);
                document.getElementById(b.dataset.open).classList.add('open');
            });
        });
        document.querySelectorAll('[data-close]').forEach(function (b) {
            b.addEventListener('click', closeAll);
        });
        document.querySelectorAll('.eh-modal').forEach(function (m) {
            m.addEventListener('click', function (e) { if (e.target === m) closeAll(); });
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(); });
    });
</script>