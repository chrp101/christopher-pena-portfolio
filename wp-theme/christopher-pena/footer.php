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
$cp_nd_url        = get_theme_mod( 'cp_nd_url', 'https://neptunesdomain.com/' );
$cp_fr_url        = get_theme_mod( 'cp_fr_url', 'https://christopherpena.ink/FortuneRoyale/' );
$cp_dt_url        = get_theme_mod( 'cp_dt_url', 'https://christopherpena.ink/DivineToastt/' );
$cp_github_url    = get_theme_mod( 'cp_github_url', 'https://github.com/chrp101' );
$cp_resume_mod    = get_theme_mod( 'cp_resume_url', '' );
$cp_resume_filename = 'christopher-pena-resume-v' . CP_THEME_VERSION . '.pdf';
$cp_resume_url    = ! empty( $cp_resume_mod )
	? $cp_resume_mod
	: get_template_directory_uri() . '/assets/docs/' . $cp_resume_filename;
?>
<footer class="site-footer">
	<div class="container footer-inner">
		<div>
			&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <strong><?php echo esc_html( $cp_name ); ?></strong> &bull; Las Vegas, NV &bull; Senior QA Engineer &amp; Technology Consultant.
		</div>
		<div class="footer-links">
			<a href="<?php echo esc_url( $cp_resume_url ); ?>" download="<?php echo esc_attr( $cp_resume_filename ); ?>">Download Resume (PDF)</a>
			<a href="mailto:<?php echo esc_attr( $cp_email ); ?>">Email</a>
			<a href="<?php echo esc_url( $cp_linkedin_url ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
			<a href="<?php echo esc_url( $cp_portfolio_url ); ?>" target="_blank" rel="noopener noreferrer">Portfolio: QoL Hospice NV</a>
			<a href="<?php echo esc_url( $cp_nd_url ); ?>" target="_blank" rel="noopener noreferrer">Portfolio: Neptune's Domain</a>
			<a href="<?php echo esc_url( $cp_fr_url ); ?>" target="_blank" rel="noopener noreferrer">Portfolio: Fortune Royale 3D</a>
			<a href="<?php echo esc_url( $cp_dt_url ); ?>" target="_blank" rel="noopener noreferrer">Portfolio: Divine Toastt</a>
			<a href="<?php echo esc_url( $cp_github_url ); ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
			<a href="#top">Back to Top ↑</a>
		</div>
	</div>
</footer>

<!-- Fullscreen Certificate & Resume Lightbox Modal -->
<div class="cp-lightbox" id="cp-lightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="cp-lightbox-title">
	<div class="cp-lightbox__dialog">
		<div class="cp-lightbox__header">
			<div class="cp-lightbox__title" id="cp-lightbox-title">Official Credential Preview</div>
			<div class="cp-lightbox__controls">
				<a href="#" id="cp-lightbox-pdf" target="_blank" rel="noopener noreferrer" class="btn btn--primary btn--sm">
					Open / Download PDF ↗
				</a>
				<button type="button" class="icon-btn" id="cp-lightbox-close" aria-label="Close Preview">✕</button>
			</div>
		</div>
		<div class="cp-lightbox__body">
			<img id="cp-lightbox-img" src="" alt="Document Preview" />
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
