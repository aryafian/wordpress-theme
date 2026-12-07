<?php
/**
 * Standard page template with 4:2 hero banner for Tentang Kami & Kontak.
 *
 * @package FreshConsultant
 */

get_header();
while ( have_posts() ) :
	the_post();
	$is_hero_page = is_page( array( 'tentang-kami', 'kontak' ) );
	$hero_slug    = is_page( 'tentang-kami' ) ? 'tentang' : ( is_page( 'kontak' ) ? 'kontak' : '' );
	$hero_url     = $is_hero_page ? ( has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'full' ) : fc_page_hero_image( $hero_slug ) ) : '';
	?>

	<?php if ( $is_hero_page ) : ?>
		<section class="fc-hero fc-hero--ratio fc-hero--has-image" style="--fc-hero-bg: url('<?php echo esc_url( $hero_url ); ?>');">
			<div class="fc-hero__scrim" aria-hidden="true"></div>
			<div class="fc-container">
				<div class="fc-hero__content">
					<p class="fc-hero__eyebrow"><?php echo esc_html( fc_mod( 'company_name' ) ); ?></p>
					<h1 class="fc-hero__title"><?php the_title(); ?></h1>
				</div>
			</div>
		</section>
	<?php else : ?>
		<section class="fc-page-header">
			<div class="fc-container">
				<h1 class="fc-page-header__title"><?php the_title(); ?></h1>
			</div>
		</section>
	<?php endif; ?>

	<section class="fc-page-section">
		<div class="fc-container fc-container--narrow">
			<div class="fc-prose">
				<?php the_content(); ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
