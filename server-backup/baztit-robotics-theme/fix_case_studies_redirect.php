<?php
/**
 * Исправление редиректа для Case Studies
 */

define('WP_USE_THEMES', false);
require_once('wp-load.php');

header('Content-Type: text/plain; charset=utf-8');

echo "=== Исправление редиректа Case Studies ===\n\n";

// Проверяем страницу Case Studies
$case_studies_page = get_page_by_path('case-studies');

if (!$case_studies_page) {
    echo "✗ Страница 'case-studies' не найдена!\n";
    echo "Создаем страницу...\n";
    
    $page_id = wp_insert_post(array(
        'post_title'   => 'Case Studies',
        'post_name'    => 'case-studies',
        'post_content' => '',
        'post_status'  => 'publish',
        'post_type'    => 'page',
    ));
    
    if ($page_id) {
        echo "✓ Страница создана (ID: $page_id)\n";
        $case_studies_page = get_post($page_id);
    } else {
        echo "✗ Ошибка создания страницы\n";
        exit;
    }
} else {
    echo "✓ Страница найдена (ID: {$case_studies_page->ID})\n";
}

// Устанавливаем шаблон page-case-studies.php
$template = get_page_template_slug($case_studies_page->ID);
if ($template !== 'page-case-studies.php') {
    update_post_meta($case_studies_page->ID, '_wp_page_template', 'page-case-studies.php');
    echo "✓ Шаблон установлен: page-case-studies.php\n";
} else {
    echo "✓ Шаблон уже установлен правильно\n";
}

// Проверяем настройки CPT
echo "\n=== Проверка настроек CPT case_study ===\n";
$cpt = get_post_type_object('case_study');
if ($cpt) {
    echo "has_archive: " . ($cpt->has_archive ? 'true' : 'false') . "\n";
    echo "rewrite slug: " . ($cpt->rewrite['slug'] ?? 'N/A') . "\n";
    
    if ($cpt->has_archive) {
        echo "⚠ ВНИМАНИЕ: has_archive установлен в true! Это может вызывать конфликт.\n";
    }
} else {
    echo "✗ CPT case_study не найден\n";
}

// Очищаем rewrite rules
echo "\n=== Очистка rewrite rules ===\n";
flush_rewrite_rules(false);
echo "✓ Rewrite rules обновлены\n";

// Проверяем URL страницы
echo "\n=== Проверка URL ===\n";
$page_url = get_permalink($case_studies_page->ID);
echo "URL страницы: $page_url\n";

// Проверяем, что страница не определяется как архив
$test_query = new WP_Query(array(
    'p' => $case_studies_page->ID,
    'post_type' => 'page',
));

if ($test_query->have_posts()) {
    $test_query->the_post();
    echo "is_page(): " . (is_page() ? 'YES' : 'NO') . "\n";
    echo "is_post_type_archive('case_study'): " . (is_post_type_archive('case_study') ? 'YES' : 'NO') . "\n";
    wp_reset_postdata();
}

echo "\n=== Готово ===\n";
echo "Проверьте страницу: $page_url\n";
?>
