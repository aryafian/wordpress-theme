<?php
/**
 * Site header.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

$is_overlay = is_front_page()
	|| is_post_type_archive( 'pelatihan' )
	|| is_tax( array( 'jenis_sertifikasi', 'kategori_pelatihan', 'metode_pelatihan', 'lokasi_pelatihan' ) )
	|| is_home()
	|| is_category( 'aktivitas' )
	|| is_page( array( 'tentang-kami', 'kontak' ) );
$cta_url    = fc_cta_url();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content"><?php esc_html_e( 'Langsung ke konten utama', 'fresh-consultant' ); ?></a>

<header class="fc-header <?php echo $is_overlay ? 'fc-header--overlay' : 'fc-header--solid'; ?>" data-header>
	<div class="fc-container fc-header__inner">
		<div class="fc-header__brand">
			<?php fc_logo( 'header' ); ?>
		</div>

		<nav class="fc-nav" aria-label="<?php esc_attr_e( 'Navigasi utama', 'fresh-consultant' ); ?>" data-desktop-nav>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'fc-nav__list',
					'fallback_cb'    => 'fc_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="fc-header__actions">
			<button type="button" class="fc-icon-btn fc-search-trigger" data-search-open aria-haspopup="dialog" aria-controls="fc-search-dialog" aria-label="<?php esc_attr_e( 'Cari pelatihan', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<?php if ( $cta_url ) : ?>
				<a class="fc-btn fc-btn--primary fc-header__cta" href="<?php echo esc_url( $cta_url ); ?>">
					<?php echo esc_html( fc_mod( 'cta_label' ) ); ?>
				</a>
			<?php endif; ?>

			<button type="button" class="fc-menu-toggle" data-menu-open aria-expanded="false" aria-controls="fc-mobile-drawer">
				<?php echo fc_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span><?php esc_html_e( 'Menu', 'fresh-consultant' ); ?></span>
			</button>
		</div>
	</div>
</header>

<div class="fc-drawer" id="fc-mobile-drawer" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu navigasi', 'fresh-consultant' ); ?>" hidden>
	<div class="fc-drawer__backdrop" data-menu-close></div>
	<div class="fc-drawer__panel">
		<div class="fc-drawer__head">
			<?php fc_logo( 'header' ); ?>
			<button type="button" class="fc-icon-btn fc-drawer__close" data-menu-close aria-label="<?php esc_attr_e( 'Tutup menu', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>

		<nav class="fc-drawer__nav" aria-label="<?php esc_attr_e( 'Navigasi seluler', 'fresh-consultant' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'fc-drawer__list',
					'fallback_cb'    => 'fc_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<?php if ( $cta_url ) : ?>
			<div class="fc-drawer__foot">
				<a class="fc-btn fc-btn--primary fc-btn--full" href="<?php echo esc_url( $cta_url ); ?>">
					<?php echo esc_html( fc_mod( 'cta_label' ) ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</div>

<div class="fc-modal" id="fc-search-dialog" role="dialog" aria-modal="true" aria-labelledby="fc-search-dialog-title" hidden>
	<div class="fc-modal__backdrop" data-search-close></div>
	<div class="fc-modal__panel">
		<div class="fc-modal__head">
			<h2 id="fc-search-dialog-title" class="fc-modal__title"><?php esc_html_e( 'Cari Program Pelatihan', 'fresh-consultant' ); ?></h2>
			<button type="button" class="fc-icon-btn" data-search-close aria-label="<?php esc_attr_e( 'Tutup pencarian', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
		<form class="fc-modal__form" method="get" action="<?php echo esc_url( fc_training_archive_url() ); ?>" role="search">
			<label class="screen-reader-text" for="fc-modal-search-input"><?php esc_html_e( 'Kata kunci pelatihan', 'fresh-consultant' ); ?></label>
			<div class="fc-search-field">
				<?php echo fc_icon( 'search', 'fc-search-field__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<input id="fc-modal-search-input" type="search" name="cari" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>" autocomplete="off">
			</div>
			<button type="submit" class="fc-btn fc-btn--primary"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
		</form>
	</div>
</div>

<main id="main-content" class="fc-main">
