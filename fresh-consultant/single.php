<?php
/**
 * Single post template.
 *
 * @package FreshConsultant
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<section class="fc-page-header">
			<div class="fc-container fc-container--narrow">
				<p class="fc-page-header__meta"><?php echo esc_html( get_the_date() ); ?></p>
				<h1 class="fc-page-header__title"><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="fc-page-section">
			<div class="fc-container fc-container--narrow">
				<div class="fc-prose">
					<?php the_content(); ?>
				</div>
			</div>
		</section>
	</article>
	<?php
endwhile;
get_footer();
