<?php
/* --------------------------------------------------
   Shared config (session, db(), e(), require_role())
-------------------------------------------------- */

require_once __DIR__ . '/config.php';


/* --------------------------------------------------
   Default texts: [English, Arabic]
   Used only when a text is missing from the database.
   Missing texts are added to site_content automatically,
   so the admin can edit them from admineditcontent.php.
-------------------------------------------------- */

function default_page_content($page)
{
    $all = [

        'home' => [
            'hero_eyebrow' => ['Local event professionals', 'محترفو مناسبات محليون'],
            'hero_title' => ['Celebrate <em>beautifully</em>,<br>without the stress', 'احتفل <em>بأناقة</em>،<br>بدون عناء'],
            'hero_description' => [
                'Discover photographers, DJs, decorators, caterers and planners ready to make your event unforgettable.',
                'اكتشف المصورين ومنسقي الموسيقى والديكور والضيافة ومنظمي الفعاليات الجاهزين لجعل مناسبتك لا تُنسى.'
            ],
            'hero_button' => ['Explore Services', 'استكشف الخدمات'],
            'visual_caption' => ['Moments worth celebrating', 'لحظات تستحق الاحتفال'],
            'services_kicker' => ['What we offer', 'ما نقدمه'],
            'services_title' => ['Services for every <em>celebration</em>', 'خدمات لكل <em>مناسبة</em>'],
            'services_description' => [
                'From photography to catering, find everything your event needs in one place.',
                'من التصوير إلى الضيافة، اعثر على كل ما تحتاجه مناسبتك في مكان واحد.'
            ],
            'professionals_kicker' => ['Featured professionals', 'محترفون مميزون'],
            'professionals_title' => ['Trusted local <em>professionals</em>', 'محترفون محليون <em>موثوقون</em>'],
            'professionals_description' => [
                'Meet the people who bring celebrations to life.',
                'تعرّف على الأشخاص الذين يصنعون المناسبات.'
            ],
            'how_kicker' => ['How it works', 'كيف يعمل الموقع'],
            'how_title' => ['From idea to <em>booking</em> in three steps', 'من الفكرة إلى <em>الحجز</em> في ثلاث خطوات'],
        ],

        'services' => [
            'services_kicker' => ['Our services', 'خدماتنا'],
            'services_title' => ['Everything your <em>event</em> needs', 'كل ما تحتاجه <em>مناسبتك</em>'],
            'services_description' => [
                'Choose a category and discover local professionals.',
                'اختر فئة واكتشف المحترفين المحليين.'
            ],
            'photography_title' => ['Photography', 'التصوير'],
            'music_title' => ['DJ & Music', 'دي جي وموسيقى'],
            'decoration_title' => ['Decoration', 'الديكور'],
            'catering_title' => ['Catering', 'الضيافة'],
            'planning_title' => ['Event Planning', 'تنظيم الفعاليات'],
            'explore_button' => ['Explore', 'استكشف'],
        ],

        'contact' => [
            'intro_kicker' => ['Contact', 'اتصل بنا'],
            'intro_title' => ['Get in touch', 'تواصل معنا'],
            'intro_description' => [
                'Have a question or suggestion? We would love to hear from you.',
                'هل لديك سؤال أو اقتراح؟ يسعدنا أن نسمع منك.'
            ],
            'help_title' => ['How can we help?', 'كيف يمكننا مساعدتك؟'],
            'help_description' => [
                'Browse our professionals or send us a message and our team will reply.',
                'تصفّح المحترفين لدينا أو أرسل لنا رسالة وسيرد عليك فريقنا.'
            ],
            'professionals_button' => ['Browse Professionals', 'تصفّح المحترفين'],
            'form_title' => ['Send us a message', 'أرسل لنا رسالة'],
        ],

    ];

    return $all[$page] ?? [];
}


/* --------------------------------------------------
   Load content for a page.
   Returns: [ 'key' => ['en' => '...', 'ar' => '...'] ]
-------------------------------------------------- */

function load_page_content($page)
{
    $page = (string) $page;
    $defaults = default_page_content($page);
    $content = [];

    try {

        $stmt = db()->prepare(
            "SELECT content_key, content_en, content_ar
             FROM site_content
             WHERE page_name = ?"
        );

        $stmt->execute([$page]);

        foreach ($stmt->fetchAll() as $row) {
            $content[$row['content_key']] = [
                'en' => (string) $row['content_en'],
                'ar' => (string) $row['content_ar']
            ];
        }

        // Add any missing default texts to the database
        $missing = array_diff_key($defaults, $content);

        if ($missing) {

            $insert = db()->prepare(
                "INSERT INTO site_content
                 (page_name, content_key, content_en, content_ar)
                 VALUES (?, ?, ?, ?)"
            );

            foreach ($missing as $key => $pair) {

                try {
                    $insert->execute([$page, $key, $pair[0], $pair[1]]);
                } catch (PDOException $ex) {
                    error_log($ex->getMessage());
                }

                $content[$key] = ['en' => $pair[0], 'ar' => $pair[1]];
            }
        }

    } catch (PDOException $ex) {

        error_log($ex->getMessage());

        // Database problem: fall back to the defaults
        foreach ($defaults as $key => $pair) {
            if (!isset($content[$key])) {
                $content[$key] = ['en' => $pair[0], 'ar' => $pair[1]];
            }
        }
    }

    return $content;
}


/* --------------------------------------------------
   Read one value.
   English: allows only <em> and <br> (as the editor says).
   Arabic: same tags, escaped so it fits inside data-ar="...".
-------------------------------------------------- */

function content_en($content, $key)
{
    return strip_tags((string) ($content[$key]['en'] ?? ''), '<em><br>');
}

function content_ar($content, $key)
{
    return e(strip_tags((string) ($content[$key]['ar'] ?? ''), '<em><br>'));
}