<?php
/**
 * Main blog / archive fallback template.
 *
 * @package FreshConsultant
 */

get_header();
?>
<section class="fc-page-header">
	<div class="fc-container">
		<h1 class="fc-page-header__title">
			<?php
			if ( is_home() && ! is_front_page() ) {
				single_post_title();
			} elseif ( is_archive() ) {
				the_archive_title();
			} else {
				esc_html_e( 'Artikel', 'fresh-consultant' );
			}
			?>
		</h1>
		<?php if ( is_archive() && get_the_archive_description() ) : ?>
			<div class="fc-page-header__desc"><?php the_archive_description(); ?></div>
		<?php endif; ?>
	</div>
</section>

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
