<?php
/**
 * Footer. Content: Site Settings → Footer; link columns: Appearance → Menus.
 *
 * @package Devsign
 */

$state  = isset( $_GET['news'] ) ? sanitize_key( $_GET['news'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification -- display only.
$notice = $state ? Devsign_Newsletter::message( $state ) : '';
$social = devsign_footer_social();
?>
</main>
<?php get_template_part( 'template-parts/cta' ); ?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-top">
			<?php
			devsign_footer_logo( 'footer-top__logo', 'footer-top__brand' );
			devsign_footer_contacts();
			?>
		</div>
		<div class="footer-main">
			<div class="footer-news" id="newsletter">
				<?php if ( devsign_option( 'newsletter_show' ) ) : ?>
					<h2 class="footer-news__title"><?php echo devsign_heading( devsign_option( 'newsletter_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
					<p class="footer-news__text"><?php echo devsign_kses( devsign_option( 'newsletter_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
					<form class="news-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-endpoint="<?php echo esc_url( rest_url( 'devsign/v1/newsletter' ) ); ?>" data-error="<?php echo esc_attr( Devsign_Newsletter::message( 'failed' ) ); ?>">
						<input type="hidden" name="action" value="devsign_newsletter">
						<label class="screen-reader-text" for="news-email"><?php esc_html_e( 'Email address', 'devsign' ); ?></label>
						<input class="news-form__input" id="news-email" name="email" type="email" autocomplete="email" maxlength="150" placeholder="<?php esc_attr_e( 'Enter email address', 'devsign' ); ?>" required>
						<p class="field-trap" aria-hidden="true"><label for="news-website">Website</label><input id="news-website" name="website" type="text" tabindex="-1" autocomplete="off"></p>
						<button class="news-form__button" type="submit"><?php echo esc_html( devsign_option( 'newsletter_button' ) ); ?></button>
						<p class="news-form__status<?php echo $notice && 'sent' !== $state ? ' is-error' : ''; ?>" role="status"><?php echo esc_html( $notice ); ?></p>
					</form>
				<?php endif; ?>
				<?php if ( $social ) : ?>
					<div class="footer-follow"><span><?php echo esc_html( devsign_option( 'footer_follow' ) ); ?></span><?php devsign_social( $social, 'social--follow' ); ?></div>
				<?php endif; ?>
			</div>
			<?php
			devsign_footer_menu( 'footer-2' );
			devsign_footer_items( 'ds_service', devsign_option( 'footer_services_title' ) );
			devsign_footer_items( 'ds_industry', devsign_option( 'footer_industries_title' ) );
			?>
		</div>
		<div class="footer-bottom">
			<p><?php echo esc_html( str_replace( '{year}', wp_date( 'Y' ), devsign_option( 'footer_copyright' ) ) ); ?></p>
			<?php if ( has_nav_menu( 'footer-legal' ) ) : ?>
				<nav aria-label="<?php echo esc_attr( wp_get_nav_menu_name( 'footer-legal' ) ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'footer-legal', 'container' => false, 'depth' => 1, 'menu_class' => 'footer-legal' ) ); ?></nav>
			<?php endif; ?>
		</div>
	</div>
</footer>
<?php devsign_floating_buttons(); ?>
<?php get_template_part( 'template-parts/quote' ); ?>
<?php wp_footer(); ?>
</body>
</html>
