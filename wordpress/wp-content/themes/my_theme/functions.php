<?php

if (!function_exists('testing_setup')) {
    function testing_setup()
    {
        // динамическое лого 
        add_theme_support('custom-logo', [
      
            'flex-width' => true,
            'flex-height' => true,
            'header-text' => '',
            'unlink-homepage-logo' => false, // WP 5.5
        ]);
        // динамический title
        add_theme_support('title-tag');
        // добавляем поле для картинки в постах

        add_theme_support( 'post-thumbnails' );
    };

    add_action('after_setup_theme', 'testing_setup');
}




/*
 * Подключение ститлей и скриптов
 */

add_action('wp_enqueue_scripts', 'testing_scripts');
function testing_scripts()
{
    wp_enqueue_style('main', get_stylesheet_uri());
    wp_enqueue_style('normalize', get_template_directory_uri() . '/css/normalize.css', array(), '1.0.0');
    wp_enqueue_style('font', get_template_directory_uri() . '/css/fonts.css', array(), '1.0.1');
    wp_enqueue_style('testing', get_template_directory_uri() . '/css/main.css', array('main', 'normalize', 'font'), '1.0.0');

   

    wp_enqueue_script('lib', get_template_directory_uri() . '/js/libs.min.js', array(), '1.0.0', true);
    wp_enqueue_script('main', get_template_directory_uri() . '/js/main.js', array('lib'), '1.0.0', true);
    wp_enqueue_script('curses', get_template_directory_uri() . '/js/curses.js', array('lib'), '1.0.0', true);

    if (is_page(70)){ 
        wp_enqueue_style('fancybox', get_template_directory_uri() . '/assets/lib/fancybox.css', array(), '1.0.0');
        wp_enqueue_style('main-manual', get_template_directory_uri() . '/assets/css/main.css', array('fancybox'), '1.0.0');
      
        wp_enqueue_script('jquery', get_template_directory_uri() . '/assets/lib/jquery-3.6.0.min.js', array(), '1.0.0', true);
        wp_enqueue_script('fancybox', get_template_directory_uri() . '/assets/lib/fancybox.js', array('jquery'), '1.0.0', true);
        wp_enqueue_script('manual-main', get_template_directory_uri() . '/assets/js/main.js', array('fancybox'), '1.0.0', true);

        
    }

}



# Добавляет SVG в список разрешенных для загрузки файлов.
add_filter( 'upload_mimes', 'svg_upload_allow' );

function svg_upload_allow( $mimes ) {
	$mimes['svg']  = 'image/svg+xml';

	return $mimes;
}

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


// меняем селектор у ссылки логотипа
add_filter( 'get_custom_logo', 'change_logo_class' );

function change_logo_class( $html ) {

    // $html = str_replace( 'custom-logo', 'your-custom-class', $html );
    $html = str_replace( 'custom-logo-link', 'header_flex_logo site_logo', $html );

    return $html;
}

// добавляем несколько меню

function testing_menus() {

    $locations = array(
		'header_menu' => __('Меню в шапке', 'testing'),
		'footer_menu' => __('Меню в подвале', 'testing')
        ) ;
	register_nav_menus( $locations);
}

add_action( 'init', 'testing_menus' );

// кастомный класс для элементов меню в шапке

add_filter('nav_menu_css_class', 'custom_nav_menu_css_class', 10, 1);

function custom_nav_menu_css_class($class) {
    $class[] = '';
    return $class;
}

add_filter('nav_menu_link_attributes', 'custom_nav_menu_link_attributes', 10, 1);

function custom_nav_menu_link_attributes($attrs) {
    if (str_contains($attrs['href'], '#') && is_page(68)) {
        $attrs['class'] =  'header_a js_scroll';

    } else {
        $attrs['class'] = 'header_a';
    };
    return $attrs;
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

// удаляет заголовок h2 в пагинации

add_filter('navigation_markup_template', 'my_navigation_template', 10, 2 );
function my_navigation_template( $template, $class ){
	/*
	Вид базового шаблона:
	<nav class="navigation %1$s" role="navigation">
		<h2 class="screen-reader-text">%2$s</h2>
		<div class="nav-links">%3$s</div>
	</nav>
	*/

	return '
	<nav class="navigation %1$s" role="navigation">
		<div class="nav-links">%3$s</div>
	</nav>
	';
}

// регистрация виджетов

function testing_widgets_init() {
register_sidebar(array(
    'name'          => esc_html__(__('Сайдбар блога'), 'testing' ),
    'id'            => "sidebar-blog",
    'before_widget' => '<section id="%1$s" class="sidebar-widget %2$s">',
    'after_widget'  => "</section>\n",
    'before_title'  => '<h5 class="widgettitle">',
    'after_title'   => "</h5>\n",
)); 
};

add_action('widgets_init', 'testing_widgets_init');