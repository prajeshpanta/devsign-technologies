<?php
/**
 * Header.
 *
 * @package Devsign
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php devsign_loader(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to main content', 'devsign' ); ?></a>
<?php
$devsign_cta = static function ( $class ) {
	if ( devsign_option( 'header_cta' ) ) {
		devsign_button( devsign_option( 'header_label' ), devsign_url( devsign_option( 'header_url' ), devsign_meeting_url() ), array( 'class' => 'btn--header ' . $class, 'icon' => devsign_option( 'header_icon' ) ) );
	}
};
?>
<header class="site-header<?php echo devsign_option( 'header_sticky' ) ? ' site-header--sticky' : ''; ?>">
	<div class="site-header__inner<?php echo devsign_is_dark( devsign_option( 'header_bg' ) ) ? ' is-dark' : ''; ?>">
		<?php devsign_logo(); ?>
		<?php if ( has_nav_menu( 'primary' ) ) : ?>
			<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
				<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'devsign' ); ?></span>
				<span class="nav-toggle__bar"></span><span class="nav-toggle__bar"></span><span class="nav-toggle__bar"></span>
			</button>
			<nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e( 'Main', 'devsign' ); ?>">
				<div class="site-nav__head"><?php devsign_footer_logo( 'site-nav__logo' ); ?></div>
				<?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_class' => 'site-nav__list', 'depth' => 2 ) ); ?>
				<?php // Small screens only: button, contact details and social links from Site Settings. ?>
				<div class="site-nav__extra">
					<?php
					$devsign_cta( 'site-nav__cta' );
					devsign_footer_contacts();
					devsign_social( devsign_footer_social(), 'social--footer' );
					?>
				</div>
			</nav>
		<?php endif; ?>
		<?php $devsign_cta( 'site-header__cta' ); ?>
	</div>
</header>
<main id="content" class="site-main" tabindex="-1">
