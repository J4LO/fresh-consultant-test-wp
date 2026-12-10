<?php
/**
 * Setup tema, enqueue aset, dan registrasi modul Fresh Consultant.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_THEME_VERSION', '1.0.0' );
define( 'FC_THEME_DIR', get_template_directory() );
define( 'FC_THEME_URI', get_template_directory_uri() );

/**
 * Konfigurasi fitur dasar tema.
 */
function fc_theme_setup() {
	load_theme_textdomain( 'fresh-consultant', FC_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 200,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Navigasi Utama', 'fresh-consultant' ),
			'footer'  => __( 'Navigasi Footer', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_theme_setup' );

/**
 * Enqueue font, stylesheet, dan script tema.
 */
function fc_enqueue_assets() {
	wp_enqueue_style(
		'fc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'fc-theme-style',
		get_stylesheet_uri(),
		array( 'fc-google-fonts' ),
		FC_THEME_VERSION
	);

	wp_enqueue_style(
		'fc-main-style',
		FC_THEME_URI . '/assets/css/main.css',
		array( 'fc-theme-style' ),
		FC_THEME_VERSION
	);

	wp_enqueue_style(
		'fc-responsive-style',
		FC_THEME_URI . '/assets/css/responsive.css',
		array( 'fc-main-style' ),
		FC_THEME_VERSION
	);

	wp_enqueue_script(
		'fc-main-script',
		FC_THEME_URI . '/assets/js/main.js',
		array(),
		FC_THEME_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * Memuat modul tema dari folder inc/ jika sudah tersedia.
 */
$fc_includes = array(
	'/inc/cpt-pelatihan.php',
	'/inc/cpt-pendaftaran.php',
	'/inc/ajax-form.php',
);

foreach ( $fc_includes as $fc_file ) {
	$fc_filepath = FC_THEME_DIR . $fc_file;
	if ( file_exists( $fc_filepath ) ) {
		require_once $fc_filepath;
	}
}
