<?php
/**
 * Standard page template.
 *
 * @package FreshConsultant
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="fc-page-header">
		<div class="fc-container">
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
	<?php
endwhile;
get_footer();
