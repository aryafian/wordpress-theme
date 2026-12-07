<?php
/**
 * Shared training listing view (front page, pelatihan archive, taxonomy archives).
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

$filters    = fc_listing_filters();
$has_filter = fc_has_active_filters( $filters );
$action_url = fc_listing_action_url();
$base_url   = fc_listing_base_url( $filters );
$sections   = fc_listing_sections( $filters );
$hero_img   = absint( fc_mod( 'hero_image' ) );
$hero_url   = $hero_img ? wp_get_attachment_image_url( $hero_img, 'full' ) : FC_URI . '/assets/images/hero-training.jpg';

$eyebrow = fc_mod( 'hero_eyebrow' );
$heading = fc_mod( 'hero_title' );
if ( is_tax() ) {
	$term    = get_queried_object();
	$eyebrow = __( 'Program Pelatihan', 'fresh-consultant' );
	$heading = $term->name;
}

$filter_selects = array(
	'kategori' => array( __( 'Kategori', 'fresh-consultant' ), 'kategori_pelatihan' ),
	'metode'   => array( __( 'Metode', 'fresh-consultant' ), 'metode_pelatihan' ),
	'jenis'    => array( __( 'Sertifikasi', 'fresh-consultant' ), 'jenis_sertifikasi' ),
	'lokasi'   => array( __( 'Lokasi', 'fresh-consultant' ), 'lokasi_pelatihan' ),
);
?>

<section class="fc-hero <?php echo $hero_url ? 'fc-hero--has-image' : ''; ?>"<?php echo $hero_url ? ' style="--fc-hero-bg: url(' . esc_url( $hero_url ) . ');"' : ''; ?>>
	<div class="fc-hero__scrim" aria-hidden="true"></div>
	<div class="fc-container">
		<div class="fc-hero__content">
			<?php if ( $eyebrow ) : ?>
				<p class="fc-hero__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<h1 class="fc-hero__title"><?php echo esc_html( $heading ); ?></h1>
		</div>
	</div>
</section>

<section class="fc-filter-bar" aria-label="<?php esc_attr_e( 'Pencarian dan filter pelatihan', 'fresh-consultant' ); ?>">
	<div class="fc-container">
		<form class="fc-filter-form" method="get" action="<?php echo esc_url( $action_url ); ?>" data-listing-form>
			<div class="fc-filter-form__search">
				<label class="screen-reader-text" for="fc-search-input"><?php esc_html_e( 'Cari pelatihan atau kompetensi', 'fresh-consultant' ); ?></label>
				<div class="fc-search-field">
					<?php echo fc_icon( 'search', 'fc-search-field__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<input
						id="fc-search-input"
						type="search"
						name="cari"
						value="<?php echo esc_attr( $filters['cari'] ); ?>"
						placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>"
					>
				</div>
				<button type="submit" class="fc-btn fc-btn--primary"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
			</div>

			<div class="fc-filter-form__selects">
				<?php foreach ( $filter_selects as $param => $conf ) : ?>
					<?php
					list( $label, $taxonomy ) = $conf;
					$terms                    = fc_filter_terms( $taxonomy );
					$select_id                = 'fc-filter-' . $param;
					?>
					<div class="fc-select-wrap">
						<label class="screen-reader-text" for="<?php echo esc_attr( $select_id ); ?>"><?php echo esc_html( $label ); ?></label>
						<select id="<?php echo esc_attr( $select_id ); ?>" name="<?php echo esc_attr( $param ); ?>" class="fc-select <?php echo '' !== $filters[ $param ] ? 'is-active' : ''; ?>" data-auto-submit>
							<option value=""><?php echo esc_html( $label ); ?></option>
							<?php foreach ( $terms as $term ) : ?>
								<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $filters[ $param ], $term->slug ); ?>>
									<?php echo esc_html( $term->name ); ?>
								</option>
							<?php endforeach; ?>
						</select>
						<?php echo fc_icon( 'chevron-down', 'fc-select-wrap__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
				<?php endforeach; ?>

				<div class="fc-select-wrap">
					<label class="screen-reader-text" for="fc-filter-urut"><?php esc_html_e( 'Urutan', 'fresh-consultant' ); ?></label>
					<select id="fc-filter-urut" name="urut" class="fc-select <?php echo 'terbaru' !== $filters['urut'] ? 'is-active' : ''; ?>" data-auto-submit>
						<?php foreach ( fc_sort_options() as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $filters['urut'], $value ); ?>>
								<?php echo esc_html( 'terbaru' === $value ? __( 'Urutan: Terbaru', 'fresh-consultant' ) : $label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<?php echo fc_icon( 'chevron-down', 'fc-select-wrap__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<?php if ( $has_filter ) : ?>
					<a class="fc-filter-reset" href="<?php echo esc_url( $action_url ); ?>" data-filter-reset>
						<?php esc_html_e( 'Reset filter', 'fresh-consultant' ); ?>
					</a>
				<?php endif; ?>
			</div>
		</form>
	</div>
</section>

<div id="fc-listing-results" class="fc-listing-results" data-listing-results aria-live="polite">
	<?php foreach ( $sections as $index => $section ) : ?>
		<?php
		$param = fc_page_param( $section['slug'] );
		$paged = fc_current_page( $param );
		$query = fc_training_query( $filters, $section['term'], $paged );
		$is_alt = ( 1 === $index % 2 );
		?>
		<section id="<?php echo esc_attr( $section['slug'] ); ?>" class="fc-training-section <?php echo $is_alt ? 'fc-training-section--tinted' : ''; ?>">
			<div class="fc-container">
				<div class="fc-section-head">
					<h2 class="fc-section-title"><?php echo esc_html( $section['title'] ); ?></h2>
					<?php if ( $has_filter ) : ?>
						<p class="fc-section-count">
							<?php
							printf(
								/* translators: %d: number of matching trainings. */
								esc_html( _n( '%d program ditemukan', '%d program ditemukan', (int) $query->found_posts, 'fresh-consultant' ) ),
								(int) $query->found_posts
							);
							?>
						</p>
					<?php endif; ?>
				</div>

				<?php if ( $query->have_posts() ) : ?>
					<div class="fc-card-grid">
						<?php
						while ( $query->have_posts() ) :
							$query->the_post();
							get_template_part( 'template-parts/training-card' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>

					<?php
					fc_pagination(
						$paged,
						(int) $query->max_num_pages,
						$param,
						$base_url,
						$section['slug'],
						/* translators: %s: section title. */
						sprintf( __( 'Halaman %s', 'fresh-consultant' ), $section['title'] )
					);
					?>
				<?php else : ?>
					<div class="fc-empty-state">
						<p class="fc-empty-state__title">
							<?php
							echo $has_filter
								? esc_html__( 'Tidak ada pelatihan yang cocok dengan filter Anda.', 'fresh-consultant' )
								: esc_html__( 'Belum ada program pelatihan pada bagian ini.', 'fresh-consultant' );
							?>
						</p>
						<p class="fc-empty-state__desc">
							<?php
							echo $has_filter
								? esc_html__( 'Coba ubah kata kunci pencarian atau hapus sebagian filter untuk melihat semua program yang tersedia.', 'fresh-consultant' )
								: esc_html__( 'Program pelatihan baru dapat ditambahkan melalui menu Pelatihan di WP Admin.', 'fresh-consultant' );
							?>
						</p>
						<?php if ( $has_filter ) : ?>
							<a class="fc-btn fc-btn--outline" href="<?php echo esc_url( $action_url ); ?>" data-filter-reset>
								<?php esc_html_e( 'Tampilkan semua pelatihan', 'fresh-consultant' ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	<?php endforeach; ?>
</div>
