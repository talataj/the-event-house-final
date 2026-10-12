<?php
// بيانات المحترفين - مصدر واحد تستخدمه الصفحتان:
// professionals.php (القائمة) و professional-profile.php (الملف)

$professionals = [
    'arkan' => [
        'service'     => 'photography',
        'image'       => 'images/photography.png',
        'service_en'  => 'Photography & Event Coverage',
        'service_ar'  => 'التصوير وتغطية الفعاليات',
        'name_en'     => 'Arkan Photography',
        'name_ar'     => 'أركان للتصوير',
        'desc_en'     => 'Capture special moments at weddings and other celebrations.',
        'desc_ar'     => 'التقط اللحظات الخاصة في حفلات الزفاف والاحتفالات الأخرى.',
    ],
    'darwazeh' => [
        'service'     => 'photography',
        'image'       => 'images/darwazeh.jpeg',
        'service_en'  => 'Weddings, Engagements & Promo Videos',
        'service_ar'  => 'تصوير الأعراس والخطوبات وصناعة البرومو',
        'name_en'     => 'Studio Darwazeh',
        'name_ar'     => 'ستوديو دروزة',
        'location_en' => 'Nablus, Palestine',
        'location_ar' => 'نابلس، فلسطين',
        'desc_en'     => 'Specialized in wedding and engagement photography and promo video production.',
        'desc_ar'     => 'مختص بتصوير الأعراس والخطوبات وصناعة فيديوهات البرومو.',
    ],
    'faten' => [
        'service'     => 'photography',
        'image'       => 'images/faten.jpeg',
        'service_en'  => 'Event Photography',
        'service_ar'  => 'تصوير المناسبات',
        'name_en'     => 'Faten Video Production',
        'name_ar'     => 'استوديو فاتن',
        'location_en' => 'Nablus, Palestine',
        'location_ar' => 'نابلس، فلسطين',
        'desc_en'     => 'Specialized in photographing events of all kinds.',
        'desc_ar'     => 'مختصة بتصوير المناسبات بمختلف أنواعها.',
    ],
    'm92' => [
        'service'     => 'photography',
        'image'       => 'images/m92.jpeg',
        'service_en'  => 'Party & Concert Photography',
        'service_ar'  => 'تصوير الحفلات',
        'name_en'     => 'Studio M92',
        'name_ar'     => 'ستوديو M92',
        'location_en' => 'Ramallah, Palestine',
        'location_ar' => 'رام الله، فلسطين',
        'desc_en'     => 'Specialized in photographing parties and live events.',
        'desc_ar'     => 'مختص بتصوير الحفلات.',
    ],
    'lotus' => [
        'service'     => 'planning',
        'image'       => 'images/planning.png',
        'service_en'  => 'Event Planning',
        'service_ar'  => 'تنظيم الفعاليات',
        'name_en'     => 'LOTUS Events',
        'name_ar'     => 'لوتس للفعاليات',
        'desc_en'     => 'Get help planning and organizing your event from start to finish.',
        'desc_ar'     => 'احصل على مساعدة في تخطيط وتنظيم مناسبتك من البداية للنهاية.',
    ],
    'afandi' => [
        'service'     => 'music',
        'image'       => 'images/music.png',
        'service_en'  => 'Wedding & Event Entertainment',
        'service_ar'  => 'ترفيه الأعراس والفعاليات',
        'name_en'     => 'Afandi Band Group',
        'name_ar'     => 'فرقة أفندي',
        'desc_en'     => 'Enjoy live music and entertainment for your special occasion.',
        'desc_ar'     => 'استمتع بالموسيقى الحية والترفيه لمناسبتك الخاصة.',
    ],
    'dina' => [
        'service'     => 'decoration',
        'image'       => 'images/event-hero.png',
        'service_en'  => 'Decoration & Floral Styling',
        'service_ar'  => 'الديكور وتنسيق الزهور',
        'name_en'     => 'Dina Events',
        'name_ar'     => 'دينا للفعاليات',
        'location_en' => 'Ramallah & Nablus, Palestine',
        'location_ar' => 'رام الله ونابلس، فلسطين',
        'desc_en'     => 'Floral arrangements, tablescapes and event styling for weddings and celebrations.',
        'desc_ar'     => 'تنسيق الزهور وطاولات الضيافة وتصميم المناسبات للأعراس والاحتفالات.',
        'website'     => 'https://dinaevents.com/',
    ],
    'opal' => [
        'service'     => 'catering',
        'image'       => 'images/catering.png',
        'service_en'  => 'Catering',
        'service_ar'  => 'الضيافة',
        'name_en'     => 'OPAL Catering & Event',
        'name_ar'     => 'أوبال للضيافة والفعاليات',
        'location_en' => 'Bethlehem & Ramallah, Palestine',
        'location_ar' => 'بيت لحم ورام الله، فلسطين',
        'desc_en'     => 'Catering and event planning services with offices in Bethlehem and Ramallah.',
        'desc_ar'     => 'خدمات الضيافة وتنظيم الفعاليات مع مكاتب في بيت لحم ورام الله.',
    ],
];

// دالة مختصرة للطباعة الآمنة
if (!function_exists('esc')) {
    function esc($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }
}