<?php
/**
 * Footer. Content: Site Settings → Footer; link columns: Appearance → Menus.
 *
 * @package Devsign
 */

?>
</main>
<?php get_template_part( 'template-parts/cta' ); ?>
<footer class="site-footer">
	<div class="container">
		<div class="footer-main">
			<div class="footer-about">
				<?php devsign_footer_logo( 'footer-about__logo', 'footer-about__brand' ); ?>
				<div class="footer-about__text"><?php echo devsign_kses( devsign_option( 'footer_text' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php
				devsign_footer_contacts();
				devsign_social( devsign_footer_social(), 'social--footer' );
				?>
			</div>
			<?php
			devsign_footer_menu( 'footer-1' );
			devsign_footer_menu( 'footer-2' );
			devsign_footer_menu( 'footer-3' );
			devsign_footer_map();
			?>
		</div>
		<div class="footer-bottom">
			<p class="footer-copy"><?php echo esc_html( str_replace( '{year}', wp_date( 'Y' ), devsign_option( 'footer_copyright' ) ) ); ?></p>
			<?php
			if ( has_nav_menu( 'footer-legal' ) ) {
				wp_nav_menu( array( 'theme_location' => 'footer-legal', 'container' => 'nav', 'container_class' => 'footer-legal', 'container_aria_label' => wp_get_nav_menu_name( 'footer-legal' ), 'depth' => 1, 'menu_class' => 'footer-legal__list' ) );
			}
			?>
		</div>
	</div>
</footer>
<?php devsign_floating_buttons(); ?>
<?php wp_footer(); ?>
</body>
</html>
