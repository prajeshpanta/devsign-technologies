<?php
/**
 * Project: screenshot in a browser window, type, name, text and links.
 *
 * @package Devsign
 */

$project = isset( $args['project'] ) ? $args['project'] : get_post();
$tag     = isset( $args['heading'] ) && 'h2' === $args['heading'] ? 'h2' : 'h3';
$kind    = trim( (string) devsign_meta( 'kind', $project->ID ) );
$about   = array_filter( array( $kind, devsign_meta( 'industry', $project->ID ) ) );
$logo    = devsign_image( devsign_meta( 'logo', $project->ID ), 'medium', array( 'class' => 'work-logo', 'alt' => '', 'sizes' => '130px' ) );
$website = devsign_url( devsign_meta( 'url', $project->ID ) );
?>
<article class="work-card" data-kind="<?php echo esc_attr( sanitize_title( $kind ) ); ?>" data-reveal>
	<a class="work-card__stage" href="<?php echo esc_url( get_permalink( $project ) ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo devsign_browser( get_post_thumbnail_id( $project ), $website, '(max-width:991px) 90vw, 760px' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</a>
	<div class="work-card__copy">
		<?php echo $logo; // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php if ( $about ) : ?>
			<p class="work-card__kind"><?php echo esc_html( implode( ' · ', $about ) ); ?></p>
		<?php endif; ?>
		<<?php echo esc_attr( $tag ); ?> class="work-card__name"><a href="<?php echo esc_url( get_permalink( $project ) ); ?>"><?php echo esc_html( get_the_title( $project ) ); ?></a></<?php echo esc_attr( $tag ); ?>>
		<?php if ( $project->post_excerpt ) : ?>
			<p class="work-card__text"><?php echo esc_html( $project->post_excerpt ); ?></p>
		<?php endif; ?>
		<div class="work-card__links">
			<?php
			$about_project = '<span class="screen-reader-text">: ' . esc_html( get_the_title( $project ) ) . '</span>';
			printf( '<a class="btn btn--dark" href="%s">%s%s</a>', esc_url( get_permalink( $project ) ), esc_html( devsign_option( 'work_view' ) ), $about_project ); // phpcs:ignore WordPress.Security.EscapeOutput
			if ( $website ) {
				printf( '<a class="btn btn--line" href="%s"%s>%s%s<span class="btn__icon">%s</span></a>', esc_url( $website ), devsign_link_attrs( $website ), esc_html( devsign_option( 'work_visit' ) ), $about_project, devsign_icon( 'arrow-up-right' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</div>
	</div>
</article>
