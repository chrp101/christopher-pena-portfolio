<?php
/**
 * Front Page Template
 *
 * Automatically renders the dynamic hi-tech portfolio homepage whether
 * WordPress Reading settings use "Your latest posts" or "A static page".
 *
 * @package Christopher_Pena_Portfolio
 */

get_header();

get_template_part( 'template-parts/front', 'showcase' );

// If a static front page has additional block/Elementor content, render it cleanly below
if ( is_page() && have_posts() ) {
	while ( have_posts() ) {
		the_post();
		$raw_content = trim( get_the_content() );
		if ( ! empty( $raw_content ) ) {
			?>
			<section class="section">
				<div class="container">
					<div class="spotlight-card wp-entry-card wp-entry-content">
						<?php the_content(); ?>
					</div>
				</div>
			</section>
			<?php
		}
	}
}

get_footer();
