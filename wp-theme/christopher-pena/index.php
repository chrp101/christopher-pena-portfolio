<?php
/**
 * Main Fallback / Blog Archive Template
 *
 * @package Christopher_Pena_Portfolio
 */

get_header();

if ( is_front_page() ) {
	get_template_part( 'template-parts/front', 'showcase' );
} else {
	?>
	<main class="wp-page-main">
		<div class="container">
			<div class="section-header">
				<span class="section-tag">Archive // Entries</span>
				<h1 class="section-title"><?php the_archive_title(); ?></h1>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="projects-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'spotlight-card project-card' ); ?>>
							<div>
								<div class="project-card__top">
									<span class="project-card__cat"><?php echo esc_html( get_the_date() ); ?></span>
								</div>
								<h2 class="project-card__title">
									<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
								</h2>
								<div class="project-card__desc"><?php the_excerpt(); ?></div>
							</div>
							<a href="<?php the_permalink(); ?>" class="project-card__link">Read Entry →</a>
						</article>
					<?php endwhile; ?>
				</div>
				<div style="margin-top: 2.5rem;">
					<?php the_posts_pagination(); ?>
				</div>
			<?php else : ?>
				<div class="spotlight-card wp-entry-card">
					<p>No entries published yet.</p>
				</div>
			<?php endif; ?>
		</div>
	</main>
	<?php
}

get_footer();
