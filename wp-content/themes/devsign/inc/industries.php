<?php
/**
 * Shared parts of the industries: home page section, overview and single pages.
 *
 * @package Devsign
 */

defined( 'ABSPATH' ) || exit;

/**
 * Solutions of an industry that have a title.
 *
 * @param int $id Industry.
 * @return array
 */
function devsign_industry_solutions( $id ) {
	return array_values(
		array_filter(
			(array) devsign_meta( 'solutions', $id ),
			static function ( $row ) {
				return is_array( $row ) && ! empty( $row['title'] );
			}
		)
	);
}

/**
 * Icon of an industry on its cards: the chosen one, its own two-colour icon, or its line icon.
 *
 * @param WP_Post $industry Industry.
 * @return string Icon name.
 */
function devsign_industry_icon( $industry ) {
	$own = devsign_meta( 'card_icon', $industry->ID );
	if ( $own ) {
		return $own;
	}
	return isset( devsign_icons()[ 'industry-' . $industry->post_name ] ) ? 'industry-' . $industry->post_name : devsign_meta( 'icon', $industry->ID );
}

/**
 * Address of the contact form, with the industry filled in.
 *
 * @param WP_Post|null $industry Industry, or nothing for a general question.
 * @return string
 */
function devsign_industry_contact( $industry = null ) {
	$pages = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => 'page-templates/contact.php', 'number' => 1 ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	$url   = $pages ? get_permalink( $pages[0] ) : devsign_meeting_url();
	return ( $industry ? add_query_arg( 'industry', $industry->post_name, $url ) : $url ) . '#contact-form';
}

/**
 * Icons circling a glowing centre.
 *
 * @param string   $core  Icon in the centre.
 * @param string[] $icons Icons on the rings.
 * @param string[] $notes Up to two short labels floating beside it.
 */
function devsign_icon_orbit( $core, $icons, $notes = array() ) {
	$icons = array_values( array_filter( $icons ) );
	$inner = count( $icons ) > 6 ? 4 : 0;
	$rings = array_filter( array( 1 => array_slice( $icons, 0, $inner ), 2 => array_slice( $icons, $inner ) ) );
	echo '<div class="orbit orbit--icons' . ( $inner ? '' : ' orbit--single' ) . '" aria-hidden="true">';
	foreach ( $rings as $n => $ring ) {
		echo '<div class="orbit__ring orbit__ring--' . (int) $n . '">';
		foreach ( $ring as $i => $icon ) {
			echo '<span class="orbit__arm" style="--a:' . (int) round( 360 / count( $ring ) * $i + $n * 40 ) . 'deg"><span class="orbit__logo">' . devsign_icon( $icon ) . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput
		}
		echo '</div>';
	}
	echo '<span class="orbit__core">' . devsign_icon( $core ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	foreach ( array_slice( $notes, 0, 2 ) as $n => $note ) {
		echo '<span class="orbit__note orbit__note--' . ( (int) $n + 1 ) . '">' . devsign_icon( 'circle-check' ) . '<span>' . esc_html( $note ) . '</span></span>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</div>';
}

/**
 * Hero with text on the left and the circling icons on the right.
 *
 * @param array $args badge, badge_url, title, tagline, text, buttons (label, url), core, icons, notes.
 */
function devsign_industry_hero( $args ) {
	?>
	<header class="page-hero ind-hero">
		<div class="container ind-hero__grid">
			<div class="ind-hero__copy">
				<?php devsign_label( $args['badge'], devsign_option( 'industries_icon' ), $args['badge_url'] ); ?>
				<h1 class="page-hero__title"><?php echo devsign_heading( $args['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></h1>
				<?php if ( $args['tagline'] ) : ?>
					<p class="ind-hero__tagline"><?php echo esc_html( $args['tagline'] ); ?></p>
				<?php endif; ?>
				<div class="page-hero__text"><?php echo devsign_kses( $args['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<div class="ind-hero__buttons">
					<?php
					devsign_button( $args['buttons'][0][0], $args['buttons'][0][1], array( 'class' => 'btn--brand btn--large', 'icon' => 'arrow-up-right', 'quote' => isset( $args['buttons'][0][2] ) ? $args['buttons'][0][2] : null ) );
					devsign_button( $args['buttons'][1][0], $args['buttons'][1][1], array( 'class' => 'btn--ghost btn--large' ) );
					?>
				</div>
			</div>
			<?php devsign_icon_orbit( $args['core'], $args['icons'], $args['notes'] ); ?>
		</div>
	</header>
	<?php
}
