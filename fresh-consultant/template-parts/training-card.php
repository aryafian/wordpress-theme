<?php
/**
 * Single training card used in listing sections and related trainings.
 *
 * @package FreshConsultant
 */

defined( 'ABSPATH' ) || exit;

$post_id  = get_the_ID();
$metode   = fc_first_term( $post_id, 'metode_pelatihan' );
$kategori = fc_first_term( $post_id, 'kategori_pelatihan' );
$lokasi   = fc_first_term( $post_id, 'lokasi_pelatihan' );
$tanggal  = fc_format_date( (string) get_post_meta( $post_id, '_fc_tanggal', true ) );

$meta_parts = array_filter( array( $kategori, $lokasi ) );
?>
<article <?php post_class( 'fc-card' ); ?>>
	<a class="fc-card__link" href="<?php the_permalink(); ?>">
		<div class="fc-card__media">
			<?php if ( $metode ) : ?>
				<span class="fc-card__badge"><?php echo esc_html( $metode ); ?></span>
			<?php endif; ?>
			<?php echo fc_training_thumb( $post_id, 'fc-card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<div class="fc-card__body">
			<h3 class="fc-card__title"><?php the_title(); ?></h3>

			<?php if ( $meta_parts ) : ?>
				<p class="fc-card__meta"><?php echo esc_html( implode( ' | ', $meta_parts ) ); ?></p>
			<?php endif; ?>

			<?php if ( $tanggal ) : ?>
				<p class="fc-card__date">
					<?php echo fc_icon( 'calendar', 'fc-card__date-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span><?php echo esc_html( $tanggal ); ?></span>
				</p>
			<?php endif; ?>
		</div>
	</a>
</article>
