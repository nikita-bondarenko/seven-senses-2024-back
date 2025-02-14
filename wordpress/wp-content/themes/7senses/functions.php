<?php

/*
 * Подключение ститлей и скриптов
 */

 add_action('wp_enqueue_scripts', 'senses_scripts');
 function senses_scripts()
 {
     wp_enqueue_script('main', get_template_directory_uri() . '/main.js', array(), '1.0.0', true);
 }
# Добавляет SVG в список разрешенных для загрузки файлов.
add_filter( 'upload_mimes', 'svg_upload_allow' );

function svg_upload_allow( $mimes ) {
	$mimes['svg']  = 'image/svg+xml';

	return $mimes;
}

// добавляем несколько меню

function senses_menus() {

    $locations = array(
		'header_menu' => __('Меню в шапке', 'senses'),
		'footer_menu' => __('Меню в подвале', 'senses')
        ) ;
	register_nav_menus( $locations);
}

add_action( 'init', 'senses_menus' );

add_filter( 'wp_check_filetype_and_ext', 'fix_svg_mime_type', 10, 5 );

# Исправление MIME типа для SVG файлов.
function fix_svg_mime_type( $data, $file, $filename, $mimes, $real_mime = '' ){

	// WP 5.1 +
	if( version_compare( $GLOBALS['wp_version'], '5.1.0', '>=' ) ){
		$dosvg = in_array( $real_mime, [ 'image/svg', 'image/svg+xml' ] );
	}
	else {
		$dosvg = ( '.svg' === strtolower( substr( $filename, -4 ) ) );
	}

	// mime тип был обнулен, поправим его
	// а также проверим право пользователя
	if( $dosvg ){

		// разрешим
		if( current_user_can('manage_options') ){

			$data['ext']  = 'svg';
			$data['type'] = 'image/svg+xml';
		}
		// запретим
		else {
			$data['ext']  = false;
			$data['type'] = false;
		}

	}

	return $data;
}



// отменяем создание копий загружаемых картинок


add_filter( 'intermediate_image_sizes', 'delete_intermediate_image_sizes' );

function delete_intermediate_image_sizes( $sizes ){

	// размеры которые нужно удалить
	return array_diff( $sizes, [
        'thumbnail',
        'medium',
		'medium_large',
		'large',
		'1536x1536',
		'2048x2048',
	] );
}


// if( function_exists('acf_add_options_page') ) {
	
// 	acf_add_options_page(array(
// 		'page_title' 	=> 'Тема (общие настройки)',
// 		'menu_title'	=> 'Настройки темы',
// 		'menu_slug' 	=> 'theme-general-settings',
// 		'capability'	=> 'edit_posts',
// 		'redirect'		=> false
// 	));


// }

// Change the menu item labels
function change_post_menu_label() {
	global $menu;
	global $submenu;
	$menu[5][0] = 'Блог';
	$submenu['edit.php'][5][0] = 'Блог';
	$submenu['edit.php'][10][0] = 'Добавить статью';
	$submenu['edit.php'][15][0] = 'Рубрики блога'; // Change name for categories
	$submenu['edit.php'][16][0] = 'Метки'; // Change name for tags
	echo '';
}
add_action( 'admin_menu', 'change_post_menu_label' );
 
// Change the post object labels
function change_post_object_label() {
	global $wp_post_types;
	$labels = &$wp_post_types['post']->labels;
	$labels->name = 'Блог';
	$labels->singular_name = 'Статья';
	$labels->add_new = 'Добавить статью';
	$labels->add_new_item = 'Добавить статью';
	$labels->edit_item = 'Редактировать статью';
	$labels->new_item = 'Статья';
	$labels->view_item = 'Открыть статью';
	$labels->search_items = 'Искать статью';
	$labels->not_found = 'Статья не найдена';
	$labels->not_found_in_trash = 'Статья не найдена в корзине';
}
add_action( 'init', 'change_post_object_label' );