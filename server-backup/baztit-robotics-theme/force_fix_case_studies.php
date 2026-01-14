<?php
/**
 * Принудительное исправление редирект-петли для Case Studies
 */

define('WP_USE_THEMES', false);
require_once('wp-load.php');

header('Content-Type: text/plain; charset=utf-8');

echo "=== Принудительное исправление Case Studies ===\n\n";

// Обновляем настройки CPT case_study напрямую в БД
global $wpdb;

// Удаляем старые rewrite rules
delete_option('rewrite_rules');

// Обновляем настройки CPT
$post_type_args = array(
    'has_archive' => false,
);

// Регистрируем CPT заново с правильными настройками
register_post_type('case_study', array(
    'public' => true,
    'publicly_queryable' => true,
    'show_ui' => true,
    'show_in_menu' => true,
    'query_var' => true,
    'rewrite' => array(
        'slug' => 'case-studies',
        'with_front' => false,
        'feeds' => true,
        'pages' => true,
    ),
    'has_archive' => false, // ВАЖНО: отключаем архив
    'capability_type' => 'post',
    'hierarchical' => false,
));

// Очищаем rewrite rules
flush_rewrite_rules(true);

echo "✓ Rewrite rules очищены\n";

// Проверяем страницу Case Studies
$case_studies_page = get_page_by_path('case-studies');
if ($case_studies_page) {
    echo "✓ Страница Case Studies найдена (ID: {$case_studies_page->ID})\n";
    
    // Убеждаемся, что используется правильный шаблон
    update_post_meta($case_studies_page->ID, '_wp_page_template', 'page-case-studies.php');
    echo "✓ Шаблон установлен: page-case-studies.php\n";
} else {
    echo "✗ Страница Case Studies не найдена\n";
}

echo "\n=== Готово ===\n";

