<?php
/**
 * Theme Footer Template
 *
 * @package Christopher_Pena_Portfolio
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cp_name          = get_theme_mod( 'cp_full_name', 'Christopher Peña' );
$cp_email         = get_theme_mod( 'cp_contact_email', 'pena.christopher@gmail.com' );
$cp_linkedin_url  = get_theme_mod( 'cp_linkedin_url', 'https://www.linkedin.com/in/pena-christopher/' );
$cp_portfolio_url = get_theme_mod( 'cp_portfolio_url', 'https://qualityoflifehospicenv.com/' );
$cp_github_url    = get_theme_mod( 'cp_github_url', 'https://github.com/chrp101' );
?>
<footer class="site-footer">
	<div class="container footer-inner">
		<div>
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <strong><?php echo esc_html( $cp_name ); ?></strong> &bull; Las Vegas, NV &bull; Senior QA Engineer &amp; Technology Consultant.
		</div>
		<div class="footer-links">
			<a href="mailto:<?php echo esc_attr( $cp_email ); ?>">Email</a>
			<a href="<?php echo esc_url( $cp_linkedin_url ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
			<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer">Portfolio: QoL Hospice NV</a>
			<a href="<?php echo esc_url( $cp_github_url ); ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
			<a href="#top">Back to Top ↑</a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
