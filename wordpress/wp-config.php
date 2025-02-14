<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе установки.
 * Необязательно использовать веб-интерфейс, можно скопировать файл в "wp-config.php"
 * и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки базы данных
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры базы данных: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', '7senses' );

/** Имя пользователя базы данных */
define( 'DB_USER', '7senses' );

/** Пароль к базе данных */
define( 'DB_PASSWORD', 'kiydLZLmhFcf444F' );

/** Имя сервера базы данных */
define( 'DB_HOST', 'mysql' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

define( 'GRAPHQL_DEBUG', true );
// define( 'WP_DEBUG', true );
// define( 'WP_DEBUG_LOG', true );

define( 'WP_IMAGE_EDITORS', array( 'WP_Image_Editor_GD' ) );


define('WP_HOME', 'https://admin.7senses-preview.b-art-it.ru');
define('WP_SITEURL', 'https://admin.7senses-preview.b-art-it.ru');

define('FORCE_SSL_ADMIN', true);

if (
    isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
    $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https'
) {
    $_SERVER['HTTPS'] = 'on';
}


/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу. Можно сгенерировать их с помощью
 * {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}.
 *
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными.
 * Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         ')t+dSSmIC!r-yWUHSWABp4[)ivJ3;G_N7:>_2_nuT~)M^PTuep;dtV^ooT?b!9en' );
define( 'SECURE_AUTH_KEY',  '/Ku.IUWv=)<|V,80xiF/>4A3Hi/Kpa yyg!_T1}JYF,&-~R{qnieUL4;jAc|8B=u' );
define( 'LOGGED_IN_KEY',    'F&c:VfgZ.cD8suZlw3L{3=M T>Z4(s:=hAy|RF(fLMDS@6fYtU,XAzd`h/vJl =@' );
define( 'NONCE_KEY',        'ZEErG757V*KZFCEPm8BN{N<ogirwkMf*0R8wclwY8wmSG%&~-rQ]GX7?ulLo1P%2' );
define( 'AUTH_SALT',        '1N|QxsVNssjR8q(_o2r6`jrG2CG?|NiNAAbUJ7LEVvR~EUU.vei,Y?j,?4p7o`Go' );
define( 'SECURE_AUTH_SALT', 'fM*)vuX_jrp8;LlL4{^:>kCR9hfe$t_iO3mFz69ekXj+.nIwD.N]ZOq0T18r:8[3' );
define( 'LOGGED_IN_SALT',   'KWE9zEUGS:9fktv1k*]Lq*Pr~kM7Ti4f&8q^8P4 5O4uftK4jRD.F,|e 5(xgfAu' );
define( 'NONCE_SALT',       'sG1:8BKOVPMAO`#(KD1r2hV}e;@+f(Ulm?rV[fmyGD01%L=H$RQ%iGl^$q#Xe5g8' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */

/* Произвольные значения добавляйте между этой строкой и надписью "дальше не редактируем". */



/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
