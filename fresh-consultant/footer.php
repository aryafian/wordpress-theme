<?php
/**
 * Site footer.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

$phone      = fc_mod( 'company_phone' );
$phone_href = preg_replace( '/[^\d+]/', '', $phone );
$email      = fc_mod( 'company_email' );
$socials    = fc_social_links();
?>
</main>

<footer class="fc-footer">
	<div class="fc-container">
		<div class="fc-footer__grid">
			<div class="fc-footer__company">
				<?php fc_logo( 'footer' ); ?>

				<p class="fc-footer__name"><?php echo esc_html( fc_mod( 'company_name' ) ); ?></p>

				<?php if ( fc_mod( 'company_address' ) ) : ?>
					<p class="fc-footer__address"><?php echo esc_html( fc_mod( 'company_address' ) ); ?></p>
				<?php endif; ?>

				<div class="fc-footer__badges">
					<div class="fc-footer__badge-group">
						<span class="fc-footer__badge-label"><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></span>
						<div class="fc-footer__badge-row">
							<?php echo fc_badge( 'badge_registered', 'ALPK3 INDONESIA', 'pill' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</div>
					<div class="fc-footer__badge-group">
						<span class="fc-footer__badge-label"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
						<div class="fc-footer__badge-row">
							<?php echo fc_badge( 'badge_cert_1', 'ISO', 'round' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<?php echo fc_badge( 'badge_cert_2', 'ISO', 'round' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
					</div>
				</div>
			</div>

			<div class="fc-footer__nav">
				<h2 class="fc-footer__heading"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'fc-footer__links',
						'fallback_cb'    => 'fc_menu_fallback',
						'depth'          => 1,
					)
				);
				?>
			</div>

			<div class="fc-footer__contact">
				<h2 class="fc-footer__heading"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h2>
				<ul class="fc-footer__contact-list">
					<?php if ( $phone ) : ?>
						<li>
							<a class="fc-contact-item" href="<?php echo esc_url( 'tel:' . $phone_href ); ?>">
								<span class="fc-contact-item__icon"><?php echo fc_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span>
									<span class="fc-contact-item__label"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></span>
									<span class="fc-contact-item__value"><?php echo esc_html( $phone ); ?></span>
								</span>
							</a>
						</li>
					<?php endif; ?>

					<?php if ( $email ) : ?>
						<li>
							<a class="fc-contact-item" href="<?php echo esc_url( 'mailto:' . $email ); ?>">
								<span class="fc-contact-item__icon"><?php echo fc_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<span>
									<span class="fc-contact-item__label"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></span>
									<span class="fc-contact-item__value"><?php echo esc_html( $email ); ?></span>
								</span>
							</a>
						</li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="fc-footer__bottom">
			<p class="fc-footer__copy">
				<?php
				printf(
					/* translators: 1: year, 2: company name. */
					esc_html__( 'Copyright %1$s. %2$s', 'fresh-consultant' ),
					esc_html( gmdate( 'Y' ) ),
					esc_html( fc_mod( 'company_name' ) )
				);
				?>
			</p>
			<?php if ( $socials ) : ?>
				<div class="fc-footer__social">
					<?php echo $socials; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</footer>

<div class="fc-toast-region" aria-live="polite" aria-atomic="true" data-toast-region></div>

<?php wp_footer(); ?>
</body>
</html>
