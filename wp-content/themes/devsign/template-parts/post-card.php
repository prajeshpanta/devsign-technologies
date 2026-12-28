<?php
/**
 * Article card on the blog, topic and search pages.
 *
 * @package Devsign
 */

$is_post = 'post' === get_post_type();
$lead    = ! empty( $args['lead'] ) && $is_post && has_post_thumbnail();
$tag     = empty( $args['tag'] ) ? 'h2' : 'h3';
$topic   = $is_post ? devsign_post_topic() : null;
?>
<article <?php post_class( $lead ? 'post-card post-card--lead' : 'post-card' ); ?>>
	<?php if ( $is_post && has_post_thumbnail() ) : ?>
		<div class="post-card__media"><?php the_post_thumbnail( $lead ? 'large' : 'medium_large', array( 'sizes' => $lead ? '(max-width:767px) 92vw, 680px' : '(max-width:767px) 92vw, 400px' ) ); ?></div>
	<?php endif; ?>
	<div class="post-card__body">
		<?php if ( $is_post ) : ?>
			<?php if ( $topic ) : ?>
				<a class="post-card__topic" href="<?php echo esc_url( get_category_link( $topic ) ); ?>"><?php echo esc_html( $topic->name ); ?></a>
			<?php endif; ?>
		<?php endif; ?>
		<<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?> class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></<?php echo $tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<p class="post-card__text"><?php echo esc_html( wp_trim_words( get_the_excerpt(), $lead ? 36 : 24 ) ); ?></p>
		<div class="post-card__foot">
			<?php if ( $is_post ) : ?>
				<p class="post-card__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<?php /* translators: %s: number of minutes. */ ?>
					<span><?php echo esc_html( sprintf( __( '%s min read', 'devsign' ), devsign_reading_time() ) ); ?></span>
				</p>
			<?php endif; ?>
			<?php // The title link covers the whole card, so this is only its visible button. ?>
			<span class="post-card__more" aria-hidden="true"><?php echo esc_html( $is_post ? __( 'Read the article', 'devsign' ) : __( 'Read more', 'devsign' ) ); ?><?php echo devsign_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		</div>
	</div>
</article>
