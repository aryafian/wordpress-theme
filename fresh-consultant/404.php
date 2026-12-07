<?php
/**
 * 404 Not Found template.
 *
 * @package FreshConsultant
 */

get_header();
?>
<section class="fc-page-section">
	<div class="fc-container fc-container--narrow">
		<div class="fc-empty-state">
			<h1 class="fc-empty-state__title"><?php esc_html_e( 'Halaman tidak ditemukan (404)', 'fresh-consultant' ); ?></h1>
			<p class="fc-empty-state__desc"><?php esc_html_e( 'Tautan yang Anda buka mungkin sudah dipindahkan atau tidak tersedia.', 'fresh-consultant' ); ?></p>
			<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
