<?php
/**
 * Front page template (Beranda): company overview, featured trainings,
 * service categories, latest articles, and registration CTA.
 *
 * @package FreshConsultant
 */

get_header();

$hero_url      = fc_page_hero_image( 'beranda' );
$archive_url   = fc_training_archive_url();
$register_url  = fc_registration_url();

$featured = new WP_Query(
	array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 6,
		'no_found_rows'  => true,
	)
);

$latest_posts = new WP_Query(
	array(
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'posts_per_page'         => 3,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
	)
);
?>

<section class="fc-hero fc-hero--ratio fc-hero--has-image" style="--fc-hero-bg: url('<?php echo esc_url( $hero_url ); ?>');">
	<div class="fc-hero__scrim" aria-hidden="true"></div>
	<div class="fc-container">
		<div class="fc-hero__content">
			<p class="fc-hero__eyebrow"><?php echo esc_html( fc_mod( 'company_name' ) ); ?></p>
			<h1 class="fc-hero__title"><?php esc_html_e( 'Mitra Pelatihan dan Sertifikasi K3 untuk Tenaga Kerja Profesional', 'fresh-consultant' ); ?></h1>
			<p class="fc-hero__lead"><?php esc_html_e( 'Lembaga pelatihan dan konsultasi pengembangan SDM serta Keselamatan dan Kesehatan Kerja (K3) berbasis di Yogyakarta untuk kebutuhan publik maupun in-house perusahaan.', 'fresh-consultant' ); ?></p>
			<div class="fc-hero__actions">
				<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( $archive_url ); ?>">
					<?php esc_html_e( 'Lihat Program Pelatihan', 'fresh-consultant' ); ?>
				</a>
				<?php if ( $register_url ) : ?>
					<a class="fc-btn fc-btn--ghost" href="<?php echo esc_url( $register_url ); ?>">
						<?php esc_html_e( 'Daftarkan Kebutuhan', 'fresh-consultant' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<section class="fc-home-section">
	<div class="fc-container">
		<div class="fc-section-head">
			<div>
				<h2 class="fc-section-title"><?php esc_html_e( 'Jenis Program Pelatihan', 'fresh-consultant' ); ?></h2>
				<p class="fc-section-sub"><?php esc_html_e( 'Pilih jalur pembinaan sesuai kebutuhan sertifikasi dan kompetensi tim Anda.', 'fresh-consultant' ); ?></p>
			</div>
		</div>

		<div class="fc-service-grid">
			<a class="fc-service-card" href="<?php echo esc_url( add_query_arg( 'jenis', 'sertifikasi', $archive_url ) . '#sertifikasi' ); ?>">
				<span class="fc-service-card__icon"><?php echo fc_icon( 'clipboard-check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h3 class="fc-service-card__title"><?php esc_html_e( 'Program Sertifikasi', 'fresh-consultant' ); ?></h3>
				<p class="fc-service-card__desc"><?php esc_html_e( 'Pembinaan dan sertifikasi kompetensi K3 serta teknik operasional sesuai regulasi KEMNAKER RI dan BNSP.', 'fresh-consultant' ); ?></p>
				<span class="fc-service-card__link"><?php esc_html_e( 'Lihat program sertifikasi', 'fresh-consultant' ); ?></span>
			</a>

			<a class="fc-service-card" href="<?php echo esc_url( add_query_arg( 'jenis', 'non-sertifikasi', $archive_url ) . '#non-sertifikasi' ); ?>">
				<span class="fc-service-card__icon"><?php echo fc_icon( 'presentation' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h3 class="fc-service-card__title"><?php esc_html_e( 'Program Non Sertifikasi', 'fresh-consultant' ); ?></h3>
				<p class="fc-service-card__desc"><?php esc_html_e( 'Workshop praktis, penyusunan dokumen K3, manajemen risiko, dan pelatihan in-house yang disesuaikan kebutuhan perusahaan.', 'fresh-consultant' ); ?></p>
				<span class="fc-service-card__link"><?php esc_html_e( 'Lihat program non sertifikasi', 'fresh-consultant' ); ?></span>
			</a>
		</div>
	</div>
</section>

<?php if ( $featured->have_posts() ) : ?>
	<section class="fc-training-section fc-training-section--tinted">
		<div class="fc-container">
			<div class="fc-section-head">
				<h2 class="fc-section-title"><?php esc_html_e( 'Program Pelatihan Terbaru', 'fresh-consultant' ); ?></h2>
				<a class="fc-btn fc-btn--outline" href="<?php echo esc_url( $archive_url ); ?>">
					<?php esc_html_e( 'Lihat Semua Pelatihan', 'fresh-consultant' ); ?>
				</a>
			</div>

			<div class="fc-card-grid">
				<?php
				while ( $featured->have_posts() ) :
					$featured->the_post();
					get_template_part( 'template-parts/training-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $latest_posts->have_posts() ) : ?>
	<section class="fc-home-section">
		<div class="fc-container">
			<div class="fc-section-head">
				<h2 class="fc-section-title"><?php esc_html_e( 'Artikel & Aktivitas Terbaru', 'fresh-consultant' ); ?></h2>
				<?php
				$posts_page = (int) get_option( 'page_for_posts' );
				if ( $posts_page ) :
					?>
					<a class="fc-btn fc-btn--outline" href="<?php echo esc_url( get_permalink( $posts_page ) ); ?>">
						<?php esc_html_e( 'Lihat Semua Artikel', 'fresh-consultant' ); ?>
					</a>
				<?php endif; ?>
			</div>

			<div class="fc-post-grid">
				<?php
				while ( $latest_posts->have_posts() ) :
					$latest_posts->the_post();
					?>
					<article <?php post_class( 'fc-post-card' ); ?>>
						<p class="fc-post-card__date"><?php echo esc_html( get_the_date() ); ?></p>
						<h3 class="fc-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<div class="fc-post-card__excerpt"><?php the_excerpt(); ?></div>
						<a class="fc-post-card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Baca selengkapnya', 'fresh-consultant' ); ?></a>
					</article>
				<?php endwhile; ?>
				<?php wp_reset_postdata(); ?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php if ( $register_url ) : ?>
	<section class="fc-cta-band">
		<div class="fc-container fc-cta-band__inner">
			<div>
				<h2 class="fc-cta-band__title"><?php esc_html_e( 'Butuh pelatihan khusus untuk tim perusahaan Anda?', 'fresh-consultant' ); ?></h2>
				<p class="fc-cta-band__desc"><?php esc_html_e( 'Sampaikan topik, jumlah peserta, dan jadwal yang diinginkan melalui formulir pendaftaran bertahap.', 'fresh-consultant' ); ?></p>
			</div>
			<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( $register_url ); ?>">
				<?php esc_html_e( 'Daftarkan Kebutuhan Pelatihan', 'fresh-consultant' ); ?>
			</a>
		</div>
	</section>
<?php endif; ?>

<?php
get_footer();
