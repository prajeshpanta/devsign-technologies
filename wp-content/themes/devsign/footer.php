<?php
/**
 * Footer. Content: Site Settings → Footer; link columns: Appearance → Menus.
 *
 * @package Devsign
 */

$social = devsign_footer_social();
get_template_part( 'template-parts/popups' );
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
			<div class="footer-cta">
				<h2 class="footer-cta__title"><?php echo devsign_heading( devsign_option( 'footer_cta_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h2>
				<p class="footer-cta__text"><?php echo devsign_kses( devsign_option( 'footer_cta_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				<div class="footer-cta__buttons">
					<?php
					devsign_button( devsign_option( 'footer_cta_label1' ), devsign_meeting_url(), array( 'class' => 'btn--brand btn--large', 'icon' => 'arrow-up-right', 'quote' => '' ) );
					devsign_button( devsign_option( 'footer_cta_label2' ), devsign_url( devsign_option( 'footer_cta_url2' ) ), array( 'class' => 'btn--ghost btn--large' ) );
					?>
				</div>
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
