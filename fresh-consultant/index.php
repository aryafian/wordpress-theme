<?php
/**
 * Main blog / archive template with 4:2 hero banner for Artikel and Aktivitas.
 *
 * @package FreshConsultant
 */

get_header();

$is_aktivitas = is_category( 'aktivitas' );
$is_hero_page = is_home() || $is_aktivitas;
$hero_slug    = $is_aktivitas ? 'aktivitas' : 'artikel';
$hero_url     = $is_hero_page ? fc_page_hero_image( $hero_slug ) : '';

if ( is_home() && ! is_front_page() ) {
	$page_title = single_post_title( '', false );
} elseif ( is_category() ) {
	$page_title = single_cat_title( '', false );
} elseif ( is_archive() ) {
	$page_title = get_the_archive_title();
} else {
	$page_title = __( 'Artikel', 'fresh-consultant' );
}
?>

<?php if ( $is_hero_page ) : ?>
	<section class="fc-hero fc-hero--ratio fc-hero--has-image" style="--fc-hero-bg: url('<?php echo esc_url( $hero_url ); ?>');">
		<div class="fc-hero__scrim" aria-hidden="true"></div>
		<div class="fc-container">
			<div class="fc-hero__content">
				<p class="fc-hero__eyebrow"><?php echo esc_html( fc_mod( 'company_name' ) ); ?></p>
				<h1 class="fc-hero__title"><?php echo esc_html( $page_title ); ?></h1>
			</div>
		</div>
	</section>
<?php else : ?>
	<section class="fc-page-header">
		<div class="fc-container">
			<h1 class="fc-page-header__title"><?php echo wp_kses_post( $page_title ); ?></h1>
			<?php if ( is_archive() && get_the_archive_description() ) : ?>
				<div class="fc-page-header__desc"><?php the_archive_description(); ?></div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>

<section class="fc-page-section">
	<div class="fc-container">
		<?php if ( have_posts() ) : ?>
			<div class="fc-post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'fc-post-card' ); ?>>
						<p class="fc-post-card__date"><?php echo esc_html( get_the_date() ); ?></p>
						<h2 class="fc-post-card__title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<div class="fc-post-card__excerpt"><?php the_excerpt(); ?></div>
						<a class="fc-post-card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Baca selengkapnya', 'fresh-consultant' ); ?></a>
					</article>
				<?php endwhile; ?>
			</div>
			<?php fc_posts_pagination(); ?>
		<?php else : ?>
			<div class="fc-empty-state">
				<p class="fc-empty-state__title"><?php esc_html_e( 'Belum ada artikel yang dipublikasikan.', 'fresh-consultant' ); ?></p>
				<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( fc_training_archive_url() ); ?>"><?php esc_html_e( 'Lihat Daftar Pelatihan', 'fresh-consultant' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
