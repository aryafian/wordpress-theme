<?php
/**
 * Post types and taxonomies.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

function fc_register_content_types() {
	register_post_type(
		'pelatihan',
		array(
			'labels'        => array(
				'name'               => __( 'Pelatihan', 'fresh-consultant' ),
				'singular_name'      => __( 'Pelatihan', 'fresh-consultant' ),
				'add_new'            => __( 'Tambah Pelatihan', 'fresh-consultant' ),
				'add_new_item'       => __( 'Tambah Pelatihan Baru', 'fresh-consultant' ),
				'edit_item'          => __( 'Edit Pelatihan', 'fresh-consultant' ),
				'new_item'           => __( 'Pelatihan Baru', 'fresh-consultant' ),
				'view_item'          => __( 'Lihat Pelatihan', 'fresh-consultant' ),
				'search_items'       => __( 'Cari Pelatihan', 'fresh-consultant' ),
				'not_found'          => __( 'Belum ada pelatihan.', 'fresh-consultant' ),
				'not_found_in_trash' => __( 'Tidak ada pelatihan di tempat sampah.', 'fresh-consultant' ),
				'all_items'          => __( 'Semua Pelatihan', 'fresh-consultant' ),
			),
			'public'        => true,
			'has_archive'   => 'pelatihan',
			'rewrite'       => array(
				'slug'       => 'pelatihan',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-welcome-learn-more',
			'menu_position' => 5,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest'  => true,
		)
	);

	$taxonomies = array(
		'jenis_sertifikasi' => array(
			'name'         => __( 'Jenis Sertifikasi', 'fresh-consultant' ),
			'slug'         => 'sertifikasi',
			'hierarchical' => true,
		),
		'kategori_pelatihan' => array(
			'name'         => __( 'Kategori Pelatihan', 'fresh-consultant' ),
			'slug'         => 'kategori-pelatihan',
			'hierarchical' => true,
		),
		'metode_pelatihan'  => array(
			'name'         => __( 'Metode Pelatihan', 'fresh-consultant' ),
			'slug'         => 'metode',
			'hierarchical' => true,
		),
		'lokasi_pelatihan'  => array(
			'name'         => __( 'Lokasi Pelatihan', 'fresh-consultant' ),
			'slug'         => 'lokasi',
			'hierarchical' => true,
		),
	);

	foreach ( $taxonomies as $taxonomy => $args ) {
		register_taxonomy(
			$taxonomy,
			'pelatihan',
			array(
				'labels'            => array(
					'name'          => $args['name'],
					'singular_name' => $args['name'],
				),
				'hierarchical'      => $args['hierarchical'],
				'public'            => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
				'rewrite'           => array(
					'slug'       => $args['slug'],
					'with_front' => false,
				),
			)
		);
	}

	// Registrations hold personal data: admin-only, never exposed on the front end or REST.
	register_post_type(
		'fc_pendaftaran',
		array(
			'labels'              => array(
				'name'          => __( 'Pendaftaran', 'fresh-consultant' ),
				'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
				'all_items'     => __( 'Semua Pendaftaran', 'fresh-consultant' ),
				'edit_item'     => __( 'Detail Pendaftaran', 'fresh-consultant' ),
				'not_found'     => __( 'Belum ada pendaftaran masuk.', 'fresh-consultant' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-feedback',
			'menu_position'       => 6,
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'fc_register_content_types' );

/**
 * Flush rewrite rules once after the theme is switched on so /pelatihan/ resolves.
 */
function fc_flush_rewrites_on_activation() {
	fc_register_content_types();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_flush_rewrites_on_activation' );
