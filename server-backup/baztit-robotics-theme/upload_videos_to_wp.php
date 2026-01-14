<?php
/**
 * Загрузка видео файлов в WordPress медиатеку с сервера
 */

define('WP_USE_THEMES', false);
require_once('wp-load.php');

header('Content-Type: text/plain; charset=utf-8');

echo "=== Загрузка видео файлов в WordPress ===\n\n";

// Путь к видео файлам на сервере
$upload_dir = wp_upload_dir();
$videos_dir = $upload_dir['basedir'] . '/videos/';

if (!file_exists($videos_dir)) {
    wp_mkdir_p($videos_dir);
    echo "✓ Создана папка для видео\n";
}

$videos = array(
    'sorting.mov' => $videos_dir . 'sorting.mov',
    'sorting-2.mov' => $videos_dir . 'sorting-2.mov',
);

// Проверяем, какие видео уже загружены
$uploaded_videos = array();
$attachments = get_posts(array(
    'post_type' => 'attachment',
    'post_mime_type' => 'video',
    'posts_per_page' => -1,
));

foreach ($attachments as $attachment) {
    $filename = basename(get_attached_file($attachment->ID));
    $uploaded_videos[$filename] = $attachment->ID;
    echo "✓ Видео уже загружено: $filename (ID: {$attachment->ID})\n";
}

// Загружаем недостающие видео
foreach ($videos as $filename => $file_path) {
    if (isset($uploaded_videos[$filename])) {
        echo "✓ Видео $filename уже загружено (ID: {$uploaded_videos[$filename]})\n";
        continue;
    }
    
    if (!file_exists($file_path)) {
        echo "✗ Файл не найден: $file_path\n";
        continue;
    }
    
    // Загружаем файл в медиатеку WordPress
    $file_array = array(
        'name' => $filename,
        'tmp_name' => $file_path,
    );
    
    $attachment_id = media_handle_sideload($file_array, 0);
    
    if (is_wp_error($attachment_id)) {
        echo "✗ Ошибка загрузки $filename: " . $attachment_id->get_error_message() . "\n";
        continue;
    }
    
    echo "✓ Видео загружено: $filename (ID: $attachment_id)\n";
    $uploaded_videos[$filename] = $attachment_id;
}

echo "\n=== Результат ===\n";
foreach ($uploaded_videos as $filename => $id) {
    $url = wp_get_attachment_url($id);
    echo "$filename: ID=$id, URL=$url\n";
}

echo "\n=== Готово ===\n";

