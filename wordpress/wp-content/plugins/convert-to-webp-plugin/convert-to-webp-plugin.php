<?php
/**
 * Plugin Name: Convert to WebP (Remove Original)
 * Description: Автоматически конвертирует загружаемые изображения в WebP и удаляет оригинал (исключая SVG).
 * Version: 1.0
 * Author: Your Name
 */

if ( ! defined('ABSPATH') ) {
    exit; // Защита от прямого доступа
}

/**
 * 1) Убедимся, что WordPress поддерживает webp через GD или Imagick.
 *    Если Imagick не умеет webp, попробуем использовать GD.
 *    Можно принудительно прописать: define( 'WP_IMAGE_EDITORS', array('WP_Image_Editor_GD') );
 */
add_action('plugins_loaded', 'ctwp_ensure_webp_editor_support');
function ctwp_ensure_webp_editor_support() {
    // Если нужно насильно включить GD (вдруг Imagick не поддерживает webp):
    // define('WP_IMAGE_EDITORS', array('WP_Image_Editor_GD'));
}

/**
 * 2) На этапе wp_generate_attachment_metadata будем перехватывать файл.
 *    - Проверяем, не svg ли
 *    - Если не svg, конвертируем в webp
 *    - Удаляем оригинал
 *    - Обновляем пути в метаданных
 */
add_filter('wp_generate_attachment_metadata', 'ctwp_convert_to_webp_and_remove_original', 10, 2);
function ctwp_convert_to_webp_and_remove_original($metadata, $attachment_id) {

    // 2.1) Получаем физический путь к файлу
    $file_path = get_attached_file($attachment_id);
    if ( ! file_exists($file_path) ) {
        return $metadata; // нет файла — выход
    }

    // 2.2) Проверим расширение (если это svg, пропускаем)
    $ext = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
    if ($ext === 'svg') {
        return $metadata; 
    }

    // 2.3) Пробуем открыть редактор (WP_Image_Editor — GD или Imagick)
    $editor = wp_get_image_editor($file_path);
    if ( is_wp_error($editor) ) {
        return $metadata; // не смогли открыть
    }

    // 2.4) Получаем исходные размеры
    $size = $editor->get_size();
    $orig_width  = $size['width'];
    $orig_height = $size['height'];

    // 2.5) Настройка качества (80% - обычно достаточно для webp)
    $editor->set_quality(80);

    // 2.6) Сформируем новый путь, заменив расширение на .webp
    //      например, uploads/2023/08/image.jpg => uploads/2023/08/image.webp
    $webp_path = ctwp_generate_webp_filename($file_path);

    // 2.7) Сохраняем в webp
    $saved = $editor->save($webp_path, 'image/webp');
    if ( is_wp_error($saved) ) {
        return $metadata; // ошибка при сохранении
    }

    // 2.8) Удаляем оригинал
    @unlink($file_path);

    // 2.9) Обновляем запись attachment, чтобы указывала на webp
    //      т.е. меняем 'file' в $metadata, а также в _wp_attached_file
    //      и сбрасываем sizes (ведь они были сгенерированы для jpg)
    $upload_dir = wp_upload_dir();
    $relative_path = str_replace($upload_dir['basedir'] . '/', '', $webp_path);

    // Меняем основное поле 'file' в метаданных
    $metadata['file'] = $relative_path;
    // Обновим также размеры на новые
    $metadata['width']  = $orig_width;
    $metadata['height'] = $orig_height;
    // Сбрасываем sizes или пересоздаём заново (по желанию)
    if ( isset($metadata['sizes']) ) {
        unset($metadata['sizes']);
    }

    // Запишем новый путь в базу, чтобы attachment знал о своём файле
    update_attached_file($attachment_id, $relative_path);

    // Вернём обновлённые метаданные
    return $metadata;
}

/**
 * 3) Функция для генерации .webp пути
 */
function ctwp_generate_webp_filename($original_path) {
    $info = pathinfo($original_path);
    // формируем uploads/2023/08/image.webp
    return $info['dirname'] . '/' . $info['filename'] . '.webp';
}
