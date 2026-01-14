<?php
/**
 * Парсинг HTML файлов индустрий и обновление контента на сервере
 * Этот скрипт должен быть запущен на сервере после загрузки HTML файлов
 */

define('WP_USE_THEMES', false);
require_once('wp-load.php');

header('Content-Type: text/plain; charset=utf-8');

echo "=== Парсинг и обновление контента индустрий ===\n\n";

// Путь к HTML файлам на сервере (временная папка)
$html_dir = ABSPATH . 'temp-industries/';

// Маппинг slug индустрий к файлам
$industries_map = array(
    'retail' => 'retail.html',
    'fmcg-food' => 'fmcg-food.html',
    'logistics' => 'logistics.html',
    'pharmaceuticals' => 'pharmaceuticals.html',
    'automotive' => 'automotive.html',
    'rubber-plastics' => 'rubber-plastics.html',
);

foreach ($industries_map as $slug => $filename) {
    $html_file = $html_dir . $filename;
    
    if (!file_exists($html_file)) {
        echo "✗ Файл не найден: $html_file\n";
        continue;
    }
    
    // Находим пост по slug
    $post = get_page_by_path($slug, OBJECT, 'industry');
    
    if (!$post) {
        echo "✗ Пост не найден: $slug\n";
        continue;
    }
    
    echo "Обработка: {$post->post_title} (ID: {$post->ID})\n";
    
    // Читаем HTML файл
    $html_content = file_get_contents($html_file);
    
    // Парсим HTML
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $dom->loadHTML(mb_convert_encoding($html_content, 'HTML-ENTITIES', 'UTF-8'));
    $xpath = new DOMXPath($dom);
    
    // Извлекаем секции
    $full_content = '';
    
    // Challenges Section
    $challenges_section = null;
    $sections = $xpath->query("//section");
    foreach ($sections as $section) {
        $section_text = $section->textContent;
        if (strpos($section_text, 'Challenges in') !== false || strpos($section_text, 'Challenges') !== false) {
            $challenges_section = $section;
            break;
        }
    }
    
    if ($challenges_section) {
        $challenges_html = $dom->saveHTML($challenges_section);
        $full_content .= $challenges_html . "\n";
    }
    
    // Solutions Section
    $solutions_section = null;
    foreach ($sections as $section) {
        $section_text = $section->textContent;
        if (strpos($section_text, 'Our Solutions') !== false || strpos($section_text, 'Solutions for') !== false) {
            $solutions_section = $section;
            break;
        }
    }
    
    if ($solutions_section) {
        $solutions_html = $dom->saveHTML($solutions_section);
        $full_content .= $solutions_html . "\n";
    }
    
    // Benefits Section
    $benefits_section = null;
    foreach ($sections as $section) {
        $section_text = $section->textContent;
        if (strpos($section_text, 'Why Automate') !== false || strpos($section_text, 'Benefits') !== false) {
            $benefits_section = $section;
            break;
        }
    }
    
    if ($benefits_section) {
        $benefits_html = $dom->saveHTML($benefits_section);
        $full_content .= $benefits_html . "\n";
    }
    
    // Обновляем контент поста
    if (!empty($full_content)) {
        // Заменяем относительные пути на абсолютные
        $full_content = str_replace('../solutions/', home_url('/solutions/'), $full_content);
        $full_content = str_replace('../contact.html', home_url('/contact/'), $full_content);
        $full_content = str_replace('../../assets/', home_url('/wp-content/themes/baztit-robotics-theme/assets/'), $full_content);
        
        // Обновляем пост
        wp_update_post(array(
            'ID' => $post->ID,
            'post_content' => $full_content,
        ));
        
        echo "✓ Контент обновлен\n";
    } else {
        echo "⚠ Контент не найден\n";
    }
    
    echo "\n";
}

echo "=== Готово ===\n";

