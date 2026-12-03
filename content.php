<?php

require_once __DIR__ . '/config.php';

// Load page content from database
function load_page_content(string $page): array
{
    $stmt = db()->prepare("
        SELECT content_key, content_en, content_ar
        FROM site_content
        WHERE page_name = ?
    ");

    $stmt->execute([$page]);

    $content = [];

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {

        $content[$row['content_key']] = [
            'en' => $row['content_en'],
            'ar' => $row['content_ar']
        ];

    }

    return $content;
}

// Allow only safe formatting tags
function safe_content_html(string $value): string
{
    $value = htmlspecialchars(
        $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    return strtr($value, [
        '&lt;em&gt;' => '<em>',
        '&lt;/em&gt;' => '</em>',
        '&lt;br&gt;' => '<br>',
        '&lt;br/&gt;' => '<br>',
        '&lt;br /&gt;' => '<br>'
    ]);
}

// Get content for a specific language
function content_value(
    array $content,
    string $key,
    string $language = 'en',
    string $fallback = ''
): string
{
    return $content[$key][$language] ?? $fallback;
}

// Display safe English content
function content_en(
    array $content,
    string $key,
    string $fallback = ''
): string
{
    return safe_content_html(
        content_value($content, $key, 'en', $fallback)
    );
}

// Display safe Arabic content inside data-ar
function content_ar(
    array $content,
    string $key,
    string $fallback = ''
): string
{
    return htmlspecialchars(
        safe_content_html(
            content_value($content, $key, 'ar', $fallback)
        ),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}
