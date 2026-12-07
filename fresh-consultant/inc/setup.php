<?php
/**
 * Theme supports, menus, assets.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

function fc_setup() {
	load_theme_textdomain( 'fresh-consultant', FC_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'fc-card', 192, 192, true );
	add_image_size( 'fc-detail', 900, 640, true );

	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'fresh-consultant' ),
			'footer'  => __( 'Menu Footer (Navigasi)', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_setup' );

function fc_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'fc_content_width', 0 );

function fc_enqueue_assets() {
	wp_enqueue_style(
		'fc-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap',
		array(),
		null
	);

	$css = FC_DIR . '/assets/css/main.css';
	$js  = FC_DIR . '/assets/js/main.js';

	wp_enqueue_style( 'fc-main', FC_URI . '/assets/css/main.css', array(), FC_VERSION . '.' . filemtime( $css ) );
	wp_enqueue_script( 'fc-main', FC_URI . '/assets/js/main.js', array(), FC_VERSION . '.' . filemtime( $js ), array( 'strategy' => 'defer', 'in_footer' => true ) );

	wp_localize_script(
		'fc-main',
		'fcTheme',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'i18n'    => array(
				'required'     => __( 'Kolom ini wajib diisi.', 'fresh-consultant' ),
				'email'        => __( 'Format email belum benar, contoh: nama@perusahaan.com', 'fresh-consultant' ),
				'phone'        => __( 'Nomor WhatsApp hanya berisi angka, 9 sampai 15 digit.', 'fresh-consultant' ),
				'number'       => __( 'Isi dengan angka minimal 1.', 'fresh-consultant' ),
				'sending'      => __( 'Mengirim...', 'fresh-consultant' ),
				'networkError' => __( 'Koneksi terputus. Data Anda belum terkirim, silakan coba lagi.', 'fresh-consultant' ),
				'loadError'    => __( 'Daftar pelatihan gagal dimuat.', 'fresh-consultant' ),
				'retry'        => __( 'Muat ulang halaman', 'fresh-consultant' ),
				'close'        => __( 'Tutup notifikasi', 'fresh-consultant' ),
				'stepOf'       => __( 'Langkah %1$s dari %2$s', 'fresh-consultant' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * Preconnect for Google Fonts.
 */
function fc_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'fc_resource_hints', 10, 2 );

/**
 * Adds a "js" class before paint so no-JS visitors still see every form step.
 */
function fc_js_class() {
	echo "<script>document.documentElement.classList.add('js');</script>\n";
}
add_action( 'wp_head', 'fc_js_class', 0 );

function fc_body_classes( $classes ) {
	if ( is_page_template( 'page-templates/pendaftaran.php' ) ) {
		$classes[] = 'is-soft-bg';
	}
	return $classes;
}
add_filter( 'body_class', 'fc_body_classes' );

function fc_excerpt_length() {
	return 24;
}
add_filter( 'excerpt_length', 'fc_excerpt_length' );

function fc_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'fc_excerpt_more' );
