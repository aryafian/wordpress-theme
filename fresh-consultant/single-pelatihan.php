<?php
/**
 * Single training detail template.
 *
 * @package FreshConsultant
 */

get_header();

while ( have_posts() ) :
	the_post();
	$post_id      = get_the_ID();
	$penyelenggara = (string) get_post_meta( $post_id, '_fc_penyelenggara', true );
	$tanggal_raw  = (string) get_post_meta( $post_id, '_fc_tanggal', true );
	$tanggal      = fc_format_date( $tanggal_raw );
	$durasi       = (string) get_post_meta( $post_id, '_fc_durasi', true );
	$info         = (string) get_post_meta( $post_id, '_fc_info', true );
	$lokasi       = fc_first_term( $post_id, 'lokasi_pelatihan' );
	$metode       = fc_first_term( $post_id, 'metode_pelatihan' );

	$modules      = fc_get_modules( $post_id );
	$requirements = fc_get_lines( $post_id, '_fc_persyaratan' );
	$facilities   = fc_get_lines( $post_id, '_fc_fasilitas' );
	$methods      = fc_get_lines( $post_id, '_fc_metode_training' );
	$schedules    = fc_get_schedule( $post_id );

	// Tabs only list sections that actually exist on this training (R-24).
	$tabs = array(
		'overview' => __( 'Overview', 'fresh-consultant' ),
	);
	if ( $modules ) {
		$tabs['kurikulum'] = __( 'Kurikulum', 'fresh-consultant' );
	}
	if ( $requirements ) {
		$tabs['persyaratan'] = __( 'Persyaratan', 'fresh-consultant' );
	}
	if ( $facilities ) {
		$tabs['fasilitas'] = __( 'Fasilitas', 'fresh-consultant' );
	}
	if ( $methods ) {
		$tabs['metode'] = __( 'Training Method', 'fresh-consultant' );
	}
	if ( $schedules ) {
		$tabs['jadwal'] = __( 'Jadwal', 'fresh-consultant' );
	}

	$jenis_terms = get_the_terms( $post_id, 'jenis_sertifikasi' );
	$related_args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'post__not_in'   => array( $post_id ), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in
	);
	if ( $jenis_terms && ! is_wp_error( $jenis_terms ) ) {
		$related_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'jenis_sertifikasi',
				'field'    => 'term_id',
				'terms'    => $jenis_terms[0]->term_id,
			),
		);
	}
	$related = new WP_Query( $related_args );
	?>

	<section class="fc-detail-hero">
		<div class="fc-container fc-detail-hero__grid">
			<div class="fc-detail-hero__text">
				<h1 class="fc-detail-hero__title"><?php the_title(); ?></h1>

				<?php if ( $info ) : ?>
					<p class="fc-detail-hero__note">
						<?php echo fc_icon( 'check-circle', 'fc-detail-hero__note-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $info ); ?></span>
					</p>
				<?php endif; ?>

				<div class="fc-detail-hero__cta">
					<a class="fc-btn fc-btn--primary" href="#form-pendaftaran" data-scroll-focus="#fc-detail-nama">
						<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
					</a>
				</div>
			</div>

			<div class="fc-detail-hero__media">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'fc-detail', array( 'class' => 'fc-detail-hero__img' ) ); ?>
				<?php else : ?>
					<div class="fc-detail-hero__placeholder">
						<?php echo fc_icon( 'helmet' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Foto pelatihan (atur di Featured Image)', 'fresh-consultant' ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="fc-meta-strip" aria-label="<?php esc_attr_e( 'Ringkasan pelatihan', 'fresh-consultant' ); ?>">
		<div class="fc-container fc-meta-strip__grid">
			<div class="fc-meta-item">
				<?php echo fc_icon( 'building', 'fc-meta-item__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="fc-meta-item__value"><?php echo esc_html( $penyelenggara ? $penyelenggara : fc_mod( 'company_name' ) ); ?></span>
			</div>

			<div class="fc-meta-item">
				<?php echo fc_icon( 'calendar', 'fc-meta-item__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="fc-meta-item__value">
					<?php
					if ( $tanggal && $durasi ) {
						echo esc_html( $tanggal . ' (' . $durasi . ')' );
					} elseif ( $tanggal ) {
						echo esc_html( $tanggal );
					} elseif ( $durasi ) {
						echo esc_html( $durasi );
					} else {
						esc_html_e( 'Jadwal menyusul', 'fresh-consultant' );
					}
					?>
				</span>
			</div>

			<div class="fc-meta-item">
				<?php echo fc_icon( 'map-pin', 'fc-meta-item__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="fc-meta-item__value">
					<?php
					$place = array_filter( array( $lokasi, $metode ) );
					echo esc_html( $place ? implode( ' · ', $place ) : __( 'Sesuai jadwal', 'fresh-consultant' ) );
					?>
				</span>
			</div>
		</div>
	</section>

	<nav class="fc-tabs" aria-label="<?php esc_attr_e( 'Navigasi bagian pelatihan', 'fresh-consultant' ); ?>" data-detail-tabs>
		<div class="fc-container">
			<ul class="fc-tabs__list">
				<?php $first = true; ?>
				<?php foreach ( $tabs as $id => $label ) : ?>
					<li>
						<a class="fc-tabs__link <?php echo $first ? 'is-active' : ''; ?>" href="#<?php echo esc_attr( $id ); ?>" data-tab-link="<?php echo esc_attr( $id ); ?>">
							<?php echo esc_html( $label ); ?>
						</a>
					</li>
					<?php $first = false; ?>
				<?php endforeach; ?>
			</ul>
		</div>
	</nav>

	<div class="fc-detail-body">
		<div class="fc-container fc-detail-body__grid">
			<div class="fc-detail-content">
				<section id="overview" class="fc-detail-section" data-tab-section="overview">
					<h2 class="fc-detail-section__title"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
					<div class="fc-prose">
						<?php the_content(); ?>
					</div>
				</section>

				<?php if ( $modules ) : ?>
					<section id="kurikulum" class="fc-detail-section" data-tab-section="kurikulum">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant' ); ?></h2>
						<div class="fc-accordion-list">
							<?php foreach ( $modules as $idx => $group ) : ?>
								<?php $panel_id = 'fc-modul-panel-' . (int) $idx; ?>
								<div class="fc-accordion" data-accordion>
									<h3 class="fc-accordion__heading">
										<button
											type="button"
											class="fc-accordion__trigger"
											aria-expanded="true"
											aria-controls="<?php echo esc_attr( $panel_id ); ?>"
											data-accordion-trigger
										>
											<span><?php echo esc_html( $group['title'] ); ?></span>
											<?php echo fc_icon( 'chevron-down', 'fc-accordion__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</button>
									</h3>
									<div id="<?php echo esc_attr( $panel_id ); ?>" class="fc-accordion__panel" data-accordion-panel>
										<ul class="fc-list-card__items">
											<?php foreach ( $group['items'] as $item ) : ?>
												<li>
													<?php echo fc_icon( 'file-text', 'fc-list-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
													<span><?php echo esc_html( $item ); ?></span>
												</li>
											<?php endforeach; ?>
										</ul>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $requirements ) : ?>
					<section id="persyaratan" class="fc-detail-section" data-tab-section="persyaratan">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Persyaratan Peserta', 'fresh-consultant' ); ?></h2>
						<div class="fc-list-card">
							<ul class="fc-list-card__items">
								<?php foreach ( $requirements as $req ) : ?>
									<li>
										<?php echo fc_icon( 'clipboard-check', 'fc-list-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( $req ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $facilities ) : ?>
					<section id="fasilitas" class="fc-detail-section" data-tab-section="fasilitas">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Fasilitas', 'fresh-consultant' ); ?></h2>
						<div class="fc-list-card">
							<ul class="fc-list-card__items">
								<?php foreach ( $facilities as $fac ) : ?>
									<li>
										<?php echo fc_icon( 'package', 'fc-list-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( $fac ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $methods ) : ?>
					<section id="metode" class="fc-detail-section" data-tab-section="metode">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Training Method', 'fresh-consultant' ); ?></h2>
						<div class="fc-list-card">
							<ul class="fc-list-card__items">
								<?php foreach ( $methods as $m ) : ?>
									<li>
										<?php echo fc_icon( 'presentation', 'fc-list-card__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( $m ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</section>
				<?php endif; ?>

				<?php if ( $schedules ) : ?>
					<section id="jadwal" class="fc-detail-section" data-tab-section="jadwal">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
						<div class="fc-table-wrap">
							<table class="fc-schedule-table">
								<thead>
									<tr>
										<th scope="col"><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Waktu', 'fresh-consultant' ); ?></th>
										<th scope="col"><?php esc_html_e( 'Lokasi', 'fresh-consultant' ); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ( $schedules as $row ) : ?>
										<tr>
											<td data-label="<?php esc_attr_e( 'Tanggal', 'fresh-consultant' ); ?>">
												<span class="fc-schedule-table__date">
													<?php echo fc_icon( 'calendar', 'fc-schedule-table__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
													<span><?php echo esc_html( $row['tanggal'] ); ?></span>
												</span>
											</td>
											<td data-label="<?php esc_attr_e( 'Waktu', 'fresh-consultant' ); ?>"><?php echo esc_html( $row['waktu'] ? $row['waktu'] : '08.00 - 16.00 WIB' ); ?></td>
											<td data-label="<?php esc_attr_e( 'Lokasi', 'fresh-consultant' ); ?>"><?php echo esc_html( $row['lokasi'] ? $row['lokasi'] : $lokasi ); ?></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</section>
				<?php endif; ?>
			</div>

			<aside class="fc-detail-sidebar" aria-label="<?php esc_attr_e( 'Formulir pendaftaran pelatihan', 'fresh-consultant' ); ?>">
				<div id="form-pendaftaran" class="fc-sidebar-card">
					<h2 class="screen-reader-text"><?php esc_html_e( 'Formulir Pendaftaran Pelatihan', 'fresh-consultant' ); ?></h2>
					<?php fc_registration_notice(); ?>

					<form class="fc-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-ajax-form="detail">
						<?php fc_registration_hidden_fields( 'detail' ); ?>
						<input type="hidden" name="pelatihan_id" value="<?php echo (int) $post_id; ?>">

						<div class="fc-form__status" data-form-status aria-live="polite"></div>

						<div class="fc-field">
							<label class="fc-field__label" for="fc-detail-nama">
								<?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="fc-req" aria-hidden="true">*</span>
							</label>
							<input id="fc-detail-nama" class="fc-input" type="text" name="nama" required autocomplete="name" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap', 'fresh-consultant' ); ?>" aria-describedby="fc-detail-nama-err">
							<p id="fc-detail-nama-err" class="fc-field__error" data-error-for="nama"></p>
						</div>

						<div class="fc-field">
							<label class="fc-field__label" for="fc-detail-perusahaan">
								<?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?>
							</label>
							<input id="fc-detail-perusahaan" class="fc-input" type="text" name="perusahaan" autocomplete="organization" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>" aria-describedby="fc-detail-perusahaan-err">
							<p id="fc-detail-perusahaan-err" class="fc-field__error" data-error-for="perusahaan"></p>
						</div>

						<div class="fc-field">
							<label class="fc-field__label" for="fc-detail-email">
								<?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="fc-req" aria-hidden="true">*</span>
							</label>
							<input id="fc-detail-email" class="fc-input" type="email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'nama@perusahaan.com', 'fresh-consultant' ); ?>" aria-describedby="fc-detail-email-err">
							<p id="fc-detail-email-err" class="fc-field__error" data-error-for="email"></p>
						</div>

						<div class="fc-field">
							<label class="fc-field__label" for="fc-detail-whatsapp">
								<?php esc_html_e( 'No. WhatsApp', 'fresh-consultant' ); ?> <span class="fc-req" aria-hidden="true">*</span>
							</label>
							<input id="fc-detail-whatsapp" class="fc-input" type="tel" name="whatsapp" required autocomplete="tel" placeholder="<?php esc_attr_e( '08xxxxxxxxxx', 'fresh-consultant' ); ?>" aria-describedby="fc-detail-whatsapp-err">
							<p id="fc-detail-whatsapp-err" class="fc-field__error" data-error-for="whatsapp"></p>
						</div>

						<div class="fc-field">
							<label class="fc-field__label" for="fc-detail-jadwal">
								<?php esc_html_e( 'Pilih Jadwal', 'fresh-consultant' ); ?> <span class="fc-req" aria-hidden="true">*</span>
							</label>
							<div class="fc-select-wrap fc-select-wrap--full">
								<select id="fc-detail-jadwal" class="fc-input fc-input--select" name="jadwal" required aria-describedby="fc-detail-jadwal-err">
									<option value=""><?php esc_html_e( 'Pilih jadwal pelatihan', 'fresh-consultant' ); ?></option>
									<?php if ( $schedules ) : ?>
										<?php foreach ( $schedules as $row ) : ?>
											<option value="<?php echo esc_attr( $row['tanggal'] ); ?>">
												<?php echo esc_html( $row['tanggal'] . ( $row['lokasi'] ? ' - ' . $row['lokasi'] : '' ) ); ?>
											</option>
										<?php endforeach; ?>
									<?php else : ?>
										<option value="menyusul"><?php esc_html_e( 'Menunggu jadwal berikutnya', 'fresh-consultant' ); ?></option>
									<?php endif; ?>
								</select>
								<?php echo fc_icon( 'chevron-down', 'fc-select-wrap__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<p id="fc-detail-jadwal-err" class="fc-field__error" data-error-for="jadwal"></p>
						</div>

						<div class="fc-field">
							<label class="fc-field__label" for="fc-detail-jumlah">
								<?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?> <span class="fc-req" aria-hidden="true">*</span>
							</label>
							<div class="fc-select-wrap fc-select-wrap--full">
								<select id="fc-detail-jumlah" class="fc-input fc-input--select" name="jumlah" required aria-describedby="fc-detail-jumlah-err">
									<option value=""><?php esc_html_e( 'Pilih jumlah peserta', 'fresh-consultant' ); ?></option>
									<?php foreach ( fc_participant_options() as $val => $opt_label ) : ?>
										<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $opt_label ); ?></option>
									<?php endforeach; ?>
								</select>
								<?php echo fc_icon( 'chevron-down', 'fc-select-wrap__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<p id="fc-detail-jumlah-err" class="fc-field__error" data-error-for="jumlah"></p>
						</div>

						<div class="fc-field">
							<label class="fc-field__label" for="fc-detail-catatan">
								<?php esc_html_e( 'Catatan', 'fresh-consultant' ); ?>
							</label>
							<textarea id="fc-detail-catatan" class="fc-input fc-input--textarea" name="catatan" rows="3" placeholder="<?php esc_attr_e( 'Tuliskan pertanyaan atau kebutuhan khusus (opsional)', 'fresh-consultant' ); ?>"></textarea>
						</div>

						<button type="submit" class="fc-btn fc-btn--primary fc-btn--full" data-submit-btn>
							<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
						</button>
					</form>
				</div>
			</aside>
		</div>
	</div>

	<?php if ( $related->have_posts() ) : ?>
		<section class="fc-related">
			<div class="fc-container">
				<h2 class="fc-section-title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
				<div class="fc-card-grid">
					<?php
					while ( $related->have_posts() ) :
						$related->the_post();
						get_template_part( 'template-parts/training-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

<?php
endwhile;

get_footer();
