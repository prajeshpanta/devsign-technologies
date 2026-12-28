<?php
/**
 * The three newest articles.
 *
 * @package Devsign
 */

$query = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
if ( ! $query->have_posts() ) {
	return;
}
$blog = (int) get_option( 'page_for_posts' );
?>
<section class="section news" id="blog">
	<div class="container">
		<?php devsign_section_head( 'news', true, true ); ?>
		<div class="post-grid post-grid--<?php echo (int) $query->post_count; ?>">
			<?php
			while ( $query->have_posts() ) {
				$query->the_post();
				get_template_part( 'template-parts/post-card', null, array( 'lead' => 1 === $query->post_count, 'tag' => 'h3' ) );
			}
			wp_reset_postdata();
			?>
		</div>
		<?php if ( $blog ) : ?>
			<div class="news__more"><?php devsign_button( devsign_option( 'news_label' ), get_permalink( $blog ), array( 'class' => 'btn--brand', 'icon' => 'arrow-up-right' ) ); ?></div>
		<?php endif; ?>
	</div>
</section>
