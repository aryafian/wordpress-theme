<?php
/**
 * Training listing: filter parsing and queries.
 *
 * Filter params deliberately avoid the taxonomy query vars (jenis_sertifikasi etc.),
 * otherwise WordPress would turn the front page into a taxonomy archive.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

const FC_PER_PAGE = 12;

/**
 * Filter param => taxonomy.
 */
function fc_filter_taxonomies() {
	return array(
		'kategori' => 'kategori_pelatihan',
		'metode'   => 'metode_pelatihan',
		'jenis'    => 'jenis_sertifikasi',
		'lokasi'   => 'lokasi_pelatihan',
	);
}

function fc_sort_options() {
	return array(
		'terbaru' => __( 'Terbaru', 'fresh-consultant' ),
		'jadwal'  => __( 'Jadwal terdekat', 'fresh-consultant' ),
		'az'      => __( 'Judul A-Z', 'fresh-consultant' ),
	);
}

/**
 * Sanitized filters from the query string. Unknown terms are dropped, not trusted.
 */
function fc_listing_filters() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only GET filters.
	$filters = array(
		'cari' => isset( $_GET['cari'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_GET['cari'] ) ), 0, 100 ) : '',
		'urut' => isset( $_GET['urut'] ) ? sanitize_key( wp_unslash( $_GET['urut'] ) ) : 'terbaru',
	);

	foreach ( fc_filter_taxonomies() as $param => $taxonomy ) {
		$slug               = isset( $_GET[ $param ] ) ? sanitize_title( wp_unslash( $_GET[ $param ] ) ) : '';
		$filters[ $param ] = ( $slug && term_exists( $slug, $taxonomy ) ) ? $slug : '';
	}
	// phpcs:enable

	if ( ! array_key_exists( $filters['urut'], fc_sort_options() ) ) {
		$filters['urut'] = 'terbaru';
	}

	// On a taxonomy archive the queried term becomes the active filter.
	if ( is_tax( array_values( fc_filter_taxonomies() ) ) ) {
		$term  = get_queried_object();
		$param = array_search( $term->taxonomy, fc_filter_taxonomies(), true );
		if ( $param ) {
			$filters[ $param ] = $term->slug;
		}
	}

	return $filters;
}

function fc_has_active_filters( $filters ) {
	foreach ( $filters as $key => $value ) {
		if ( 'urut' === $key ? 'terbaru' !== $value : '' !== $value ) {
			return true;
		}
	}
	return false;
}

/**
 * Page the listing form submits to.
 */
function fc_listing_action_url() {
	if ( is_tax( array_values( fc_filter_taxonomies() ) ) ) {
		$link = get_term_link( get_queried_object() );
		if ( ! is_wp_error( $link ) ) {
			return $link;
		}
	}
	return home_url( '/' );
}

/**
 * Listing URL carrying the active filters (no page numbers).
 */
function fc_listing_base_url( $filters ) {
	$args = array();
	foreach ( $filters as $key => $value ) {
		if ( '' === $value || ( 'urut' === $key && 'terbaru' === $value ) ) {
			continue;
		}
		$args[ $key ] = rawurlencode( $value );
	}
	return add_query_arg( $args, fc_listing_action_url() );
}

/**
 * Sections to render: one per "jenis" term, or a single unscoped section when none exist.
 *
 * @return array<int, array{slug: string, title: string, term: ?WP_Term}>
 */
function fc_listing_sections( $filters ) {
	$terms = get_terms(
		array(
			'taxonomy'   => 'jenis_sertifikasi',
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);

	if ( is_wp_error( $terms ) || ! $terms ) {
		return array(
			array(
				'slug'  => 'semua',
				'title' => __( 'Semua Pelatihan', 'fresh-consultant' ),
				'term'  => null,
			),
		);
	}

	$sections = array();
	foreach ( $terms as $term ) {
		if ( $filters['jenis'] && $filters['jenis'] !== $term->slug ) {
			continue;
		}
		$sections[] = array(
			'slug'  => $term->slug,
			'title' => $term->name,
			'term'  => $term,
		);
	}
	return $sections;
}

function fc_page_param( $section_slug ) {
	return 'hal_' . sanitize_key( $section_slug );
}

function fc_current_page( $param ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return isset( $_GET[ $param ] ) ? max( 1, absint( $_GET[ $param ] ) ) : 1;
}

/**
 * @param array        $filters Sanitized filters.
 * @param WP_Term|null $term    Section term.
 * @param int          $paged   Page number.
 */
function fc_training_query( $filters, $term, $paged ) {
	$tax_query = array( 'relation' => 'AND' );
	foreach ( fc_filter_taxonomies() as $param => $taxonomy ) {
		if ( 'jenis' === $param || '' === $filters[ $param ] ) {
			continue;
		}
		$tax_query[] = array(
			'taxonomy' => $taxonomy,
			'field'    => 'slug',
			'terms'    => $filters[ $param ],
		);
	}
	if ( $term ) {
		$tax_query[] = array(
			'taxonomy' => 'jenis_sertifikasi',
			'field'    => 'term_id',
			'terms'    => $term->term_id,
		);
	}

	$args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => FC_PER_PAGE,
		'paged'          => $paged,
		'tax_query'      => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	);

	if ( '' !== $filters['cari'] ) {
		$args['s'] = $filters['cari'];
	}

	if ( 'az' === $filters['urut'] ) {
		$args['orderby'] = 'title';
		$args['order']   = 'ASC';
	} elseif ( 'jadwal' === $filters['urut'] ) {
		// Named EXISTS/NOT EXISTS pair keeps trainings without a date in the results.
		$args['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'relation' => 'OR',
			'fc_date'  => array(
				'key'     => '_fc_tanggal',
				'compare' => 'EXISTS',
			),
			array(
				'key'     => '_fc_tanggal',
				'compare' => 'NOT EXISTS',
			),
		);
		$args['orderby']    = array(
			'fc_date' => 'ASC',
			'date'    => 'DESC',
		);
	}

	return new WP_Query( $args );
}

/**
 * Options for a filter dropdown.
 */
function fc_filter_terms( $taxonomy ) {
	$terms = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => true,
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}
