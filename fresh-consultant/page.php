<?php
/**
 * Standard page template.
 *
 * @package FreshConsultant
 */

get_header();
while ( have_posts() ) :
	the_post();
	$hero_url = fc_hero_image_url();
	?>
	<section class="fc-hero fc-hero--has-image" style="--fc-hero-bg: url(<?php echo esc_url( $hero_url ); ?>);">
		<div class="fc-hero__scrim" aria-hidden="true"></div>
		<div class="fc-container">
			<div class="fc-hero__content">
				<p class="fc-hero__eyebrow"><?php echo esc_html( fc_mod( 'company_name' ) ); ?></p>
				<h1 class="fc-hero__title"><?php the_title(); ?></h1>
			</div>
		</div>
	</section>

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
