<?php
/**
 * Search results template.
 *
 * @package FreshConsultant
 */

get_header();
?>
<section class="fc-page-header">
	<div class="fc-container">
		<h1 class="fc-page-header__title">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Hasil pencarian: "%s"', 'fresh-consultant' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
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
						<p class="fc-post-card__date"><?php echo esc_html( 'pelatihan' === get_post_type() ? __( 'Pelatihan', 'fresh-consultant' ) : get_the_date() ); ?></p>
						<h2 class="fc-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="fc-post-card__excerpt"><?php the_excerpt(); ?></div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php fc_posts_pagination(); ?>
		<?php else : ?>
			<div class="fc-empty-state">
				<p class="fc-empty-state__title"><?php esc_html_e( 'Tidak ada hasil yang cocok.', 'fresh-consultant' ); ?></p>
				<p class="fc-empty-state__desc"><?php esc_html_e( 'Coba kata kunci lain atau telusuri katalog program pelatihan kami.', 'fresh-consultant' ); ?></p>
				<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( fc_training_archive_url() ); ?>"><?php esc_html_e( 'Lihat Daftar Pelatihan', 'fresh-consultant' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
