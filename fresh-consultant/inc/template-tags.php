<?php
/**
 * Template helpers.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

/**
 * Logo: custom logo when set, otherwise the company name as a text wordmark.
 *
 * @param string $context "header" or "footer".
 */
function fc_logo( $context = 'header' ) {
	$name = get_bloginfo( 'name' );

	if ( has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		printf(
			'<a class="fc-logo fc-logo--%1$s" href="%2$s" rel="home">%3$s</a>',
			esc_attr( $context ),
			esc_url( home_url( '/' ) ),
			wp_get_attachment_image( $logo_id, 'full', false, array( 'alt' => $name, 'class' => 'fc-logo__img' ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
		return;
	}

	if ( 'footer' === $context ) {
		printf(
			'<a class="fc-logo fc-logo--footer" href="%1$s" rel="home"><img class="fc-logo__img" src="%2$s" alt="%3$s" width="110" height="48"></a>',
			esc_url( home_url( '/' ) ),
			esc_url( FC_URI . '/assets/images/logo-white.png' ),
			esc_attr( $name )
		);
		return;
	}

	printf(
		'<a class="fc-logo fc-logo--header" href="%1$s" rel="home"><img class="fc-logo__img fc-logo__img--dark" src="%2$s" alt="%4$s" width="110" height="52"><img class="fc-logo__img fc-logo__img--light" src="%3$s" alt="%4$s" width="110" height="48"></a>',
		esc_url( home_url( '/' ) ),
		esc_url( FC_URI . '/assets/images/logo-blue.png' ),
		esc_url( FC_URI . '/assets/images/logo-white.png' ),
		esc_attr( $name )
	);
}

/**
 * URL of the first page using the registration template.
 */
function fc_registration_url() {
	static $url = null;
	if ( null !== $url ) {
		return $url;
	}
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value' => 'page-templates/pendaftaran.php', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			'number'     => 1,
		)
	);
	$url = $pages ? get_permalink( $pages[0] ) : '';
	return $url;
}

/**
 * Header CTA target: chosen page, else the registration page, else the contact page.
 */
function fc_cta_url() {
	static $url = null;
	if ( null !== $url ) {
		return $url;
	}
	$page_id = absint( fc_mod( 'cta_page' ) );
	if ( $page_id && 'publish' === get_post_status( $page_id ) ) {
		$url = get_permalink( $page_id );
		return $url;
	}
	if ( fc_registration_url() ) {
		$url = fc_registration_url();
		return $url;
	}
	$contact = get_page_by_path( 'kontak' );
	$url     = $contact ? get_permalink( $contact ) : '';
	return $url;
}

function fc_training_archive_url() {
	static $url = null;
	if ( null === $url ) {
		$url = get_post_type_archive_link( 'pelatihan' );
	}
	return $url;
}

/**
 * Menu used until an admin assigns one: only links to destinations that exist.
 *
 * @param array $args wp_nav_menu args.
 */
function fc_menu_fallback( $args ) {
	static $items = null;

	// Cache resolved pages and terms once per request (menu fallback runs for desktop, drawer, and footer).
	if ( null === $items ) {
		$items   = array();
		$items[] = array( __( 'Beranda', 'fresh-consultant' ), home_url( '/' ), is_front_page(), array() );

		$about = get_page_by_path( 'tentang-kami' );
		if ( $about ) {
			$items[] = array( get_the_title( $about ), get_permalink( $about ), is_page( $about->ID ), array() );
		}

		$children = array();
		foreach ( get_terms( array( 'taxonomy' => 'jenis_sertifikasi', 'hide_empty' => false ) ) as $term ) {
			if ( ! is_wp_error( $term ) ) {
				$children[] = array( $term->name, add_query_arg( 'jenis', $term->slug, fc_training_archive_url() ) . '#' . $term->slug );
			}
		}
		$items[] = array( __( 'Pelatihan', 'fresh-consultant' ), fc_training_archive_url(), is_post_type_archive( 'pelatihan' ) || is_singular( 'pelatihan' ) || is_tax(), $children );

		$posts_page = (int) get_option( 'page_for_posts' );
		if ( $posts_page ) {
			$items[] = array( get_the_title( $posts_page ), get_permalink( $posts_page ), is_home() || is_singular( 'post' ), array() );
		}

		$activity = get_category_by_slug( 'aktivitas' );
		if ( $activity ) {
			$items[] = array( $activity->name, get_category_link( $activity ), is_category( $activity->term_id ), array() );
		}

		$contact = get_page_by_path( 'kontak' );
		if ( $contact ) {
			$items[] = array( get_the_title( $contact ), get_permalink( $contact ), is_page( $contact->ID ), array() );
		}
	}

	$is_footer = isset( $args['theme_location'] ) && 'footer' === $args['theme_location'];
	$class     = $is_footer ? 'fc-footer__links' : 'fc-nav__list';

	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as $item ) {
		list( $label, $url, $current, $subs ) = $item;
		$has_sub = ! $is_footer && $subs;
		$li      = 'menu-item' . ( $has_sub ? ' menu-item-has-children' : '' ) . ( $current ? ' current-menu-item' : '' );
		if ( $has_sub ) {
			echo '<li class="' . esc_attr( $li ) . '"><button type="button" class="fc-nav__dropdown-btn" aria-expanded="false" data-nav-dropdown-btn><span>' . esc_html( $label ) . '</span>' . fc_icon( 'chevron-down', 'fc-nav__chevron' ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '<ul class="sub-menu">';
			echo '<li class="menu-item"><a href="' . esc_url( $url ) . '">' . esc_html__( 'Semua Pelatihan', 'fresh-consultant' ) . '</a></li>';
			foreach ( $subs as $sub ) {
				echo '<li class="menu-item"><a href="' . esc_url( $sub[1] ) . '">' . esc_html( $sub[0] ) . '</a></li>';
			}
			echo '</ul>';
		} else {
			echo '<li class="' . esc_attr( $li ) . '"><a href="' . esc_url( $url ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . esc_html( $label ) . '</a>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Indonesian date regardless of site locale, e.g. 12 September 2025.
 *
 * @param string $ymd Date in Y-m-d.
 */
function fc_format_date( $ymd ) {
	$ts = $ymd ? strtotime( $ymd ) : false;
	if ( ! $ts ) {
		return '';
	}
	$months = array(
		1  => __( 'Januari', 'fresh-consultant' ),
		2  => __( 'Februari', 'fresh-consultant' ),
		3  => __( 'Maret', 'fresh-consultant' ),
		4  => __( 'April', 'fresh-consultant' ),
		5  => __( 'Mei', 'fresh-consultant' ),
		6  => __( 'Juni', 'fresh-consultant' ),
		7  => __( 'Juli', 'fresh-consultant' ),
		8  => __( 'Agustus', 'fresh-consultant' ),
		9  => __( 'September', 'fresh-consultant' ),
		10 => __( 'Oktober', 'fresh-consultant' ),
		11 => __( 'November', 'fresh-consultant' ),
		12 => __( 'Desember', 'fresh-consultant' ),
	);
	return gmdate( 'j', $ts ) . ' ' . $months[ (int) gmdate( 'n', $ts ) ] . ' ' . gmdate( 'Y', $ts );
}

/**
 * First term name of a taxonomy for a post, or empty string.
 */
function fc_first_term( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}

/**
 * Thumbnail or a neutral placeholder that says what belongs there.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Image size.
 */
function fc_training_thumb( $post_id, $size = 'fc-card' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail( $post_id, $size, array( 'class' => 'fc-thumb__img', 'alt' => '', 'loading' => 'lazy' ) );
	}
	return '<img class="fc-thumb__img" src="' . esc_url( FC_URI . '/assets/images/training-k3.jpg' ) . '" alt="" loading="lazy" width="192" height="192">';
}

/**
 * Social links that have a URL set in the Customizer.
 */
function fc_social_links() {
	$networks = array(
		'social_linkedin'  => array( 'linkedin', 'LinkedIn' ),
		'social_instagram' => array( 'instagram', 'Instagram' ),
		'social_facebook'  => array( 'facebook', 'Facebook' ),
		'social_youtube'   => array( 'youtube', 'YouTube' ),
		'social_tiktok'    => array( 'tiktok', 'TikTok' ),
	);
	$out = '';
	foreach ( $networks as $key => $net ) {
		$url = fc_mod( $key );
		if ( ! $url ) {
			continue;
		}
		$out .= sprintf(
			'<li><a class="fc-social__link" href="%1$s" target="_blank" rel="noopener noreferrer">%2$s<span class="screen-reader-text">%3$s</span></a></li>',
			esc_url( $url ),
			fc_icon( $net[0] ),
			/* translators: %s: social network. */
			esc_html( sprintf( __( '%s (tab baru)', 'fresh-consultant' ), $net[1] ) )
		);
	}
	return $out ? '<ul class="fc-social">' . $out . '</ul>' : '';
}

/**
 * Footer badge: uploaded image or a text placeholder in the same footprint.
 *
 * @param string $key   Theme mod key.
 * @param string $label Fallback text.
 * @param string $shape "pill" or "round".
 */
function fc_badge( $key, $label, $shape ) {
	$id = absint( fc_mod( $key ) );
	if ( $id ) {
		$img = wp_get_attachment_image( $id, 'medium', false, array( 'class' => 'fc-badge__img', 'alt' => $label ) );
		return '<span class="fc-badge fc-badge--' . esc_attr( $shape ) . '">' . $img . '</span>';
	}
	$defaults = array(
		'badge_registered' => 'badge-alpk3.png',
		'badge_cert_1'     => 'badge-iso-1.png',
		'badge_cert_2'     => 'badge-iso-2.png',
	);
	if ( isset( $defaults[ $key ] ) ) {
		return '<span class="fc-badge fc-badge--' . esc_attr( $shape ) . ' fc-badge--asset"><img class="fc-badge__asset" src="' . esc_url( FC_URI . '/assets/images/' . $defaults[ $key ] ) . '" alt="' . esc_attr( $label ) . '" loading="lazy"></span>';
	}
	return '<span class="fc-badge fc-badge--' . esc_attr( $shape ) . ' fc-badge--text">' . esc_html( $label ) . '</span>';
}

/**
 * Pagination with prev/next and a page window. Links keep current filters.
 *
 * @param int    $current Current page.
 * @param int    $total   Total pages.
 * @param string $param   Query param holding the page number.
 * @param string $base    Base URL (filters included).
 * @param string $anchor  Fragment to jump back to the section.
 * @param string $label   Accessible label of the nav landmark.
 */
function fc_pagination( $current, $total, $param, $base, $anchor, $label ) {
	if ( $total < 2 ) {
		return;
	}

	$url = static function ( $n ) use ( $param, $base, $anchor ) {
		$link = $n > 1 ? add_query_arg( $param, $n, $base ) : remove_query_arg( $param, $base );
		return $link . '#' . $anchor;
	};

	if ( $total <= 7 ) {
		$pages = range( 1, $total );
	} else {
		$pages = array_unique( array_filter( array( 1, $current - 1, $current, $current + 1, $total ), static function ( $n ) use ( $total ) {
			return $n >= 1 && $n <= $total;
		} ) );
		sort( $pages );
	}

	echo '<nav class="fc-pagination" aria-label="' . esc_attr( $label ) . '"><ul>';

	if ( $current > 1 ) {
		echo '<li><a class="fc-pagination__arrow" href="' . esc_url( $url( $current - 1 ) ) . '" data-page-link>' . fc_icon( 'chevron-left' ) . '<span class="screen-reader-text">' . esc_html__( 'Halaman sebelumnya', 'fresh-consultant' ) . '</span></a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		echo '<li><span class="fc-pagination__arrow is-disabled" aria-hidden="true">' . fc_icon( 'chevron-left' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	$prev = 0;
	foreach ( $pages as $n ) {
		if ( $prev && $n - $prev > 1 ) {
			echo '<li><span class="fc-pagination__gap" aria-hidden="true">&hellip;</span></li>';
		}
		if ( $n === $current ) {
			echo '<li><span class="fc-pagination__num is-current" aria-current="page"><span class="screen-reader-text">' . esc_html__( 'Halaman', 'fresh-consultant' ) . ' </span>' . (int) $n . '</span></li>';
		} else {
			echo '<li><a class="fc-pagination__num" href="' . esc_url( $url( $n ) ) . '" data-page-link><span class="screen-reader-text">' . esc_html__( 'Halaman', 'fresh-consultant' ) . ' </span>' . (int) $n . '</a></li>';
		}
		$prev = $n;
	}

	if ( $current < $total ) {
		echo '<li><a class="fc-pagination__arrow" href="' . esc_url( $url( $current + 1 ) ) . '" data-page-link>' . fc_icon( 'chevron-right' ) . '<span class="screen-reader-text">' . esc_html__( 'Halaman berikutnya', 'fresh-consultant' ) . '</span></a></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	} else {
		echo '<li><span class="fc-pagination__arrow is-disabled" aria-hidden="true">' . fc_icon( 'chevron-right' ) . '</span></li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	echo '</ul></nav>';
}

/**
 * Hero image URL (4:2 banner) for main pages.
 */
function fc_page_hero_image( $slug = '' ) {
	if ( '' === $slug ) {
		if ( is_front_page() || is_post_type_archive( 'pelatihan' ) || is_tax() ) {
			$slug = 'pelatihan';
		} elseif ( is_category( 'aktivitas' ) ) {
			$slug = 'aktivitas';
		} elseif ( is_home() ) {
			$slug = 'artikel';
		} elseif ( is_page( 'tentang-kami' ) ) {
			$slug = 'tentang';
		} elseif ( is_page( 'kontak' ) ) {
			$slug = 'kontak';
		}
	}

	if ( 'pelatihan' === $slug ) {
		$custom = absint( fc_mod( 'hero_image' ) );
		if ( $custom ) {
			return wp_get_attachment_image_url( $custom, 'full' );
		}
	}

	$map = array(
		'beranda'   => 'hero-beranda.jpg',
		'pelatihan' => 'hero-pelatihan.jpg',
		'tentang'   => 'hero-tentang.jpg',
		'artikel'   => 'hero-artikel.jpg',
		'aktivitas' => 'hero-aktivitas.jpg',
		'kontak'    => 'hero-kontak.jpg',
	);

	if ( isset( $map[ $slug ] ) && file_exists( FC_DIR . '/assets/images/' . $map[ $slug ] ) ) {
		return FC_URI . '/assets/images/' . $map[ $slug ];
	}
	return FC_URI . '/assets/images/hero-pelatihan.jpg';
}

/**
 * Archive pagination for posts (articles, search).
 */
function fc_posts_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => fc_icon( 'chevron-left' ) . '<span class="screen-reader-text">' . __( 'Sebelumnya', 'fresh-consultant' ) . '</span>',
			'next_text'          => fc_icon( 'chevron-right' ) . '<span class="screen-reader-text">' . __( 'Berikutnya', 'fresh-consultant' ) . '</span>',
			'before_page_number' => '<span class="screen-reader-text">' . __( 'Halaman', 'fresh-consultant' ) . ' </span>',
			'class'              => 'fc-wp-pagination',
		)
	);
}
