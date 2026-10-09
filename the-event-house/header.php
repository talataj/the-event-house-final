<?php require_once __DIR__ . "/config.php"; $eh_page = basename($_SERVER["PHP_SELF"]); ?>
<style>
    :root{
        --eh-green:#264636;
        --eh-gold:#c9a85c;
        --eh-gold-dark:#8a6d2f;
        --eh-cream:#faf6f0;
        --eh-line:#e3dccd;
    }
    body{background:var(--eh-cream)}

    .eh-header{
        max-width:1320px;margin:0 auto;padding:28px 40px;
        display:flex;align-items:center;justify-content:space-between;gap:24px;
        border-bottom:1px solid var(--eh-line);
    }
    .eh-logo{font-family:Georgia,'Times New Roman',serif;font-size:24px;color:var(--eh-green);text-decoration:none}
    .eh-nav{display:flex;align-items:center;gap:22px;flex-wrap:wrap}
    .eh-nav a{color:var(--eh-green);font-size:14px;font-weight:600;text-decoration:none;padding-bottom:3px;border-bottom:2px solid transparent;transition:.2s}
    .eh-nav a:hover,.eh-nav a.active{border-bottom-color:var(--eh-green)}

    .eh-lang{display:inline-flex;border:1px solid var(--eh-gold);border-radius:999px;background:#fff;padding:3px;cursor:pointer}
    .eh-lang span{padding:4px 12px;font-size:12px;font-weight:700;border-radius:999px;color:var(--eh-gold-dark);transition:.2s}
    .eh-lang span.on{background:var(--eh-green);color:#fff}

    .eh-btn{font:inherit;font-size:14px;font-weight:700;padding:10px 20px;border-radius:4px;cursor:pointer;transition:.2s}
    .eh-btn-outline{background:transparent;color:var(--eh-green);border:1px solid var(--eh-green)}
    .eh-btn-outline:hover{background:var(--eh-green);color:#fff}
    .eh-btn-gold{background:var(--eh-gold);color:var(--eh-green);border:1px solid var(--eh-gold)}
    .eh-btn-gold:hover{background:var(--eh-gold-dark);border-color:var(--eh-gold-dark);color:#fff}
    .eh-full{width:100%;margin-top:18px}

    .eh-modal{position:fixed;inset:0;background:rgba(38,70,54,.55);display:none;align-items:center;justify-content:center;z-index:1000;padding:20px}
    .eh-modal.open{display:flex}
    .eh-box{position:relative;background:var(--eh-cream);width:100%;max-width:400px;padding:36px 32px;border-radius:8px;max-height:90vh;overflow-y:auto;border-top:4px solid var(--eh-gold);box-shadow:0 20px 50px rgba(0,0,0,.25)}
    .eh-box h2{font-family:Georgia,serif;color:var(--eh-green);margin:0 0 20px;font-weight:400;font-size:28px}
    .eh-box label{display:block;font-size:13px;font-weight:600;color:var(--eh-green);margin:14px 0 6px}
    .eh-box input,.eh-box select{width:100%;box-sizing:border-box;padding:11px 12px;border:1px solid var(--eh-line);border-radius:4px;background:#fff;font:inherit;font-size:14px}
    .eh-box input:focus,.eh-box select:focus{outline:2px solid var(--eh-gold);border-color:var(--eh-gold)}
    .eh-close{position:absolute;top:10px;inset-inline-end:14px;background:none;border:0;font-size:28px;color:var(--eh-green);cursor:pointer}
    .eh-switch{text-align:center;font-size:13px;margin:18px 0 0;color:#555}
    .eh-switch a{color:var(--eh-gold-dark);font-weight:700;margin-inline-start:6px}

    .eh-nav a.eh-btn{display:inline-block;padding:10px 20px;border:1px solid var(--eh-green)}
    .eh-user{font-size:14px;font-weight:700;color:var(--eh-gold-dark)}
    .auth-msg{max-width:420px;margin:12px auto;padding:10px 14px;border-radius:4px;font-size:14px}
    .auth-error{background:#fbeaea;color:#8a1f1f;border:1px solid #e5b5b5}
    .auth-ok{background:#e8f2ec;color:var(--eh-green);border:1px solid #bcd6c5}
    .eh-admin{max-width:1000px;margin:40px auto;padding:0 24px;color:var(--eh-green)}
    .eh-table-wrap{overflow-x:auto}
    .eh-table{width:100%;border-collapse:collapse;background:#fff}
    .eh-table th,.eh-table td{padding:12px 14px;border-bottom:1px solid var(--eh-line);text-align:start;font-size:14px}
    .eh-table th{background:var(--eh-green);color:#fff}
    html[dir="rtl"] body{font-family:'Segoe UI',Tahoma,sans-serif}
    html[dir="rtl"] .eh-box h2{font-family:'Segoe UI',Tahoma,sans-serif;font-weight:700}

    @media(max-width:800px){
        .eh-header{flex-direction:column;padding:20px}
        .eh-nav{justify-content:center}
    }
</style>

<header class="eh-header">
    <a class="eh-logo" href="index.php" data-en="The Event House" data-ar="بيت المناسبات">The Event House</a>

    <div class="eh-nav">
        <a href="index.php" <?php if($eh_page=="index.php") echo 'class="active"'; ?> data-en="Home" data-ar="الرئيسية">Home</a>
        <a href="services.php" <?php if($eh_page=="services.php") echo 'class="active"'; ?> data-en="Services" data-ar="الخدمات">Services</a>
        <a href="professionals.php" <?php if(in_array($eh_page,["professionals.php","profile.php","booking.php"])) echo 'class="active"'; ?> data-en="Professionals" data-ar="المحترفون">Professionals</a>
        <a href="about.php" <?php if($eh_page=="about.php") echo 'class="active"'; ?> data-en="About" data-ar="من نحن">About</a>

        <button type="button" id="langBtn" class="eh-lang" aria-label="Language">
            <span class="on">EN</span><span>عربي</span>
        </button>

        <?php if (is_logged_in()): ?>
            <?php if (is_admin()): ?>
                <a href="admin.php" <?php if($eh_page=="admin.php") echo 'class="active"'; ?> data-en="Dashboard" data-ar="لوحة التحكم">Dashboard</a>
            <?php endif; ?>
            <span class="eh-user"><?php echo e($_SESSION['name']); ?></span>
            <a class="eh-btn eh-btn-outline" href="logout.php" data-en="Logout" data-ar="تسجيل الخروج">Logout</a>
        <?php else: ?>
            <button type="button" class="eh-btn eh-btn-outline" data-open="loginModal"
                    data-en="My Account" data-ar="حسابي">My Account</button>

            <button type="button" class="eh-btn eh-btn-gold" data-open="registerModal"
                    data-en="Create Account" data-ar="إنشاء حساب">Create Account</button>
        <?php endif; ?>
    </div>
</header>

<div class="eh-modal" id="loginModal" aria-hidden="true">
    <div class="eh-box" role="dialog" aria-modal="true">
        <button class="eh-close" data-close aria-label="Close" data-aria-en="Close" data-aria-ar="إغلاق">&times;</button>
        <h2 data-en="Welcome back" data-ar="أهلاً بعودتك">Welcome back</h2>
        <form action="login.php" method="post">
            <label data-en="Email" data-ar="البريد الإلكتروني">Email</label>
            <input type="email" name="email" required>
            <label data-en="Password" data-ar="كلمة المرور">Password</label>
            <input type="password" name="password" required>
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
            <label data-en="Full name" data-ar="الاسم الكامل">Full name</label>
            <input type="text" name="name" required>
            <label data-en="Email" data-ar="البريد الإلكتروني">Email</label>
            <input type="email" name="email" required>
            <label data-en="Password" data-ar="كلمة المرور">Password</label>
            <input type="password" name="password" minlength="6" autocomplete="new-password" required>
            <label data-en="Confirm Password" data-ar="تأكيد كلمة المرور">Confirm Password</label>
            <input type="password" name="confirm_password" autocomplete="new-password" required>
            <label data-en="Account Type" data-ar="نوع الحساب">Account Type</label>
            <select name="role" required>
                <option value="" data-en="Choose account type" data-ar="اختر نوع الحساب">Choose account type</option>
                <option value="client" data-en="Customer (books services)" data-ar="زبون (يحجز الخدمات)">Customer (books services)</option>
                <option value="provider" data-en="Provider" data-ar="مقدّم خدمة">Provider</option>
                <option value="admin" data-en="Admin (edit, add, delete)" data-ar="مدير (تعديل وإضافة وحذف)">Admin (edit, add, delete)</option>
            </select>
            <div id="modalAdminCode" style="display:none">
                <label data-en="Admin code" data-ar="رمز المدير">Admin code</label>
                <input type="password" name="admin_code" autocomplete="off">
            </div>
            <button type="submit" class="eh-btn eh-btn-gold eh-full" data-en="Create Account" data-ar="إنشاء حساب">Create Account</button>
        </form>
        <p class="eh-switch">
            <span data-en="Already have an account?" data-ar="عندك حساب؟">Already have an account?</span>
            <a href="#" data-open="loginModal" data-en="Login" data-ar="تسجيل الدخول">Login</a>
        </p>
    </div>
</div>

<script>
    /* مهم: ننتظر لحد ما الصفحة كلها تتحمّل، عشان الكود يلاقي كل العناصر اللي عليها data-ar */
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

        /* تأكيد كلمة المرور في نافذة إنشاء الحساب */
        var regForm = document.querySelector('#registerModal form');
        regForm.addEventListener('submit', function (e) {
            var pw = regForm.elements['password'].value;
            var cf = regForm.elements['confirm_password'];
            if (pw !== cf.value) {
                e.preventDefault();
                cf.setCustomValidity(html.lang === 'ar' ? 'كلمتا المرور غير متطابقتين' : 'Passwords do not match');
                cf.reportValidity();
            }
        });
        var modalRole = regForm.elements['role'];
        var codeBox = document.getElementById('modalAdminCode');
        modalRole.addEventListener('change', function () {
            var on = this.value === 'admin';
            codeBox.style.display = on ? 'block' : 'none';
            codeBox.querySelector('input').required = on;
        });
        regForm.elements['confirm_password'].addEventListener('input', function () {
            this.setCustomValidity('');
        });

        function closeAll() {
            document.querySelectorAll('.eh-modal').forEach(function (m) { m.classList.remove('open'); });
        }
        document.querySelectorAll('[data-open]').forEach(function (b) {
            b.addEventListener('click', function (e) {
                e.preventDefault();
                closeAll();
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