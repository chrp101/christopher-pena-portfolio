<?php
/**
 * Single Blog Post Template
 *
 * @package Christopher_Pena_Portfolio
 */

get_header();
?>
<main class="wp-page-main">
	<div class="container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'spotlight-card wp-entry-card' ); ?>>
				<header class="section-header" style="margin-bottom: 2rem;">
					<span class="section-tag"><?php echo esc_html( get_the_date() ); ?></span>
					<h1 class="section-title"><?php the_title(); ?></h1>
				</header>
				<div class="wp-entry-content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
