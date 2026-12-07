<?php
/**
 * Customizer settings: hero, company contact, social links, footer badges.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

function fc_mod_defaults() {
	return array(
		'hero_eyebrow'      => __( 'Program Pelatihan', 'fresh-consultant' ),
		'hero_title'        => __( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ),
		'hero_image'        => 0,
		'cta_label'         => __( 'Hubungi Kami', 'fresh-consultant' ),
		'cta_page'          => 0,
		'company_name'      => 'PT FRESH GALANG MANDIRI',
		'company_address'   => 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162',
		'company_phone'     => '(0274) 422-1986',
		'company_email'     => 'fresh_consultant@yahoo.com',
		'notify_email'      => '',
		'social_linkedin'   => 'https://www.linkedin.com',
		'social_instagram'  => 'https://www.instagram.com',
		'social_facebook'   => 'https://www.facebook.com',
		'social_youtube'    => 'https://www.youtube.com',
		'social_tiktok'     => 'https://www.tiktok.com',
		'badge_registered'  => 0,
		'badge_cert_1'      => 0,
		'badge_cert_2'      => 0,
		'register_title'    => __( 'Pendaftaran Pelatihan', 'fresh-consultant' ),
		'register_subtitle' => __( 'Lengkapi data secara bertahap', 'fresh-consultant' ),
		'register_image'    => 0,
	);
}

function fc_mod( $key ) {
	$defaults = fc_mod_defaults();
	return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}

function fc_customize_register( $wp_customize ) {
	$defaults = fc_mod_defaults();

	$wp_customize->add_panel(
		'fc_panel',
		array(
			'title'    => __( 'Pengaturan Fresh Consultant', 'fresh-consultant' ),
			'priority' => 30,
		)
	);

	$sections = array(
		'fc_hero'     => __( 'Hero Halaman Pelatihan', 'fresh-consultant' ),
		'fc_company'  => __( 'Kontak Perusahaan', 'fresh-consultant' ),
		'fc_social'   => __( 'Media Sosial', 'fresh-consultant' ),
		'fc_badges'   => __( 'Logo Legalitas di Footer', 'fresh-consultant' ),
		'fc_register' => __( 'Halaman Pendaftaran', 'fresh-consultant' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'fc_panel' ) );
	}

	$text = array(
		'hero_eyebrow'      => array( 'fc_hero', __( 'Label kecil di atas judul', 'fresh-consultant' ), 'text' ),
		'hero_title'        => array( 'fc_hero', __( 'Judul hero', 'fresh-consultant' ), 'textarea' ),
		'cta_label'         => array( 'fc_hero', __( 'Teks tombol di header', 'fresh-consultant' ), 'text' ),
		'company_name'      => array( 'fc_company', __( 'Nama perusahaan', 'fresh-consultant' ), 'text' ),
		'company_address'   => array( 'fc_company', __( 'Alamat', 'fresh-consultant' ), 'textarea' ),
		'company_phone'     => array( 'fc_company', __( 'Telepon', 'fresh-consultant' ), 'text' ),
		'register_title'    => array( 'fc_register', __( 'Judul panel kiri', 'fresh-consultant' ), 'text' ),
		'register_subtitle' => array( 'fc_register', __( 'Subjudul panel kiri', 'fresh-consultant' ), 'text' ),
	);
	foreach ( $text as $key => $conf ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'textarea' === $conf[2] ? 'sanitize_textarea_field' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control( $key, array( 'label' => $conf[1], 'section' => $conf[0], 'type' => $conf[2] ) );
	}

	foreach ( array( 'company_email', 'notify_email' ) as $key ) {
		$wp_customize->add_setting( $key, array( 'default' => $defaults[ $key ], 'sanitize_callback' => 'sanitize_email' ) );
	}
	$wp_customize->add_control( 'company_email', array( 'label' => __( 'Email publik', 'fresh-consultant' ), 'section' => 'fc_company', 'type' => 'email' ) );
	$wp_customize->add_control(
		'notify_email',
		array(
			'label'       => __( 'Email penerima notifikasi pendaftaran', 'fresh-consultant' ),
			'description' => __( 'Kosongkan untuk memakai email admin situs.', 'fresh-consultant' ),
			'section'     => 'fc_register',
			'type'        => 'email',
		)
	);

	$wp_customize->add_setting( 'cta_page', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control(
		'cta_page',
		array(
			'label'       => __( 'Tujuan tombol header', 'fresh-consultant' ),
			'description' => __( 'Jika kosong, tombol menuju halaman dengan template Pendaftaran.', 'fresh-consultant' ),
			'section'     => 'fc_hero',
			'type'        => 'dropdown-pages',
		)
	);

	$socials = array(
		'social_linkedin'  => 'LinkedIn',
		'social_instagram' => 'Instagram',
		'social_facebook'  => 'Facebook',
		'social_youtube'   => 'YouTube',
		'social_tiktok'    => 'TikTok',
	);
	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting( $key, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control(
			$key,
			array(
				/* translators: %s: social network name. */
				'label'       => sprintf( __( 'URL %s', 'fresh-consultant' ), $label ),
				'description' => __( 'Ikon hanya tampil jika URL diisi.', 'fresh-consultant' ),
				'section'     => 'fc_social',
				'type'        => 'url',
			)
		);
	}

	$images = array(
		'hero_image'       => array( 'fc_hero', __( 'Foto latar hero', 'fresh-consultant' ) ),
		'badge_registered' => array( 'fc_badges', __( 'Logo "Terdaftar di" (mis. ALPK3)', 'fresh-consultant' ) ),
		'badge_cert_1'     => array( 'fc_badges', __( 'Logo sertifikasi 1', 'fresh-consultant' ) ),
		'badge_cert_2'     => array( 'fc_badges', __( 'Logo sertifikasi 2', 'fresh-consultant' ) ),
		'register_image'   => array( 'fc_register', __( 'Foto panel kiri', 'fresh-consultant' ) ),
	);
	foreach ( $images as $key => $conf ) {
		$wp_customize->add_setting( $key, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$key,
				array(
					'label'     => $conf[1],
					'section'   => $conf[0],
					'mime_type' => 'image',
				)
			)
		);
	}
}
add_action( 'customize_register', 'fc_customize_register' );
