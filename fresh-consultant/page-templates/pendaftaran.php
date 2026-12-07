<?php
/**
 * Template Name: Pendaftaran Pelatihan
 *
 * Three-step training needs registration form.
 *
 * @package FreshConsultant
 */

get_header();

$reg_img   = absint( fc_mod( 'register_image' ) );
$reg_title = fc_mod( 'register_title' );
$reg_sub   = fc_mod( 'register_subtitle' );
?>

<section class="fc-register-wrap">
	<div class="fc-container">
		<div class="fc-register-card">
			<div class="fc-register-card__aside">
				<div class="fc-register-card__aside-copy">
					<h1 class="fc-register-card__title"><?php echo esc_html( $reg_title ); ?></h1>
					<?php if ( $reg_sub ) : ?>
						<p class="fc-register-card__subtitle"><?php echo esc_html( $reg_sub ); ?></p>
					<?php endif; ?>
				</div>

				<div class="fc-register-card__aside-media">
					<?php if ( $reg_img ) : ?>
						<?php echo wp_get_attachment_image( $reg_img, 'large', false, array( 'class' => 'fc-register-card__img', 'alt' => '' ) ); ?>
					<?php else : ?>
						<div class="fc-register-card__placeholder" aria-hidden="true">
							<?php echo fc_icon( 'helmet' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php esc_html_e( 'Foto ilustrasi (atur di Customizer)', 'fresh-consultant' ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="fc-register-card__body" id="form-pendaftaran">
				<h2 class="fc-register-card__heading"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant' ); ?></h2>

				<div class="fc-stepper" data-stepper>
					<div class="fc-stepper__bars" role="progressbar" aria-valuemin="1" aria-valuemax="3" aria-valuenow="1" aria-label="<?php esc_attr_e( 'Kemajuan pendaftaran', 'fresh-consultant' ); ?>" data-stepper-progress>
						<span class="fc-stepper__bar is-active" data-step-bar="1"></span>
						<span class="fc-stepper__bar" data-step-bar="2"></span>
						<span class="fc-stepper__bar" data-step-bar="3"></span>
					</div>
					<div class="fc-stepper__meta">
						<span class="fc-stepper__count" data-step-count><?php esc_html_e( 'Langkah 1 dari 3', 'fresh-consultant' ); ?></span>
						<span class="fc-stepper__label" data-step-label><?php esc_html_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?></span>
					</div>
				</div>

				<?php fc_registration_notice(); ?>

				<form class="fc-form fc-wizard" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-ajax-form="kebutuhan" data-wizard>
					<?php fc_registration_hidden_fields( 'kebutuhan' ); ?>

					<div class="fc-form__status" data-form-status aria-live="polite"></div>

					<fieldset class="fc-wizard__step is-active" data-step="1" data-step-name="<?php esc_attr_e( 'Kebutuhan Pelatihan', 'fresh-consultant' ); ?>">
						<legend class="fc-wizard__legend"><?php esc_html_e( 'Informasi Pelatihan', 'fresh-consultant' ); ?></legend>

						<div class="fc-field-row">
							<div class="fc-field">
								<label class="fc-field__label" for="fc-reg-judul"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?></label>
								<input id="fc-reg-judul" class="fc-input" type="text" name="judul" placeholder="<?php esc_attr_e( 'Masukkan judul pelatihan', 'fresh-consultant' ); ?>" aria-describedby="fc-reg-judul-err">
								<p id="fc-reg-judul-err" class="fc-field__error" data-error-for="judul"></p>
							</div>

							<div class="fc-field">
								<label class="fc-field__label" for="fc-reg-jumlah"><?php esc_html_e( 'Jumlah Peserta', 'fresh-consultant' ); ?></label>
								<input id="fc-reg-jumlah" class="fc-input" type="number" name="jumlah" min="1" max="10000" inputmode="numeric" placeholder="<?php esc_attr_e( 'Contoh: 10', 'fresh-consultant' ); ?>" aria-describedby="fc-reg-jumlah-err">
								<p id="fc-reg-jumlah-err" class="fc-field__error" data-error-for="jumlah"></p>
							</div>
						</div>

						<div class="fc-field">
							<label class="fc-field__label" for="fc-reg-perusahaan">
								<?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?> <span class="fc-req" aria-hidden="true">*</span>
							</label>
							<input id="fc-reg-perusahaan" class="fc-input" type="text" name="perusahaan" required autocomplete="organization" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'fresh-consultant' ); ?>" aria-describedby="fc-reg-perusahaan-err">
							<p id="fc-reg-perusahaan-err" class="fc-field__error" data-error-for="perusahaan"></p>
						</div>

						<div class="fc-wizard__actions fc-wizard__actions--end">
							<button type="button" class="fc-btn fc-btn--primary" data-wizard-next>
								<span><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
								<?php echo fc_icon( 'chevron-right', 'fc-btn__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					</fieldset>

					<fieldset class="fc-wizard__step" data-step="2" data-step-name="<?php esc_attr_e( 'Data Kontak', 'fresh-consultant' ); ?>">
						<legend class="fc-wizard__legend"><?php esc_html_e( 'Data Penanggung Jawab', 'fresh-consultant' ); ?></legend>

						<div class="fc-field-row">
							<div class="fc-field">
								<label class="fc-field__label" for="fc-reg-nama">
									<?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?> <span class="fc-req" aria-hidden="true">*</span>
								</label>
								<input id="fc-reg-nama" class="fc-input" type="text" name="nama" required autocomplete="name" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap', 'fresh-consultant' ); ?>" aria-describedby="fc-reg-nama-err">
								<p id="fc-reg-nama-err" class="fc-field__error" data-error-for="nama"></p>
							</div>

							<div class="fc-field">
								<label class="fc-field__label" for="fc-reg-jabatan"><?php esc_html_e( 'Jabatan / Divisi', 'fresh-consultant' ); ?></label>
								<input id="fc-reg-jabatan" class="fc-input" type="text" name="jabatan" autocomplete="organization-title" placeholder="<?php esc_attr_e( 'Contoh: HRD / HSE Officer', 'fresh-consultant' ); ?>" aria-describedby="fc-reg-jabatan-err">
								<p id="fc-reg-jabatan-err" class="fc-field__error" data-error-for="jabatan"></p>
							</div>
						</div>

						<div class="fc-field-row">
							<div class="fc-field">
								<label class="fc-field__label" for="fc-reg-email">
									<?php esc_html_e( 'Email', 'fresh-consultant' ); ?> <span class="fc-req" aria-hidden="true">*</span>
								</label>
								<input id="fc-reg-email" class="fc-input" type="email" name="email" required autocomplete="email" placeholder="<?php esc_attr_e( 'nama@perusahaan.com', 'fresh-consultant' ); ?>" aria-describedby="fc-reg-email-err">
								<p id="fc-reg-email-err" class="fc-field__error" data-error-for="email"></p>
							</div>

							<div class="fc-field">
								<label class="fc-field__label" for="fc-reg-whatsapp">
									<?php esc_html_e( 'No. WhatsApp', 'fresh-consultant' ); ?> <span class="fc-req" aria-hidden="true">*</span>
								</label>
								<input id="fc-reg-whatsapp" class="fc-input" type="tel" name="whatsapp" required autocomplete="tel" placeholder="<?php esc_attr_e( '08xxxxxxxxxx', 'fresh-consultant' ); ?>" aria-describedby="fc-reg-whatsapp-err">
								<p id="fc-reg-whatsapp-err" class="fc-field__error" data-error-for="whatsapp"></p>
							</div>
						</div>

						<div class="fc-wizard__actions">
							<button type="button" class="fc-btn fc-btn--outline" data-wizard-prev>
								<?php echo fc_icon( 'chevron-left', 'fc-btn__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?></span>
							</button>
							<button type="button" class="fc-btn fc-btn--primary" data-wizard-next>
								<span><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></span>
								<?php echo fc_icon( 'chevron-right', 'fc-btn__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</button>
						</div>
					</fieldset>

					<fieldset class="fc-wizard__step" data-step="3" data-step-name="<?php esc_attr_e( 'Detail Pelaksanaan', 'fresh-consultant' ); ?>">
						<legend class="fc-wizard__legend"><?php esc_html_e( 'Rencana Pelaksanaan', 'fresh-consultant' ); ?></legend>

						<div class="fc-field-row">
							<div class="fc-field">
								<label class="fc-field__label" for="fc-reg-metode"><?php esc_html_e( 'Metode Pelatihan', 'fresh-consultant' ); ?></label>
								<div class="fc-select-wrap fc-select-wrap--full">
									<select id="fc-reg-metode" class="fc-input fc-input--select" name="metode">
										<option value=""><?php esc_html_e( 'Pilih metode', 'fresh-consultant' ); ?></option>
										<?php foreach ( fc_method_options() as $val => $opt_label ) : ?>
											<option value="<?php echo esc_attr( $val ); ?>"><?php echo esc_html( $opt_label ); ?></option>
										<?php endforeach; ?>
									</select>
									<?php echo fc_icon( 'chevron-down', 'fc-select-wrap__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							</div>

							<div class="fc-field">
								<label class="fc-field__label" for="fc-reg-waktu"><?php esc_html_e( 'Perkiraan Waktu', 'fresh-consultant' ); ?></label>
								<input id="fc-reg-waktu" class="fc-input" type="month" name="waktu">
							</div>
						</div>

						<div class="fc-field">
							<label class="fc-field__label" for="fc-reg-lokasi"><?php esc_html_e( 'Lokasi Pelaksanaan', 'fresh-consultant' ); ?></label>
							<input id="fc-reg-lokasi" class="fc-input" type="text" name="lokasi" placeholder="<?php esc_attr_e( 'Contoh: Yogyakarta / In-house di lokasi perusahaan', 'fresh-consultant' ); ?>">
						</div>

						<div class="fc-field">
							<label class="fc-field__label" for="fc-reg-catatan"><?php esc_html_e( 'Catatan Tambahan', 'fresh-consultant' ); ?></label>
							<textarea id="fc-reg-catatan" class="fc-input fc-input--textarea" name="catatan" rows="3" placeholder="<?php esc_attr_e( 'Kebutuhan khusus, penawaran, atau pertanyaan lainnya (opsional)', 'fresh-consultant' ); ?>"></textarea>
						</div>

						<div class="fc-wizard__actions">
							<button type="button" class="fc-btn fc-btn--outline" data-wizard-prev>
								<?php echo fc_icon( 'chevron-left', 'fc-btn__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?></span>
							</button>
							<button type="submit" class="fc-btn fc-btn--primary" data-submit-btn>
								<?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?>
							</button>
						</div>
					</fieldset>
				</form>
			</div>
		</div>
	</div>
</section>

<?php
get_footer();
